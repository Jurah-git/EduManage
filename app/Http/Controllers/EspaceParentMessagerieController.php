<?php
namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Services\WebPushService;
use Illuminate\Http\Request;

class EspaceParentMessagerieController extends Controller
{
    public function index(Request $request)
    {
        $parent = $request->user()->parentEleve;

        abort_unless($parent, 403, 'Accès réservé aux parents.');

        $conversation = Conversation::firstOrCreate([
            'parent_id' => $parent->id,
        ]);

        $conversation->messages()
            ->where('sender_id', '!=', $request->user()->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = $conversation->messages()
            ->with('expediteur')
            ->whereDoesntHave('masquages', function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            })
            ->orderBy('created_at')
            ->get();

        return view('parent.messagerie.index', compact(
            'conversation',
            'messages'
        ));
    }

    public function envoyer(Request $request)
    {
        $request->validate([
            'contenu' => ['required', 'string', 'min:1', 'max:3000'],
        ]);

        $parent = $request->user()->parentEleve;

        abort_unless($parent, 403, 'Accès réservé aux parents.');

        $conversation = Conversation::firstOrCreate([
            'parent_id' => $parent->id,
        ]);

        $conversation->messages()->create([
            'sender_id' => $request->user()->id,
            'contenu'   => $request->contenu,
        ]);

        $conversation->update(['last_message_at' => now()]);

        

        return redirect()
            ->route('parent.messagerie.index')
            ->with('success', 'Votre message a été envoyé.');
    }

    /**
     * Vérifier que le message appartient bien à la conversation du parent.
     */
    private function verifierAccesMessage(
        Request $request,
        Message $message
    ): Conversation {
        $parent = $request->user()->parentEleve;

        abort_unless($parent, 403, 'Accès réservé aux parents.');

        $conversation = $message->conversation;

        abort_unless(
            $conversation && (int) $conversation->parent_id === (int) $parent->id,
            404
        );

        return $conversation;
    }

    /**
     * Modifier son propre message.
     */
    public function modifier(Request $request, Message $message)
    {
        $this->verifierAccesMessage($request, $message);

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
     * Masquer le message uniquement dans l'espace du parent.
     */
    public function masquer(Request $request, Message $message)
    {
        $this->verifierAccesMessage($request, $message);

        $message->masquages()->firstOrCreate([
            'user_id' => $request->user()->id,
        ]);

        return back()->with('success', 'Message masqué dans votre espace.');
    }

    /**
     * Supprimer définitivement le message pour les deux utilisateurs.
     */
    public function supprimerPourTous(Request $request, Message $message)
    {
        $conversation = $this->verifierAccesMessage($request, $message);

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