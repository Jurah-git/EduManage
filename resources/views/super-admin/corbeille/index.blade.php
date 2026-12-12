@extends('super-admin.layouts.app')

@section('title', 'Corbeille')
@section('page-heading', 'Corbeille et récupération')

@section('content')

<style>
    .trash-page {
        color: var(--text);
    }

    .trash-hero {
        background: linear-gradient(135deg, #681827, #b91c2c);
        color: #fff;
        padding: 30px;
        border-radius: 20px;
        margin-bottom: 24px;
    }

    .trash-hero h2 {
        color: #fff !important;
        font-weight: 800;
        margin: 0 0 10px;
    }

    .trash-hero p {
        color: #ffe5e8;
        margin: 0;
    }

    .trash-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 24px;
    }

    .trash-stat,
    .trash-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 22px;
        color: var(--text);
    }

    .trash-stat {
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .trash-icon {
        width: 55px;
        height: 55px;
        border-radius: 15px;
        background: var(--red-light);
        color: var(--red);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        flex-shrink: 0;
    }

    .trash-number {
        font-size: 30px;
        font-weight: 800;
        color: var(--text-strong);
    }

    .trash-label {
        font-size: 13px;
        color: var(--muted);
    }

    .trash-card {
        margin-bottom: 24px;
    }

    .trash-card h4 {
        color: var(--text-strong);
        font-weight: 800;
        margin-bottom: 20px;
    }

    .trash-search {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .trash-search input {
        flex: 1;
        min-width: 180px;
        padding: 12px;
        background: var(--surface-soft);
        border: 1px solid var(--border);
        color: var(--text);
        border-radius: 10px;
    }

    .trash-table-wrap {
        overflow-x: auto;
    }

    .trash-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .trash-table th {
        background: var(--surface-soft);
        color: var(--text-strong);
        padding: 14px;
        font-size: 12px;
        text-transform: uppercase;
        text-align: left;
    }

    .trash-table td {
        padding: 16px 14px;
        border-bottom: 1px solid var(--border);
        color: var(--text);
        vertical-align: middle;
        font-size: 14px;
    }

    .trash-name {
        font-weight: 800;
        color: var(--text-strong);
    }

    .trash-muted {
        color: var(--muted);
        font-size: 12px;
    }

    .trash-badge {
        display: inline-block;
        padding: 6px 10px;
        background: var(--red-light);
        color: var(--red);
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
    }

    .trash-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 14px;
        border: none;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .trash-btn-restore {
        background: #15803d;
        color: #fff !important;
    }

    .trash-btn-restore:hover {
        background: #166534;
    }

    .trash-btn-search {
        background: var(--red);
        color: #fff !important;
    }

    .trash-btn-reset {
        background: var(--surface-soft);
        color: var(--text) !important;
        border: 1px solid var(--border);
    }

    .trash-empty {
        padding: 40px 15px;
        text-align: center;
        color: var(--muted);
    }

    .trash-empty i {
        display: block;
        font-size: 38px;
        margin-bottom: 12px;
    }

    .trash-check {
        display: flex;
        align-items: flex-start;
        gap: 7px;
        font-size: 12px;
        margin-bottom: 10px;
        color: var(--text);
    }

    .trash-pagination {
        margin-top: 20px;
    }

    @media(max-width: 650px) {
        .trash-stats {
            grid-template-columns: 1fr;
        }

        .trash-hero,
        .trash-card {
            padding: 17px;
        }
    }
</style>

<div class="trash-page">

    <div class="trash-hero">
        <h2>
            <i class="bi bi-trash3 me-2"></i>
            Corbeille et récupération
        </h2>

        <p>
            Retrouvez et restaurez les comptes administrateurs
            et les établissements supprimés.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger mb-4">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="trash-stats">

        <div class="trash-stat">
            <div class="trash-icon">
                <i class="bi bi-person-x-fill"></i>
            </div>

            <div>
                <div class="trash-number">{{ $totalComptes }}</div>
                <div class="trash-label">
                    Administrateurs supprimés
                </div>
            </div>
        </div>

        <div class="trash-stat">
            <div class="trash-icon">
                <i class="bi bi-buildings"></i>
            </div>

            <div>
                <div class="trash-number">{{ $totalEcoles }}</div>
                <div class="trash-label">
                    Établissements supprimés
                </div>
            </div>
        </div>

    </div>

    <div class="trash-card">

        <form method="GET"
              action="{{ route('super-admin.corbeille.index') }}"
              class="trash-search">

            <input type="search"
                   name="search"
                   value="{{ $search }}"
                   placeholder="Rechercher un nom ou une adresse email...">

            <button type="submit"
                    class="trash-btn trash-btn-search">
                <i class="bi bi-search"></i>
                Rechercher
            </button>

            <a href="{{ route('super-admin.corbeille.index') }}"
               class="trash-btn trash-btn-reset">
                Réinitialiser
            </a>

        </form>

    </div>

    <div class="trash-card">

        <h4>
            <i class="bi bi-people me-2"></i>
            Comptes administrateurs supprimés
        </h4>

        @if($comptes->isEmpty())

            <div class="trash-empty">
                <i class="bi bi-person-check"></i>
                Aucun compte administrateur supprimé.
            </div>

        @else

            <div class="trash-table-wrap">

                <table class="trash-table">

                    <thead>
                        <tr>
                            <th>Administrateur</th>
                            <th>Établissement</th>
                            <th>Date de suppression</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($comptes as $compte)

                            <tr>
                                <td>
                                    <div class="trash-name">
                                        {{ $compte->name }}
                                    </div>

                                    <div class="trash-muted">
                                        {{ $compte->email }}
                                    </div>

                                    <div class="trash-muted">
                                        ID : {{ $compte->id }}
                                    </div>
                                </td>

                                <td>
                                    {{ $compte->ecole?->nom ?? 'Établissement introuvable' }}

                                    @if($compte->ecole?->trashed())
                                        <div class="mt-2">
                                            <span class="trash-badge">
                                                École supprimée
                                            </span>
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    {{ $compte->deleted_at?->format('d/m/Y H:i') }}
                                </td>

                                <td>

                                    @if($compte->ecole)

                                        <form method="POST"
                                              action="{{ route('super-admin.corbeille.comptes.restore', $compte->id) }}"
                                              onsubmit="return confirm('Confirmer la restauration de ce compte ?')">

                                            @csrf
                                            @method('PATCH')

                                            @if($compte->ecole->trashed())

                                                <label class="trash-check">

                                                    <input type="checkbox"
                                                           name="restaurer_ecole"
                                                           value="1"
                                                           required>

                                                    Restaurer également
                                                    l'établissement

                                                </label>

                                            @endif

                                            <button type="submit"
                                                    class="trash-btn trash-btn-restore">

                                                <i class="bi bi-arrow-counterclockwise"></i>
                                                Restaurer

                                            </button>

                                        </form>

                                        <details class="mt-2">
                                            <summary class="trash-btn"
                                                     style="background:#b91c1c;color:#fff;">
                                                <i class="bi bi-trash3-fill"></i>
                                                Supprimer définitivement
                                            </summary>

                                            <form method="POST"
                                                  class="mt-2"
                                                  action="{{ route('super-admin.corbeille.comptes.force-delete', $compte->id) }}"
                                                  onsubmit="return confirm('Cette suppression est irréversible. Continuer ?')">

                                                @csrf
                                                @method('DELETE')

                                                <p style="color:var(--red);font-size:12px;">
                                                    Attention : cette action est irréversible.
                                                </p>

                                                <input type="text"
                                                       name="confirmation"
                                                       placeholder="Saisir SUPPRIMER"
                                                       pattern="SUPPRIMER"
                                                       autocomplete="off"
                                                       required
                                                       style="width:100%;padding:9px;margin-bottom:8px;border-radius:8px;border:1px solid var(--border);background:var(--surface-soft);color:var(--text);">

                                                <button type="submit"
                                                        class="trash-btn"
                                                        style="background:#b91c1c;color:#fff;">
                                                    <i class="bi bi-trash3"></i>
                                                    Confirmer la suppression
                                                </button>

                                            </form>
                                        </details>


                                    @else

                                        <span class="trash-badge">
                                            Restauration impossible
                                        </span>

                                    @endif

                                </td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <div class="trash-pagination">
                {{ $comptes->links('pagination::bootstrap-5') }}
            </div>

        @endif

    </div>

    <div class="trash-card">

        <h4>
            <i class="bi bi-buildings me-2"></i>
            Établissements supprimés
        </h4>

        @if($ecoles->isEmpty())

            <div class="trash-empty">
                <i class="bi bi-building-check"></i>
                Aucun établissement supprimé.
            </div>

        @else

            <div class="trash-table-wrap">

                <table class="trash-table">

                    <thead>
                        <tr>
                            <th>Établissement</th>
                            <th>Email</th>
                            <th>Date de suppression</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($ecoles as $ecole)

                            <tr>

                                <td>
                                    <div class="trash-name">
                                        {{ $ecole->nom }}
                                    </div>

                                    <div class="trash-muted">
                                        ID : {{ $ecole->id }}
                                    </div>
                                </td>

                                <td>
                                    {{ $ecole->email ?? 'Non renseigné' }}
                                </td>

                                <td>
                                    {{ $ecole->deleted_at?->format('d/m/Y H:i') }}
                                </td>

                                <td>

                                    <form method="POST"
                                          action="{{ route('super-admin.corbeille.ecoles.restore', $ecole->id) }}"
                                          onsubmit="return confirm('Restaurer cet établissement ?')">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="trash-btn trash-btn-restore">

                                            <i class="bi bi-arrow-counterclockwise"></i>
                                            Restaurer

                                        </button>

                                    </form>

                                        @if ((int) $ecole->id !== 1)

                                            <details class="mt-2">

                                                <summary class="trash-btn"
                                                         style="background:#b91c1c;color:#ffffff;cursor:pointer;">

                                                    <i class="bi bi-trash3-fill"></i>
                                                    Supprimer définitivement

                                                </summary>

                                                <form method="POST"
                                                      class="mt-3"
                                                      action="{{ route('super-admin.corbeille.ecoles.force-delete', $ecole->id) }}"
                                                      onsubmit="return confirm('ATTENTION : cet établissement et ses données SQL seront supprimés définitivement. Continuer ?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <div style="
                                                        background:rgba(220,38,38,.10);
                                                        border:1px solid #dc2626;
                                                        border-radius:10px;
                                                        padding:12px;
                                                        margin-bottom:10px;
                                                        color:var(--text);
                                                        font-size:12px;
                                                    ">

                                                        <strong style="color:var(--red);">
                                                            <i class="bi bi-exclamation-triangle-fill"></i>
                                                            Suppression irréversible
                                                        </strong>

                                                        <p class="mt-2 mb-0">
                                                            Tous les utilisateurs, élèves,
                                                            enseignants, notes, bulletins,
                                                            paiements et autres données SQL
                                                            de cet établissement seront supprimés.
                                                        </p>

                                                    </div>

                                                    <label class="mb-2"
                                                           style="font-size:12px;color:var(--text);">
                                                        Saisissez SUPPRIMER pour confirmer :
                                                    </label>

                                                    <input type="text"
                                                           name="confirmation"
                                                           placeholder="SUPPRIMER"
                                                           pattern="SUPPRIMER"
                                                           autocomplete="off"
                                                           required
                                                           style="
                                                               width:100%;
                                                               padding:10px;
                                                               border-radius:9px;
                                                               border:1px solid var(--border);
                                                               background:var(--surface-soft);
                                                               color:var(--text);
                                                               margin-bottom:10px;
                                                           ">

                                                    <button type="submit"
                                                            class="trash-btn"
                                                            style="background:#b91c1c;color:#ffffff;">

                                                        <i class="bi bi-trash3-fill"></i>
                                                        Confirmer la suppression

                                                    </button>

                                                </form>

                                            </details>

                                        @endif


                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <div class="trash-pagination">
                {{ $ecoles->links('pagination::bootstrap-5') }}
            </div>

        @endif

    </div>

</div>

@endsection