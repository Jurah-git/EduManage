<?php
namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Services\WebPushService;
use Illuminate\Http\Request;

class AdminMessagerieController extends Controller
{

    /**
     * Vérifier les permissions de la messagerie des parents.
     */
    private function verifierPermission(string $permission): void
    {
        abort_unless(
            auth()->user()?->aPermission('messagerie_parents.' . $permission),
            403,
            'Vous n’avez pas l’autorisation d’effectuer cette action.'
        );
    }
    public function index()
    {
        $this->verifierPermission('voir');
        $conversations = Conversation::with([
            'parent.user',
            'dernierMessage.expediteur',
        ])
            ->withCount([
                'messages as messages_non_lus' => function ($query) {
                    $query->where('sender_id', '!=', auth()->id())
                        ->whereNull('read_at');
                },
            ])
            ->orderByDesc('last_message_at')
            ->paginate(20);

        return view('admin.messagerie.index', compact('conversations'));
    }

    public function show(Conversation $conversation)
    {
        $this->verifierPermission('voir');
        $conversation->load([
            'parent.user',
        ]);

        $conversation->messages()
            ->where('sender_id', '!=', auth()->id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = $conversation->messages()
            ->with('expediteur')
            ->whereDoesntHave('masquages', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->orderBy('created_at')
            ->get();

        return view('admin.messagerie.show', compact(
            'conversation',
            'messages'
        ));
    }

    public function repondre(Request $request, Conversation $conversation)
    {
        $this->verifierPermission('repondre');

        $request->validate([
            'contenu' => ['required', 'string', 'min:1', 'max:3000'],
        ]);

        $parentUser = $conversation->parent?->user;

        if (! $parentUser || $parentUser->trashed()) {
            return back()->with(
                'error',
                'Impossible de répondre : le compte utilisateur de ce parent est supprimé ou indisponible.'
            );
        }

        $conversation->messages()->create([
            'sender_id' => $request->user()->id,
            'contenu'   => $request->contenu,
        ]);

        $conversation->update(['last_message_at' => now()]);

        // Notification Push envoyée au parent
        try {
            app(WebPushService::class)->sendToUser(
                (int) $parentUser->id,
                'Réponse de l’administration — EduManage',
                \Illuminate\Support\Str::limit($request->contenu, 120),
                route('parent.messagerie.index')
            );
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning(
                'Erreur notification Push parent : ' . $e->getMessage()
            );
        }

        return redirect()
            ->route('admin.messagerie.show', $conversation)
            ->with('success', 'Votre réponse a été envoyée.');
    }

    /**
     * Vérifier que le message appartient à la conversation.
     */
    private function verifierMessage(
        Conversation $conversation,
        Message $message
    ): void {
        abort_unless(
            (int) $message->conversation_id === (int) $conversation->id,
            404
        );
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
        $this->verifierMessage($conversation, $message);

        abort_unless(
            (int) $message->sender_id === (int) $request->user()->id,
            403,
            'Vous ne pouvez modifier que vos propres messages.'
        );

        $validated = $request->validate([
            'contenu' => ['required', 'string', 'min:1', 'max:3000'],
        ]);

        $message->update([
            'contenu' => $validated['contenu'],
        ]);

        return back()->with('success', 'Message modifié avec succès.');
    }

    /**
     * Masquer le message uniquement pour l'administrateur connecté.
     */
    public function masquer(
        Request $request,
        Conversation $conversation,
        Message $message
    ) {
        $this->verifierPermission('masquer');
        $this->verifierMessage($conversation, $message);

        $message->masquages()->firstOrCreate([
            'user_id' => $request->user()->id,
        ]);

        return back()->with('success', 'Message masqué dans votre espace.');
    }

    /**
     * Supprimer définitivement le message pour les deux utilisateurs.
     */
    public function supprimerPourTous(
        Request $request,
        Conversation $conversation,
        Message $message
    ) {
        $this->verifierPermission('supprimer');
        $this->verifierMessage($conversation, $message);

        abort_unless(
            (int) $message->sender_id === (int) $request->user()->id,
            403,
            'Seul l’expéditeur peut supprimer ce message pour tout le monde.'
        );

        $message->delete();

        $conversation->update([
            'last_message_at' => $conversation->messages()
                ->latest('created_at')
                ->value('created_at'),
        ]);

        return back()->with('success', 'Message supprimé pour tout le monde.');
    }
}