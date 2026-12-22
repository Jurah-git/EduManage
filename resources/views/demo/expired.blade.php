@extends('demo.base')
@section('title','Essai terminé')
@section('content')
<span class="pill" style="background:#fef3c7;color:#92400e">Accès démo indisponible</span>
<h1>Votre essai est terminé ou suspendu</h1>
<p>Merci d'avoir testé EduManage. Contactez l'équipe EduManage pour demander une prolongation ou transformer votre essai en abonnement.</p>
<a class="btn" href="{{ route('login') }}">Retour à la connexion</a>
@endsection
