<?php

namespace App\Console\Commands;

use App\Services\WebPushService;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RappelerEmprunts extends Command
{
    protected $signature = 'bibliotheque:rappels {--dry-run : Lister les rappels sans envoi ni modification}';
    protected $description = 'Rappels de retour des livres aux élèves et parents de leur établissement';

    public function handle(WebPushService $push): int
    {
        if (! Schema::hasColumn('emprunts', 'rappels_bibliotheque')) {
            $this->error('Veuillez appliquer la migration des rappels.');
            return self::FAILURE;
        }

        $today = Carbon::today(config('app.timezone'));
        $dryRun = (bool) $this->option('dry-run');
        $counts = ['cibles' => 0, 'envoyes' => 0, 'non_envoyes' => 0, 'ignores' => 0];

        DB::table('emprunts')
            ->where('statut', 'en_cours')
            ->whereNotNull('ecole_id')
            ->whereNotNull('date_retour_prevue')
            ->whereDate('date_retour_prevue', '<=', $today->copy()->addDays(3)->toDateString())
            ->select('id', 'ecole_id')
            ->chunkById(100, function ($loans) use ($today, $push, $dryRun, &$counts) {
                foreach ($loans as $loan) {
                    try {
                        DB::transaction(function () use ($loan, $today, $push, $dryRun, &$counts) {
                            $item = DB::table('emprunts')
                                ->where('id', $loan->id)
                                ->where('ecole_id', $loan->ecole_id)
                                ->where('statut', 'en_cours')
                                ->lockForUpdate()
                                ->first();
                            if (! $item || ! $item->date_retour_prevue) {
                                return;
                            }

                            $school = DB::table('ecoles')
                                ->where('id', $item->ecole_id)
                                ->where('statut', 'active')
                                ->whereNull('deleted_at')
                                ->where(function ($q) use ($today) {
                                    $q->whereNull('date_expiration')
                                        ->orWhereDate('date_expiration', '>=', $today->toDateString());
                                })->exists();

                            $student = DB::table('eleves')->where('id', $item->eleve_id)
                                ->where('ecole_id', $item->ecole_id)->first(['id', 'user_id']);
                            $book = DB::table('livres')->where('id', $item->livre_id)
                                ->where('ecole_id', $item->ecole_id)->first(['titre']);
                            if (! $school || ! $student || ! $book) {
                                return;
                            }

                            $date = Carbon::parse($item->date_retour_prevue, $today->timezone)->startOfDay();
                            $days = (int) $today->diffInDays($date, false);
                            $stage = match (true) {
                                $days < 0 => 'retard',
                                $days === 0 => 'jour',
                                $days === 1 => 'j1',
                                $days === 3 => 'j3',
                                default => null,
                            };
                            if ($stage === null) {
                                return;
                            }
                            $key = $date->toDateString() . ':' . $stage;
                            $state = json_decode($item->rappels_bibliotheque ?: '{}', true, 512, JSON_THROW_ON_ERROR);
                            $users = DB::table('eleve_parent as ep')
                                ->join('parents as p', 'p.id', '=', 'ep.parent_id')
                                ->where('ep.eleve_id', $student->id)
                                ->where('p.ecole_id', $item->ecole_id)
                                ->whereNotNull('p.user_id')
                                ->pluck('p.user_id')->push($student->user_id)->filter()->unique();

                            $recipients = DB::table('users')->whereIn('id', $users->all())
                                ->where('ecole_id', $item->ecole_id)
                                ->where('statut', true)->whereNull('deleted_at')->pluck('id');

                            foreach ($recipients as $userId) {
                                if (! empty($state[$key][$userId]['sent']) ||
                                    ($state[$key][$userId]['attempt'] ?? null) === $today->toDateString()) {
                                    $counts['ignores']++;
                                    continue;
                                }
                                $counts['cibles']++;
                                if ($dryRun) {
                                    $this->line("Emprunt #{$item->id} | école #{$item->ecole_id} | {$stage} | compte #{$userId}");
                                    continue;
                                }

                                // Contenu volontairement discret sur l'écran verrouillé.
                                $title = 'Bibliothèque EduManage';
                                $body = match ($stage) {
                                    'retard' => 'Un livre est en retard. Veuillez le rapporter à la bibliothèque.',
                                    'jour' => "Le retour d'un livre est prévu aujourd'hui.",
                                    'j1' => "Le retour d'un livre est prévu demain.",
                                    'j3' => "Le retour d'un livre est prévu dans 3 jours.",
                                };
                                $url = (int) $student->user_id === (int) $userId
                                    ? route('eleve.bibliotheque.emprunts', [], false) : '/';

                                $sent = false;
                                try {
                                    $result = $push->sendToUser((int) $userId, $title, $body, $url);
                                    $sent = ($result['success'] ?? 0) > 0;
                                } catch (\Throwable $exception) {
                                    report($exception);
                                }
                                $state[$key][$userId] = [
                                    'attempt' => $today->toDateString(),
                                    'sent' => $sent,
                                ];
                                $counts[$sent ? 'envoyes' : 'non_envoyes']++;

                                DB::table('emprunts')->where('id', $item->id)
                                    ->where('ecole_id', $item->ecole_id)
                                    ->update(['rappels_bibliotheque' => json_encode($state, JSON_THROW_ON_ERROR)]);
                            }
                        });
                    } catch (\Throwable $exception) {
                        report($exception);
                        $counts['non_envoyes']++;
                    }
                }
            });

        $this->info(($dryRun ? 'Simulation : ' : 'Rappels : ') . json_encode($counts));
        return $counts['non_envoyes'] > 0 && ! $dryRun ? self::FAILURE : self::SUCCESS;
    }
}
