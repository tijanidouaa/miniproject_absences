@extends('layouts.app')
@section('title', 'Espace Enseignant')
@section('content')

<div class="page-header mb-4">
    <div>
        <h4>👋 Bienvenue, {{ auth()->user()->nomComplet }}</h4>
        <p style="color:#6b7a99">Année académique 2025/2026</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card-stat text-center">
            <div class="stat-icon mx-auto mb-2" style="background:#dbeafe">📝</div>
            <div class="stat-val">{{ $total_absences ?? 0 }}</div>
            <div class="stat-lbl">Absences saisies</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-stat text-center">
            <div class="stat-icon mx-auto mb-2" style="background:#fef3c7">📬</div>
            <div class="stat-val">{{ $demandes_pending ?? 0 }}</div>
            <div class="stat-lbl">Demandes en attente</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-stat text-center">
            <div class="stat-icon mx-auto mb-2" style="background:#d1fae5">✅</div>
            <div class="stat-val">{{ $absences_annulees ?? 0 }}</div>
            <div class="stat-lbl">Absences annulées</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-stat text-center">
            <div class="stat-icon mx-auto mb-2" style="background:#ede9fe">👥</div>
            <div class="stat-val">{{ $total_etudiants ?? 0 }}</div>
            <div class="stat-lbl">Étudiants</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="table-card">
            <div class="table-card-header">
                <h2>⚡ Accès rapide</h2>
            </div>
            <div class="p-3 d-flex flex-column gap-2">
                <a href="{{ route('enseignant.saisie') }}" class="btn-primary-app w-100 justify-content-center">
                    📝 Saisir des absences
                </a>
                <a href="{{ route('enseignant.fiche') }}" class="btn-primary-app w-100 justify-content-center" style="background:#10b981">
                    🔍 Fiche étudiant
                </a>
                <a href="{{ route('enseignant.annulation') }}" class="btn-primary-app w-100 justify-content-center" style="background:#f59e0b">
                    ❌ Annuler une absence
                </a>
                <a href="{{ route('enseignant.demandes') }}" class="btn-primary-app w-100 justify-content-center" style="background:#8b5cf6">
                    📬 Demandes de permission
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="table-card">
            <div class="table-card-header">
                <h2>🕐 Dernières absences saisies</h2>
            </div>
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Étudiant</th>
                        <th>Élément</th>
                        <th>Date</th>
                        <th>État</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dernieres_absences ?? [] as $abs)
                    <tr>
                        <td>{{ $abs->etudiant->prenom_fr }} {{ $abs->etudiant->nom_fr }}</td>
                        <td>{{ $abs->element->titre ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($abs->date_heure)->format('d/m/Y H:i') }}</td>
                        <td>
                            @if($abs->etat === 'non_justifiee')
                                <span class="badge-inactive">Non justifiée</span>
                            @elseif($abs->etat === 'justifiee')
                                <span class="badge-active">Justifiée</span>
                            @else
                                <span class="badge-role" style="background:#f1f5f9;color:#64748b">Annulée</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center text-muted py-3">Aucune absence saisie</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection