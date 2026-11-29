@extends('layouts.app')

@section('content')
    @php
        $eleve = $inscription->eleve;
        $statutActuel = $statuts[$inscription->statut]['label'] ?? $inscription->statut;
    @endphp

    <div class="detail-page">

        {{-- EN-TETE --}}
        <div class="detail-header">
            <div>
                <span class="detail-eyebrow">GESTION PARASCOLAIRE</span>
                <h2>
                    <i class="bi bi-person-vcard-fill"></i>
                    Détails de la demande
                </h2>
                <p>Consultez les informations de l'élève et traitez sa demande d'inscription.</p>
            </div>

            <a href="{{ route('admin.activites.inscriptions') }}" class="detail-back">
                <i class="bi bi-arrow-left"></i>
                Retour aux inscriptions
            </a>
        </div>

        {{-- IDENTITE --}}
        <div class="detail-card">

            <div class="detail-student">
                <div class="detail-photo">
                    @if ($eleve?->photo)
                        <img src="{{ asset('storage/' . $eleve->photo) }}" alt="Photo de l'élève">
                    @else
                        <i class="bi bi-person-fill"></i>
                    @endif
                </div>

                <div>
                    <span class="detail-label">ÉLÈVE</span>
                    <h3>
                        {{ $eleve?->nom ?? '' }}
                        {{ $eleve?->prenom ?? '' }}
                    </h3>
                    <p>
                        <i class="bi bi-card-text"></i>
                        Matricule : {{ $eleve?->matricule ?? 'Non renseigné' }}
                    </p>
                </div>

                <div class="detail-current-status">
                    <span>STATUT ACTUEL</span>
                    <strong class="{{ $statuts[$inscription->statut]['class'] ?? '' }}">
                        {{ $statutActuel }}
                    </strong>
                </div>
            </div>

            {{-- INFORMATIONS --}}
            <div class="detail-section-title">
                <i class="bi bi-info-circle-fill"></i>
                Informations de l'inscription
            </div>

            <div class="detail-grid">

                <div class="detail-info">
                    <span>Classe</span>
                    <strong>{{ $eleve?->classe?->nom ?? 'Non renseignée' }}</strong>
                </div>

                <div class="detail-info">
                    <span>Sexe</span>
                    <strong>{{ $eleve?->sexe ?? '—' }}</strong>
                </div>

                <div class="detail-info">
                    <span>Date de naissance</span>
                    <strong>
                        {{ $eleve?->date_naissance ? \Carbon\Carbon::parse($eleve->date_naissance)->format('d/m/Y') : '—' }}
                    </strong>
                </div>

                <div class="detail-info">
                    <span>Activité demandée</span>
                    <strong>{{ $inscription->activite?->nom ?? 'Activité supprimée' }}</strong>
                </div>

                <div class="detail-info">
                    <span>Année scolaire</span>
                    <strong>{{ $inscription->anneeScolaire?->nom ?? '—' }}</strong>
                </div>

                <div class="detail-info">
                    <span>Tarif appliqué</span>
                    <strong>
                        {{ number_format((float) $inscription->tarif_applique, 0, ',', ' ') }} Ar
                    </strong>
                </div>

                <div class="detail-info">
                    <span>Date de la demande</span>
                    <strong>
                        {{ $inscription->date_demande ? \Carbon\Carbon::parse($inscription->date_demande)->format('d/m/Y') : '—' }}
                    </strong>
                </div>

                <div class="detail-info">
                    <span>Identifiant de la demande</span>
                    <strong>#{{ $inscription->id }}</strong>
                </div>

            </div>

            {{-- OBSERVATIONS --}}
            <div class="detail-observation">
                <strong>
                    <i class="bi bi-chat-left-text-fill"></i>
                    Observations
                </strong>
                <p>
                    {{ $inscription->observations ?: 'Aucune observation renseignée.' }}
                </p>
            </div>

            {{-- DECISION --}}
            <div class="detail-decision">

                <div class="detail-decision-heading">
                    <div class="detail-decision-icon">
                        <i class="bi bi-clipboard-check-fill"></i>
                    </div>

                    <div>
                        <h4>Décision administrative</h4>
                        <p>Choisissez le statut à appliquer à cette demande.</p>
                    </div>
                </div>

                <div class="detail-actions">

                    {{-- ACCEPTER --}}
                    <form action="{{ route('admin.activites.inscriptions.statut', $inscription->id) }}" method="POST"
                        onsubmit="return confirm('Voulez-vous accepter cette demande ?')">

                        @csrf
                        @method('PATCH')

                        <input type="hidden" name="statut" value="acceptee">

                        <button type="submit" class="detail-action-btn detail-accept" @disabled($inscription->statut === 'acceptee')>
                            <i class="bi bi-check-circle-fill"></i>
                            Accepter
                        </button>
                    </form>

                    {{-- REFUSER --}}
                    <form action="{{ route('admin.activites.inscriptions.statut', $inscription->id) }}" method="POST"
                        onsubmit="return confirm('Voulez-vous refuser cette demande ?')">

                        @csrf
                        @method('PATCH')

                        <input type="hidden" name="statut" value="refusee">

                        <button type="submit" class="detail-action-btn detail-refuse" @disabled($inscription->statut === 'refusee')>
                            <i class="bi bi-x-circle-fill"></i>
                            Refuser
                        </button>
                    </form>

                    {{-- ANNULER --}}
                    <form action="{{ route('admin.activites.inscriptions.statut', $inscription->id) }}" method="POST"
                        onsubmit="return confirm('Voulez-vous annuler cette inscription ?')">

                        @csrf
                        @method('PATCH')

                        <input type="hidden" name="statut" value="annulee">

                        <button type="submit" class="detail-action-btn detail-cancel" @disabled($inscription->statut === 'annulee')>
                            <i class="bi bi-slash-circle-fill"></i>
                            Annuler
                        </button>
                    </form>

                </div>
            </div>

        </div>

    </div>

    <style>
        .detail-page {
            padding: 25px;
            color: #17243b;
        }

        .detail-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 23px;
        }

        .detail-eyebrow {
            color: #2563eb;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .detail-header h2 {
            margin: 7px 0;
            font-size: 23px;
            font-weight: 850;
        }

        .detail-header h2 i {
            color: #2563eb;
        }

        .detail-header p {
            margin: 0;
            color: #718096;
            font-size: 12px;
        }

        .detail-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 15px;
            border: 1px solid #dbe3ef;
            border-radius: 9px;
            color: #334155;
            background: white;
            text-decoration: none;
            font-size: 12px;
            font-weight: 750;
        }

        .detail-back:hover {
            color: #2563eb;
            border-color: #2563eb;
        }

        .detail-card {
            padding: 25px;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 8px 30px rgba(15, 23, 42, .05);
        }

        .detail-student {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 20px;
            margin-bottom: 27px;
            border: 1px solid #dbeafe;
            border-radius: 13px;
            background: #f8fafc;
        }

        .detail-photo {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 85px;
            height: 85px;
            flex-shrink: 0;
            overflow: hidden;
            border-radius: 13px;
            color: #2563eb;
            background: #dbeafe;
            font-size: 36px;
        }

        .detail-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .detail-label,
        .detail-current-status span {
            color: #2563eb;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .detail-student h3 {
            margin: 5px 0;
            font-size: 19px;
            font-weight: 850;
        }

        .detail-student p {
            margin: 0;
            color: #718096;
            font-size: 11px;
        }

        .detail-current-status {
            display: flex;
            flex-direction: column;
            gap: 7px;
            margin-left: auto;
            text-align: right;
        }

        .detail-current-status strong {
            font-size: 12px;
        }

        .ins-status-accepted {
            color: #15803d;
        }

        .ins-status-pending {
            color: #d97706;
        }

        .ins-status-refused {
            color: #dc2626;
        }

        .ins-status-cancelled {
            color: #64748b;
        }

        .detail-section-title {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 15px;
            font-size: 14px;
            font-weight: 850;
        }

        .detail-section-title i {
            color: #2563eb;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }

        .detail-info {
            padding: 15px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #fff;
        }

        .detail-info span {
            display: block;
            margin-bottom: 6px;
            color: #718096;
            font-size: 10px;
        }

        .detail-info strong {
            color: #17243b;
            font-size: 12px;
            font-weight: 750;
            overflow-wrap: anywhere;
        }

        .detail-observation {
            padding: 16px;
            margin-top: 20px;
            border-radius: 11px;
            background: #f1f5f9;
        }

        .detail-observation strong {
            font-size: 12px;
        }

        .detail-observation strong i {
            color: #2563eb;
            margin-right: 5px;
        }

        .detail-observation p {
            margin: 8px 0 0;
            color: #64748b;
            font-size: 12px;
            line-height: 1.7;
        }

        .detail-decision {
            padding: 20px;
            margin-top: 23px;
            border: 1px solid #dbeafe;
            border-radius: 13px;
            background: #f8fafc;
        }

        .detail-decision-heading {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 18px;
        }

        .detail-decision-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 43px;
            height: 43px;
            border-radius: 11px;
            color: #2563eb;
            background: #dbeafe;
            font-size: 19px;
        }

        .detail-decision h4 {
            margin: 0 0 5px;
            font-size: 14px;
            font-weight: 850;
        }

        .detail-decision-heading p {
            margin: 0;
            color: #718096;
            font-size: 11px;
        }

        .detail-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .detail-actions form {
            margin: 0;
        }

        .detail-action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-width: 125px;
            padding: 11px 17px;
            border: none;
            border-radius: 9px;
            color: #fff;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
        }

        .detail-action-btn:hover:not(:disabled) {
            filter: brightness(.92);
            transform: translateY(-1px);
        }

        .detail-action-btn:disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        .detail-accept {
            background: #15803d;
        }

        .detail-refuse {
            background: #dc2626;
        }

        .detail-cancel {
            background: #64748b;
        }

        @media (max-width: 700px) {
            .detail-page {
                padding: 14px;
            }

            .detail-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .detail-student {
                flex-wrap: wrap;
            }

            .detail-current-status {
                width: 100%;
                margin-left: 0;
                text-align: left;
            }

            .detail-grid {
                grid-template-columns: 1fr;
            }

            .detail-actions,
            .detail-actions form,
            .detail-action-btn {
                width: 100%;
            }

            .detail-actions {
                flex-direction: column;
            }
        }

        html[data-app-theme="dark"] .detail-page {
            color: #e5eaf3;
        }

        html[data-app-theme="dark"] .detail-card,
        html[data-app-theme="dark"] .detail-info {
            background: #172235;
            border-color: #334155;
        }

        html[data-app-theme="dark"] .detail-student,
        html[data-app-theme="dark"] .detail-decision {
            background: #111c2e;
            border-color: #334155;
        }

        html[data-app-theme="dark"] .detail-student h3,
        html[data-app-theme="dark"] .detail-section-title,
        html[data-app-theme="dark"] .detail-info strong,
        html[data-app-theme="dark"] .detail-decision h4 {
            color: #e5eaf3;
        }

        html[data-app-theme="dark"] .detail-observation {
            background: #111c2e;
        }

        html[data-app-theme="dark"] .detail-back {
            color: #e5eaf3;
            background: #172235;
            border-color: #334155;
        }
    </style>
@endsection
