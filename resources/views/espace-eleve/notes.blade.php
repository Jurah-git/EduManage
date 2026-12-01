@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <h2 class="fw-bold">
            <i class="bi bi-journal-check text-primary me-2"></i>
            Mes résultats scolaires
        </h2>

        <p class="text-muted">
            Consultez vos notes journalières et vos compositions.
        </p>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <strong>{{ $eleve->prenom }} {{ $eleve->nom }}</strong>
            <span class="text-muted ms-2">
                {{ $eleve->classe->nom ?? 'Classe non renseignée' }}
            </span>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            @if($notes->isEmpty())

                <div class="text-center py-5">
                    <i class="bi bi-clipboard-x fs-1 text-muted"></i>
                    <p class="text-muted mt-3">
                        Aucune note n'est disponible pour le moment.
                    </p>
                </div>

            @else

                @foreach($notes->groupBy(function ($note) {
                    return $note->periode
                        ? $note->periode->nom
                        : 'Période non définie';
                }) as $periodeNom => $notesPeriode)

                    <h5 class="fw-bold mt-3 mb-3">
                        <i class="bi bi-calendar3 text-primary me-2"></i>
                        {{ $periodeNom }}
                    </h5>

                    <div class="table-responsive mb-4">
                        <table class="table table-hover align-middle">

                            <thead class="table-light">
                                <tr>
                                    <th>Matière</th>
                                    <th>Évaluation</th>
                                    <th>Note</th>
                                    <th>Coefficient</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($notesPeriode as $note)
                                    <tr>
                                        <td class="fw-semibold">
                                            {{ $note->matiere->nom ?? 'Matière inconnue' }}
                                        </td>

                                        <td>
                                            @if($note->type === 'composition')
                                                <span class="badge bg-primary">
                                                    Composition
                                                </span>
                                            @else
                                                <span class="badge bg-info text-dark">
                                                    Journalier
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            <strong>
                                                {{ rtrim(rtrim(number_format($note->valeur, 2, '.', ''), '0'), '.') }}
                                                /
                                                {{ rtrim(rtrim(number_format($note->base, 2, '.', ''), '0'), '.') }}
                                            </strong>
                                        </td>

                                        <td>{{ $note->coef }}</td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>

                @endforeach

            @endif

        </div>
    </div>

</div>
@endsection