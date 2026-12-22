<?php

namespace App\Http\Controllers;

use App\Models\Ecole;
use App\Models\Eleve;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PresenceController extends Controller
{
    private const TZ = 'Indian/Antananarivo';
    private const ACTIONS = ['voir', 'imprimer', 'creer', 'modifier', 'supprimer', 'rapports'];

    private function ecole(Request $request, array $actions): int
    {
        $user = $request->user();
        abort_unless($user && $user->ecole_id && !$user->parentEleve && !$user->eleve
            && !$user->hasRole('Parent') && !$user->hasRole('eleve'), 403);
        abort_unless(collect($actions)->contains(fn ($action) => $user->aPermission('presences.'.$action)), 403);
        return (int) $user->ecole_id;
    }

    private function seance(int $ecole, int $id, bool $lock = false): object
    {
        $query = DB::table('presence_seances')->where('ecole_id', $ecole)->where('id', $id);
        if ($lock) {
            $query->lockForUpdate();
        }
        $seance = $query->first();
        abort_unless($seance, 404);
        return $seance;
    }

    private function lignes(int $ecole, int $id)
    {
        return DB::table('presence_lignes')->where('ecole_id', $ecole)
            ->where('seance_id', $id)->orderBy('ordre');
    }

    private function classes(int $ecole)
    {
        return DB::table('classes')->where('ecole_id', $ecole)->orderBy('nom')->get(['id','nom']);
    }

    private function cours(int $ecole, string $date, ?int $classe = null)
    {
        $jour = ['Dimanche','Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi'][
            Carbon::parse($date, self::TZ)->dayOfWeek
        ];
        $query = DB::table('creneaux_emploi_temps as c')
            ->join('emplois_temps as t','t.id','=','c.emploi_temps_id')
            ->join('classes as cl','cl.id','=','t.classe_id')
            ->join('annee_scolaires as a','a.id','=','t.annee_scolaire_id')
            ->join('matieres as m','m.id','=','c.matiere_id')
            ->join('enseignants as e','e.id','=','c.enseignant_id')
            ->join('salles as s','s.id','=','c.salle_id');
        foreach (['c','t','cl','a','m','e','s'] as $alias) {
            $query->where($alias.'.ecole_id', $ecole);
        }
        return $query->where('t.statut','publie')->where('a.active',true)
            ->whereDate('a.date_debut','<=',$date)->whereDate('a.date_fin','>=',$date)
            ->where('c.jour',$jour)->when($classe,fn ($q) => $q->where('cl.id',$classe))
            ->select('c.id', 'c.heure_debut','c.heure_fin','cl.id as classe_id','cl.nom as classe_nom',
                'a.id as annee_scolaire_id','a.nom as annee_nom','m.nom as matiere_nom',
                'e.nom as enseignant_nom','e.prenom as enseignant_prenom','s.nom as salle_nom')
            ->orderBy('c.heure_debut');
    }

    public function index(Request $request)
    {
        $ecole = $this->ecole($request, self::ACTIONS);
        $data = $request->validate([
            'date' => ['nullable','date_format:Y-m-d'],
            'classe_id' => ['nullable','integer', Rule::exists('classes','id')->where('ecole_id',$ecole)],
        ]);
        $date = $data['date'] ?? now(self::TZ)->toDateString();
        $classeId = isset($data['classe_id']) ? (int) $data['classe_id'] : null;
        $classes = $this->classes($ecole);
        $cours = collect();
        $matieres = collect();
        $enseignants = collect();
        if ($request->user()->aPermission('presences.imprimer')) {
            $cours = $this->cours($ecole, $date, $classeId)->get();
            $matieres = DB::table('matieres')->where('ecole_id',$ecole)->orderBy('nom')->get(['id','nom']);
            $enseignants = DB::table('enseignants')->where('ecole_id',$ecole)->orderBy('nom')->get(['id','nom','prenom']);
        }
        $history = collect();
        if (collect(['voir','imprimer','creer','modifier','supprimer'])->contains(fn ($a) => $request->user()->aPermission('presences.'.$a))) {
            $history = DB::table('presence_seances')->where('ecole_id',$ecole)
                ->when($classeId,fn ($q) => $q->where('classe_id',$classeId))
                ->orderByDesc('date_cours')->orderByDesc('heure_debut')->orderByDesc('id')
                ->paginate(20)->withQueryString();
        }
        return view('presences.index', compact('date','classeId','classes','cours','matieres','enseignants','history'));
    }

    public function preparer(Request $request)
    {
        $ecole = $this->ecole($request, ['imprimer']);
        $data = $request->validate([
            'date_cours' => ['required','date_format:Y-m-d'],
            'mode' => ['required',Rule::in(['planning','manuel'])],
            'creneau_id' => ['exclude_unless:mode,planning','required','integer'],
            'classe_id' => ['exclude_unless:mode,manuel','required','integer'],
            'matiere_id' => ['exclude_unless:mode,manuel','required','integer'],
            'enseignant_id' => ['exclude_unless:mode,manuel','required','integer'],
            'heure_debut' => ['exclude_unless:mode,manuel','required','date_format:H:i'],
            'heure_fin' => ['exclude_unless:mode,manuel','required','date_format:H:i','after:heure_debut'],
        ]);
        $date = $data['date_cours'];
        $id = DB::transaction(function () use ($ecole, $data, $date, $request) {
            // Serialiser les creations d'une meme ecole, meme sans fiche existante.
            Ecole::whereKey($ecole)->lockForUpdate()->firstOrFail();
            if ($data['mode'] === 'planning') {
                $c = $this->cours($ecole,$date)->where('c.id',$data['creneau_id'])->first();
                abort_unless($c,404,'Ce cours publié est indisponible pour cette date.');
                $infos = [
                    'creneau_id'=>$c->id, 'classe_id'=>$c->classe_id, 'classe_nom'=>$c->classe_nom,
                    'annee_scolaire_id'=>$c->annee_scolaire_id,'annee_nom'=>$c->annee_nom,
                    'matiere_nom'=>$c->matiere_nom, 'enseignant_nom'=>trim($c->enseignant_nom.' '.$c->enseignant_prenom),
                    'salle_nom'=>$c->salle_nom,'heure_debut'=>$c->heure_debut,'heure_fin'=>$c->heure_fin,
                ];
            } else {
                $cl = DB::table('classes')->where('ecole_id',$ecole)->where('id',$data['classe_id'])->first();
                $m = DB::table('matieres')->where('ecole_id',$ecole)->where('id',$data['matiere_id'])->first();
                $e = DB::table('enseignants')->where('ecole_id',$ecole)->where('id',$data['enseignant_id'])->first();
                abort_unless($cl && $m && $e,404);
                $a = DB::table('annee_scolaires')->where('ecole_id',$ecole)->where('active',true)
                    ->whereDate('date_debut','<=',$date)->whereDate('date_fin','>=',$date)->get();
                if ($a->count() !== 1) {
                    throw ValidationException::withMessages(['date_cours'=>'Sélectionnez une date appartenant à une seule année scolaire active.']);
                }
                $infos = [
                    'creneau_id'=>null,'classe_id'=>$cl->id,'classe_nom'=>$cl->nom,
                    'annee_scolaire_id'=>$a->first()->id,'annee_nom'=>$a->first()->nom,
                    'matiere_nom'=>$m->nom,'enseignant_nom'=>trim($e->nom.' '.$e->prenom),
                    'salle_nom'=>null,'heure_debut'=>$data['heure_debut'].':00','heure_fin'=>$data['heure_fin'].':00',
                ];
            }
            if ($infos['heure_fin'] <= $infos['heure_debut']) {
                throw ValidationException::withMessages(['date_cours'=>'Horaire incorrect : la fin doit suivre le début.']);
            }
            $existing = DB::table('presence_seances')->where('ecole_id',$ecole)
                ->where('classe_id',$infos['classe_id'])->where('date_cours',$date)
                ->where('heure_debut',$infos['heure_debut'])->first();
            if ($existing) {
                if ($existing->statut === 'annulee' || $existing->heure_fin !== $infos['heure_fin']
                    || $existing->matiere_nom !== $infos['matiere_nom'] || $existing->enseignant_nom !== $infos['enseignant_nom']) {
                    throw ValidationException::withMessages(['date_cours'=>'Une fiche existe déjà à cet horaire. Consultez son historique.']);
                }
                return $existing->id;
            }
            $overlap = DB::table('presence_seances')->where('ecole_id',$ecole)
                ->where('classe_id',$infos['classe_id'])->where('date_cours',$date)->where('statut','!=','annulee')
                ->where('heure_debut','<',$infos['heure_fin'])->where('heure_fin','>',$infos['heure_debut'])->exists();
            if ($overlap) {
                throw ValidationException::withMessages(['date_cours'=>'Une autre fiche couvre déjà une partie de cet horaire.']);
            }
            $eleves = Eleve::where('ecole_id',$ecole)->where('classe_id',$infos['classe_id'])
                ->orderBy('nom')->orderBy('prenom')->orderBy('id')->limit(301)->get(['id','nom','prenom','matricule']);
            if ($eleves->isEmpty() || $eleves->count() > 300) {
                throw ValidationException::withMessages(['classe_id'=>'La classe doit contenir entre 1 et 300 élèves.']);
            }
            $id = DB::table('presence_seances')->insertGetId($infos + [
                'ecole_id'=>$ecole,'date_cours'=>$date,'created_by'=>$request->user()->id,
                'created_at'=>now(),'updated_at'=>now(),
            ]);
            $rows = $eleves->values()->map(fn ($e,$i) => [
                'ecole_id'=>$ecole,'seance_id'=>$id,'eleve_id'=>$e->id,'nom'=>$e->nom,
                'prenom'=>$e->prenom,'matricule'=>$e->matricule,'ordre'=>$i+1,
                'created_at'=>now(),'updated_at'=>now(),
            ]);
            foreach ($rows->chunk(100) as $batch) {
                DB::table('presence_lignes')->insert($batch->all());
            }
            return $id;
        }, 3);
        return redirect()->route('presences.imprimer',$id);
    }

    public function imprimer(Request $request, int $seance)
    {
        $ecole = $this->ecole($request,['imprimer']);
        $fiche = $this->seance($ecole,$seance);
        abort_if($fiche->statut === 'annulee', 409, 'Cette fiche est annulée.');
        $lignes = $this->lignes($ecole,$seance)->get();
        $etablissement = Ecole::whereKey($ecole)->firstOrFail();
        return response()->view('presences.imprimer',compact('fiche','lignes','etablissement'))
            ->header('Cache-Control','private, no-store');
    }

    public function show(Request $request, int $seance)
    {
        $ecole = $this->ecole($request,['voir']);
        $fiche = $this->seance($ecole,$seance);
        $lignes = $this->lignes($ecole,$seance)->get();
        return view('presences.show',compact('fiche','lignes'));
    }

    private function verifieSaisie(Request $request, object $fiche): void
    {
        abort_if($fiche->statut === 'annulee',409,'Cette fiche est annulée.');
        $this->ecole($request,[$fiche->statut === 'validee' ? 'modifier' : 'creer']);
        abort_if(now(self::TZ)->lt(Carbon::parse($fiche->date_cours.' '.$fiche->heure_fin,self::TZ)),
            409,'La saisie administrative est possible après la fin du cours.');
    }

    public function saisie(Request $request, int $seance)
    {
        $ecole = $this->ecole($request,['creer','modifier']);
        $fiche = $this->seance($ecole,$seance);
        $this->verifieSaisie($request,$fiche);
        $lignes = $this->lignes($ecole,$seance)->get();
        return view('presences.saisie',compact('fiche','lignes'));
    }

    public function enregistrer(Request $request, int $seance)
    {
        $ecole = $this->ecole($request,['creer','modifier']);
        $data = $request->validate([
            'version'=>['required','integer','min:1'],
            'statuts'=>['required','array','min:1','max:300'],
            'statuts.*'=>['required',Rule::in(['present','absent'])],
            'justifications'=>['nullable','array','max:300'],
            'justifications.*'=>['nullable','string','max:500'],
        ]);
        DB::transaction(function () use ($request,$ecole,$seance,$data) {
            $fiche = $this->seance($ecole,$seance,true);
            $this->verifieSaisie($request,$fiche);
            if ((int)$fiche->version !== (int)$data['version']) {
                throw ValidationException::withMessages(['version'=>'La fiche a été modifiée. Rechargez la page avant de recommencer.']);
            }
            $lignes = $this->lignes($ecole,$seance)->lockForUpdate()->get();
            $ids = $lignes->pluck('id')->map(fn ($id)=>(string)$id)->all();
            $submitted = array_map('strval',array_keys($data['statuts']));
            $justIds = array_map('strval',array_keys($data['justifications'] ?? []));
            if (count($ids) !== count($submitted) || array_diff($ids,$submitted)
                || array_diff($submitted,$ids) || array_diff($justIds,$ids)) {
                throw ValidationException::withMessages(['statuts'=>'Indiquez la présence ou l’absence de chaque élève de cette fiche, sans ajouter d’élève.']);
            }
            // Regrouper les ecritures : eviter une requete TiDB par eleve.
            foreach (['present','absent'] as $statut) {
                $groupe = $lignes->filter(fn ($l) => $data['statuts'][$l->id] === $statut);
                if ($groupe->isNotEmpty()) {
                    DB::table('presence_lignes')->where('ecole_id',$ecole)->where('seance_id',$seance)
                        ->whereIn('id',$groupe->pluck('id')->all())
                        ->update(['statut'=>$statut,'justification'=>null,'updated_at'=>now()]);
                }
            }
            foreach ($lignes as $l) {
                $motif = $data['justifications'][$l->id] ?? null;
                if ($data['statuts'][$l->id] === 'absent' && $motif !== null && $motif !== '') {
                    DB::table('presence_lignes')->where('ecole_id',$ecole)->where('seance_id',$seance)->where('id',$l->id)
                        ->update(['justification'=>$motif,'updated_at'=>now()]);
                }
            }
            DB::table('presence_seances')->where('ecole_id',$ecole)->where('id',$seance)->update([
                'statut'=>'validee','validee_at'=>now(),'saisi_par'=>$request->user()->id,
                'saisi_nom'=>$request->user()->name,'version'=>$fiche->version+1,'updated_at'=>now(),
            ]);
        },3);
        return redirect()->route('presences.index')->with('success','Présences enregistrées avec succès.');
    }

    public function annuler(Request $request, int $seance)
    {
        $ecole = $this->ecole($request,['supprimer']);
        DB::transaction(function () use ($ecole,$seance) {
            $fiche = $this->seance($ecole,$seance,true);
            abort_if($fiche->statut === 'annulee',409);
            DB::table('presence_seances')->where('ecole_id',$ecole)->where('id',$seance)->update([
                'statut'=>'annulee','annulee_at'=>now(),'version'=>$fiche->version+1,'updated_at'=>now(),
            ]);
        },3);
        return redirect()->route('presences.index')->with('success','Fiche annulée. Les données historiques sont conservées.');
    }

    public function rapports(Request $request)
    {
        $ecole = $this->ecole($request,['rapports']);
        $data = $request->validate([
            'debut'=>['nullable','date_format:Y-m-d'],'fin'=>['nullable','date_format:Y-m-d'],
            'classe_id'=>['nullable','integer',Rule::exists('classes','id')->where('ecole_id',$ecole)],
        ]);
        $debut = $data['debut'] ?? now(self::TZ)->startOfMonth()->toDateString();
        $fin = $data['fin'] ?? now(self::TZ)->toDateString();
        if ($fin < $debut || Carbon::parse($debut)->addYear()->lt(Carbon::parse($fin))) {
            throw ValidationException::withMessages(['fin'=>'Choisissez une période dans l’ordre chronologique, de 12 mois maximum.']);
        }
        $classeId = $data['classe_id'] ?? null;
        $classes = $this->classes($ecole);
        $base = DB::table('presence_lignes as l')->join('presence_seances as s','s.id','=','l.seance_id')
            ->where('l.ecole_id',$ecole)->where('s.ecole_id',$ecole)->where('s.statut','validee')
            ->whereBetween('s.date_cours',[$debut,$fin])
            ->when($classeId,fn ($q)=>$q->where('s.classe_id',$classeId));
        $totaux = (clone $base)->selectRaw("COUNT(DISTINCT s.id) as cours, SUM(CASE WHEN l.statut = 'present' THEN 1 ELSE 0 END) as presents, SUM(CASE WHEN l.statut = 'absent' THEN 1 ELSE 0 END) as absents")->first();
        $rapport = $base->groupBy('l.eleve_id')->selectRaw("l.eleve_id, MAX(l.nom) as nom, MAX(l.prenom) as prenom, MAX(l.matricule) as matricule, SUM(CASE WHEN l.statut = 'present' THEN 1 ELSE 0 END) as presents, SUM(CASE WHEN l.statut = 'absent' THEN 1 ELSE 0 END) as absents")
            ->orderBy('nom')->orderBy('prenom')->orderBy('l.eleve_id')->paginate(30)->withQueryString();
        return view('presences.rapports',compact('debut','fin','classeId','classes','totaux','rapport'));
    }
}
