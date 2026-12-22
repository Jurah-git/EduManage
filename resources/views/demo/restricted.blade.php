@extends('demo.base')
@section('title','Fonction réservée')
@section('content')
<span class="pill">Mode démonstration</span>
<h1>Fonction temporairement réservée</h1>
<p>Cette action n'est pas ouverte aux essais publics. Vous pouvez consulter les modules autorisés et créer des classes de test.</p>
<a class="btn" href="{{ route('dashboard') }}">Retour au tableau de bord</a>
@endsection
