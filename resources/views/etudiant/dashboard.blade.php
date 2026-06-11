@extends('layouts.app')
@section('title', 'Espace Étudiant')

@section('contenu')

{{-- Cartes stats --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card-stat">
            <div class="stat-icon" style="background:#e0f2fe">📋</div>
            <div class="stat-val">{{ $total }}</div>
            <div class="stat-lbl">Total absences</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card-stat">
            <div class="stat-icon" style="background:#fee2e2">❌</div>
            <div class="stat-val" style="color:#b91c1c">{{ $non_justifiees }}</div>
            <div class="stat-lbl">Non justifiées</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card-stat">
            <div class="stat-icon" style="background:#d1fae5">✅</div>
            <div class="stat-val" style="color:#065f46">{{ $justifiees }}</div>
            <div class="stat-lbl">Justifiées</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card-stat">
            <div class="stat-icon" style="background:#fef3c7">⏳</div>
            <div class="stat-val" style="color:#92400e">{{ $en_attente }}</div>
            <div class="stat-lbl">En attente</div>
        </div>
    </div>
</div>

{{-- Raccourcis --}}
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="table-card">
            <div class="table-card-header">
                <h2>⚡ Accès rapide</h2>
            </div>
            <div style="padding:18px;display:flex;flex-wrap:wrap;gap:12px">
                <a href="{{ route('etudiant.justification') }}" class="btn-primary-app">
                    📎 Envoyer une justification
                </a>
                <a href="{{ route('etudiant.reclamation') }}" class="btn-primary-app" style="background:#7c3aed">
                    📢 Faire une réclamation
                </a>
                <a href="{{ route('etudiant.demande') }}" class="btn-primary-app" style="background:#0891b2">
                    ✉️ Demande de permission
                </a>
                <a href="{{ route('etudiant.profil') }}" class="btn-primary-app" style="background:#059669">
                    👤 Mon profil
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Dernières absences --}}
<div class="table-card">
    <div class="table-card-header">
        <h2>📅 Dernières absences ({{ now()->format('Y') }}/{{ now()->addYear()->format('Y') }})</h2>
        <a href="{{ route('etudiant.fiche') }}" class="btn-primary-app" style="font-size:.78rem;padding:6px 14px">
            Voir tout →
        </a>
    </div>
    @if($dernieres_absences->isEmpty())
        <div style="padding:40px;text-align:center;color:#9aa4b8">
            <div style="font-size:40px;margin-bottom:10px">🎉</div>
            Aucune absence enregistrée cette année.
        </div>
    @else
    <table class="table mb-0">
        <thead>
            <tr>
                <th>Élément</th>
                <th>Type</th>
                <th>Date</th>
                <th>État</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dernieres_absences as $absence)
            <tr>
                <td><strong>{{ $absence->element->titre ?? '—' }}</strong></td>
                <td>{{ ucfirst($absence->type_seance) }}</td>
                <td>{{ \Carbon\Carbon::parse($absence->date_heure)->format('d/m/Y H:i') }}</td>
                <td>
                    @if($absence->etat === 'justifiee')
                        <span class="badge-active">Justifiée</span>
                    @elseif($absence->etat === 'annulee')
                        <span style="background:#e2e8f0;color:#475569;padding:3px 9px;border-radius:20px;font-size:.71rem;font-weight:700">Annulée</span>
                    @elseif($absence->etat === 'en_attente')
                        <span style="background:#fef3c7;color:#92400e;padding:3px 9px;border-radius:20px;font-size:.71rem;font-weight:700">En attente</span>
                    @else
                        <span class="badge-inactive">Non justifiée</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>

@endsection