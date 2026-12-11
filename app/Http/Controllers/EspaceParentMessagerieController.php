<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EspaceParentMessagerieController extends Controller
{
    /**
     * Récupérer le parent connecté dans son établissement.
     */
    private function parentConnecte(Request $request)
    {
        $user = $request->user();

        abort_if(
            ! $user || ! $user->ecole_id,
            403,
            'Aucun établissement associé à votre compte.'
        );

        $parent = $user->parentEleve()
            ->where('ecole_id', $user->ecole_id)
            ->first();

        abort_unless(
            $parent,
            403,
            'Accès réservé aux parents.'
        );

        return $parent;
    }

    /**
     * Récupérer ou créer la conversation du parent
     * dans son établissement.
     */
    private function obtenirConversation($parent): Conversation
    {
        return Conversation::firstOrCreate(
            [
                'ecole_id' => $parent->ecole_id,
                'parent_id' => $parent->id,
            ]
        );
    }

    /**
     * Vérifier qu'un message et sa conversation
     * appartiennent au parent et à son établissement.
     */
    private function verifierAccesMessage(
        Request $request,
        Message $message
    ): Conversation {
        $parent = $this->parentConnecte($request);

        $conversation = Conversation::where('ecole_id', $parent->ecole_id)
            ->where('parent_id', $parent->id)
            ->whereKey($message->conversation_id)
            ->first();

        abort_unless($conversation, 404);

        abort_unless(
            (int) $message->ecole_id === (int) $parent->ecole_id,
            404
        );

        return $conversation;
    }

    /**
     * Afficher la messagerie du parent.
     */
    public function index(Request $request)
    {
        $parent = $this->parentConnecte($request);

        $user = $request->user();

        $conversation = $this->obtenirConversation($parent);

        // Marquer comme lus uniquement les messages
        // reçus dans cette conversation et cet établissement.
        Message::where('ecole_id', $parent->ecole_id)
            ->where('conversation_id', $conversation->id)
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
            ]);

        $messages = Message::with([
                'expediteur' => function ($query) use ($parent) {
                    $query->where('ecole_id', $parent->ecole_id);
                },
            ])
            ->where('ecole_id', $parent->ecole_id)
            ->where('conversation_id', $conversation->id)
            ->whereDoesntHave('masquages', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->orderBy('created_at')
            ->get();

        return view('parent.messagerie.index', compact(
            'conversation',
            'messages'
        ));
    }

    /**
     * Envoyer un message à l'administration.
     */
    public function envoyer(Request $request)
    {
        $validated = $request->validate([
            'contenu' => [
                'required',
                'string',
                'min:1',
                'max:3000',
            ],
        ]);

        $parent = $this->parentConnecte($request);

        $user = $request->user();

        DB::transaction(function () use (
            $parent,
            $user,
            $validated
        ) {
            $conversation = Conversation::firstOrCreate(
                [
                    'ecole_id' => $parent->ecole_id,
                    'parent_id' => $parent->id,
                ]
            );

            Message::create([
                'ecole_id' => $parent->ecole_id,
                'conversation_id' => $conversation->id,
                'sender_id' => $user->id,
                'contenu' => $validated['contenu'],
            ]);

            $conversation->update([
                'last_message_at' => now(),
            ]);
        });

        return redirect()
            ->route('parent.messagerie.index')
            ->with('success', 'Votre message a été envoyé.');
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
     * Masquer le message uniquement dans l'espace du parent.
     */
    public function masquer(Request $request, Message $message)
    {
        $this->verifierAccesMessage($request, $message);

        $message->masquages()->firstOrCreate([
            'user_id' => $request->user()->id,
        ]);

        return back()->with(
            'success',
            'Message masqué dans votre espace.'
        );
    }

    /**
     * Supprimer définitivement le message pour les deux utilisateurs.
     */
    public function supprimerPourTous(
        Request $request,
        Message $message
    ) {
        $conversation = $this->verifierAccesMessage(
            $request,
            $message
        );

        abort_unless(
            (int) $message->sender_id === (int) $request->user()->id,
            403,
            'Seul l’expéditeur peut supprimer ce message pour tout le monde.'
        );

        DB::transaction(function () use ($message, $conversation) {
            // Supprimer le message.
            $message->delete();

            // Recalculer la date du dernier message
            // dans la conversation du même établissement.
            $conversation->update([
                'last_message_at' => Message::where(
                    'ecole_id',
                    $conversation->ecole_id
                )
                    ->where('conversation_id', $conversation->id)
                    ->latest('created_at')
                    ->value('created_at'),
            ]);
        });

        return back()->with(
            'success',
            'Message supprimé pour tout le monde.'
        );
    }
}