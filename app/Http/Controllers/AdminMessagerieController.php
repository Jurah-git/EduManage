<?php
namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\ParentEleve;
use App\Services\WebPushService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AdminMessagerieController extends Controller
{
    /**
     * Récupérer l'établissement de l'utilisateur connecté.
     */
    private function ecoleId(): int
    {
        $ecoleId = auth()->user()?->ecole_id;

        abort_unless(
            $ecoleId,
            403,
            "Aucun établissement n'est associé à votre compte."
        );

        return (int) $ecoleId;
    }

    /**
     * Vérifier les permissions de la messagerie des parents.
     */
    private function verifierPermission(string $permission): void
    {
        abort_unless(
            auth()->user()?->aPermission(
                'messagerie_parents.' . $permission
            ),
            403,
            'Vous n’avez pas l’autorisation d’effectuer cette action.'
        );
    }

    /**
     * Vérifier qu'une conversation appartient à l'établissement connecté.
     */
    private function verifierConversation(
        Conversation $conversation
    ): void {
        abort_unless(
            (int) $conversation->ecole_id === $this->ecoleId(),
            404
        );
    }

    /**
     * Vérifier qu'un message appartient à la conversation
     * et à l'établissement connecté.
     */
    private function verifierMessage(
        Conversation $conversation,
        Message $message
    ): void {
        abort_unless(
            (int) $message->conversation_id === (int) $conversation->id
            && (int) $message->ecole_id === $this->ecoleId()
            && (int) $conversation->ecole_id === (int) $message->ecole_id,
            404
        );
    }

    /**
     * Vérifier que le parent associé à une conversation
     * appartient au même établissement.
     */
    private function verifierParent(Conversation $conversation): void
    {
        $conversation->loadMissing('parent.user');

        $parent = $conversation->parent;

        abort_unless(
            $parent
            && (int) $parent->ecole_id === $this->ecoleId(),
            404
        );

        if ($parent->user) {
            abort_unless(
                (int) $parent->user->ecole_id === $this->ecoleId(),
                404
            );
        }
    }

    /**
     * Liste des conversations de l'établissement.
     */

    public function index()
    {
        $this->verifierPermission('voir');

        $ecoleId = $this->ecoleId();

        $conversations = Conversation::where('ecole_id', $ecoleId)
            ->whereHas('parent', function ($query) use ($ecoleId) {
                $query->where('ecole_id', $ecoleId);
            })
            ->with([
                'parent'         => function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId)
                        ->with([
                            'user' => function ($userQuery) use ($ecoleId) {
                                $userQuery->where('ecole_id', $ecoleId);
                            },
                        ]);
                },
                'dernierMessage' => function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId)
                        ->with([
                            'expediteur' => function ($userQuery) use ($ecoleId) {
                                $userQuery->where('ecole_id', $ecoleId);
                            },
                        ]);
                },
            ])
            ->withCount([
                'messages as messages_non_lus' => function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId)
                        ->where('sender_id', '!=', auth()->id())
                        ->whereNull('read_at');
                },
            ])
            ->orderByDesc('last_message_at')
            ->paginate(20);

        return view('admin.messagerie.index', compact('conversations'));
    }

    /**
     * Afficher une conversation et marquer ses messages comme lus.
     */
    public function show(Conversation $conversation)
    {
        $this->verifierPermission('voir');

        $this->verifierConversation($conversation);
        $this->verifierParent($conversation);

        $ecoleId = $this->ecoleId();

        $conversation->load([
            'parent.user',
        ]);

        $conversation->messages()
            ->where('ecole_id', $ecoleId)
            ->where('sender_id', '!=', auth()->id())
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
            ]);

        $messages = $conversation->messages()
            ->where('ecole_id', $ecoleId)
            ->with('expediteur')
            ->whereDoesntHave('masquages', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->orderBy('created_at')
            ->get();

        return view(
            'admin.messagerie.show',
            compact('conversation', 'messages')
        );
    }

    /**
     * Répondre à une conversation.
     */
    public function repondre(
        Request $request,
        Conversation $conversation
    ) {
        $this->verifierPermission('repondre');

        $this->verifierConversation($conversation);
        $this->verifierParent($conversation);

        $ecoleId = $this->ecoleId();

        $validated = $request->validate([
            'contenu' => [
                'required',
                'string',
                'min:1',
                'max:3000',
            ],
        ]);

        $parentUser = $conversation->parent?->user;

        if (! $parentUser || $parentUser->trashed()) {
            return back()->with(
                'error',
                'Impossible de répondre : le compte utilisateur de ce parent est supprimé ou indisponible.'
            );
        }

        DB::transaction(function () use (
            $conversation,
            $validated,
            $ecoleId,
            $request
        ) {
            $conversationVerrouillee = Conversation::where('id', $conversation->id)
                ->where('ecole_id', $ecoleId)
                ->lockForUpdate()
                ->firstOrFail();

            $conversationVerrouillee->messages()->create([
                'ecole_id'  => $ecoleId,
                'sender_id' => $request->user()->id,
                'contenu'   => $validated['contenu'],
            ]);

            $conversationVerrouillee->update([
                'last_message_at' => now(),
            ]);
        });

        // Notification Push envoyée au parent.
        try {
            app(WebPushService::class)->sendToUser(
                (int) $parentUser->id,
                'Réponse de l’administration — EduManage',
                Str::limit($validated['contenu'], 120),
                route('parent.messagerie.index')
            );
        } catch (\Throwable $e) {
            Log::warning(
                'Erreur notification Push parent : ' . $e->getMessage()
            );
        }

        return redirect()
            ->route('admin.messagerie.show', $conversation)
            ->with('success', 'Votre réponse a été envoyée.');
    }

    /**
     * Modifier son propre message.
     */
    public function modifier(
        Request $request,
        Conversation $conversation,
        Message $message
    ) {
        $this->verifierPermission('modifier');

        $this->verifierConversation($conversation);
        $this->verifierMessage($conversation, $message);

        abort_unless(
            (int) $message->sender_id === (int) $request->user()->id,
            403,
            'Vous ne pouvez modifier que vos propres messages.'
        );

        $validated = $request->validate([
            'contenu' => [
                'required',
                'string',
                'min:1',
                'max:3000',
            ],
        ]);

        $message->update([
            'contenu' => $validated['contenu'],
        ]);

        return back()->with(
            'success',
            'Message modifié avec succès.'
        );
    }

    /**
     * Masquer un message uniquement pour l'administrateur connecté.
     */
    public function masquer(
        Request $request,
        Conversation $conversation,
        Message $message
    ) {
        $this->verifierPermission('masquer');

        $this->verifierConversation($conversation);
        $this->verifierMessage($conversation, $message);

        $message->masquages()->firstOrCreate([
            'user_id' => $request->user()->id,
        ]);

        return back()->with(
            'success',
            'Message masqué dans votre espace.'
        );
    }

    /**
     * Supprimer définitivement un message pour les deux utilisateurs.
     */
    public function supprimerPourTous(
        Request $request,
        Conversation $conversation,
        Message $message
    ) {
        $this->verifierPermission('supprimer');

        $this->verifierConversation($conversation);
        $this->verifierMessage($conversation, $message);

        abort_unless(
            (int) $message->sender_id === (int) $request->user()->id,
            403,
            'Seul l’expéditeur peut supprimer ce message pour tout le monde.'
        );

        DB::transaction(function () use (
            $conversation,
            $message
        ) {
            $message->delete();

            $conversation->update([
                'last_message_at' => $conversation->messages()
                    ->latest('created_at')
                    ->value('created_at'),
            ]);
        });

        return back()->with(
            'success',
            'Message supprimé pour tout le monde.'
        );
    }

    /**
     * Ouvrir ou créer la discussion avec un parent.
     */
    public function ouvrirPourParent(ParentEleve $parent)
    {
        $this->verifierPermission('voir');

        $ecoleId = $this->ecoleId();

        // Vérifier que le parent appartient à l'établissement connecté.
        abort_unless(
            (int) $parent->ecole_id === $ecoleId,
            404
        );

        // Rechercher la discussion existante.
        $conversation = Conversation::where('ecole_id', $ecoleId)
            ->where('parent_id', $parent->id)
            ->latest('last_message_at')
            ->first();

        // Créer une discussion si aucune n'existe.
        if (! $conversation) {
            $conversation = Conversation::create([
                'parent_id'       => $parent->id,
                'ecole_id'        => $ecoleId,
                'last_message_at' => now(),
            ]);
        }

        return redirect()->route('admin.messagerie.show', $conversation);
    }
}