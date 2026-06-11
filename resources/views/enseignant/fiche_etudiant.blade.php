@extends('layouts.app')
@section('title', 'Fiche étudiant')
@section('content')

<div class="page-header mb-4">
    <div>
        <h4>🔍 Fiche étudiant</h4>
        <p style="color:#6b7a99">Recherchez un étudiant par identifiant Massar</p>
    </div>
</div>

{{-- Formulaire de recherche --}}
<div class="form-card mb-4">
    <form method="POST" action="{{ route('enseignant.fiche.chercher') }}">
        @csrf
        <div class="row g-3 align-items-end">
            <div class="col-md-6">
                <label class="form-label">Identifiant Massar</label>
                <input type="text" name="identifiant" class="form-control"
                       placeholder="ex: K138454336"
                       value="{{ old('identifiant') }}" required>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn-primary-app w-100 justify-content-center">
                    🔍 Rechercher
                </button>
            </div>
        </div>
        @error('erreur')
            <div class="alert alert-danger mt-3">⚠️ {{ $message }}</div>
        @enderror
    </form>
</div>

{{-- Résultat --}}
@isset($etudiant)
<div class="row g-3">
    {{-- Infos étudiant --}}
    <div class="col-md-4">
        <div class="form-card text-center">
            @if($etudiant->photo)
                <img src="{{ asset('storage/' . $etudiant->photo) }}"
                     style="width:100px;height:100px;border-radius:50%;object-fit:cover;margin-bottom:15px">
            @else
                <div style="width:100px;height:100px;border-radius:50%;background:var(--accent);
                            color:white;display:flex;align-items:center;justify-content:center;
                            font-size:2rem;font-weight:700;margin:0 auto 15px">
                    {{ strtoupper(substr($etudiant->prenom_fr,0,1)) }}{{ strtoupper(substr($etudiant->nom_fr,0,1)) }}
                </div>
            @endif
            <h5 class="fw-bold">{{ $etudiant->prenom_fr }} {{ $etudiant->nom_fr }}</h5>
            <p style="color:#6b7a99">{{ $etudiant->prenom_ar }} {{ $etudiant->nom_ar }}</p>
            <hr>
            <div class="text-start" style="font-size:.875rem">
                <p><strong>Massar :</strong> {{ $etudiant->massar }}</p>
                <p><strong>CIN :</strong> {{ $etudiant->cin ?? '-' }}</p>
                <p><strong>Email :</strong> {{ $etudiant->email ?? '-' }}</p>
                <p><strong>Téléphone :</strong> {{ $etudiant->telephone ?? '-' }}</p>
                <p><strong>Niveau :</strong> {{ $etudiant->niveau->libelle ?? '-' }}</p>
            </div>
        </div>
    </div>

    {{-- Fiche absences --}}
    <div class="col-md-8">
        <div class="table-card">
            <div class="table-card-header">
                <h2>📋 Absences 2025/2026 ({{ count($absences) }})</h2>
                <span class="{{ count($absences) >= 3 ? 'badge-inactive' : 'badge-active' }}">
                    {{ count($absences) >= 3 ? '⚠️ Seuil dépassé' : '✅ Normal' }}
                </span>
            </div>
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
                    @forelse($absences as $abs)
                    <tr>
                        <td>{{ $abs->element->titre ?? '-' }}</td>
                        <td><span class="badge-role badge-enseignant">{{ $abs->type_seance }}</span></td>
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
                    <tr><td colspan="4" class="text-center text-muted py-3">Aucune absence cette année</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endisset

@endsection