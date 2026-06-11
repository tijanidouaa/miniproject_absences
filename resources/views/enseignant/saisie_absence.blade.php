@extends('layouts.app')
@section('title', 'Saisie des absences')
@section('content')

<div class="page-header mb-4">
    <div>
        <h4>📝 Saisie des absences</h4>
        <p style="color:#6b7a99">Sélectionnez la classe et marquez les absents</p>
    </div>
</div>

{{-- ÉTAPE 1 : Formulaire de sélection --}}
<div class="form-card mb-4">
    <h6 class="fw-bold mb-3" style="color:var(--navy)">📋 Étape 1 — Informations de la séance</h6>
    <form method="POST" action="{{ route('enseignant.saisie.etudiants') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Type de séance</label>
                <select name="type_seance" class="form-select" required>
                    <option value="">-- Choisir --</option>
                    <option value="Cours" {{ session('saisie_type_seance') == 'Cours' ? 'selected' : '' }}>Cours</option>
                    <option value="TD" {{ session('saisie_type_seance') == 'TD' ? 'selected' : '' }}>TD</option>
                    <option value="TP" {{ session('saisie_type_seance') == 'TP' ? 'selected' : '' }}>TP</option>
                    <option value="Visite" {{ session('saisie_type_seance') == 'Visite' ? 'selected' : '' }}>Visite</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Élément pédagogique</label>
                <select name="element_id" class="form-select" required>
                    <option value="">-- Choisir --</option>
                    @foreach($elements as $el)
                        <option value="{{ $el->id }}" {{ session('saisie_element_id') == $el->id ? 'selected' : '' }}>
                            {{ $el->titre }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Classe (Niveau)</label>
                <select name="niveau_id" class="form-select" required>
                    <option value="">-- Choisir --</option>
                    @foreach($niveaux as $niv)
                        <option value="{{ $niv->id }}">{{ $niv->libelle }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Date et heure</label>
                <input type="datetime-local" name="date_heure" class="form-control"
                       value="{{ session('saisie_date_heure', now()->format('Y-m-d\TH:i')) }}" required>
            </div>
        </div>
        <div class="mt-3">
            <button type="submit" class="btn-primary-app">
                🔍 Charger les étudiants
            </button>
        </div>
    </form>
</div>

{{-- ÉTAPE 2 : Liste des étudiants --}}
@isset($etudiants)
<div class="form-card">
    <h6 class="fw-bold mb-3" style="color:var(--navy)">
        👥 Étape 2 — Sélectionnez les absents ({{ count($etudiants) }} étudiants)
    </h6>

    @if($etudiants->isEmpty())
        <div class="alert alert-warning">Aucun étudiant trouvé pour cette classe.</div>
    @else
    <form method="POST" action="{{ route('enseignant.saisie.valider') }}">
        @csrf

        {{-- Boutons de sélection rapide --}}
        <div class="mb-3 d-flex gap-2">
            <button type="button" class="btn-sm-edit" onclick="selectAll()">✅ Tous absents</button>
            <button type="button" class="btn-sm-danger" onclick="deselectAll()">❌ Aucun</button>
        </div>

        <div class="row g-3 mb-4">
            @foreach($etudiants as $etudiant)
            <div class="col-6 col-md-3 col-lg-2">
                <label class="student-card-label" for="etudiant_{{ $etudiant->id }}">
                    <input type="checkbox" name="absents[]" value="{{ $etudiant->id }}"
                           id="etudiant_{{ $etudiant->id }}" class="etudiant-checkbox d-none">
                    <div class="student-card" id="card_{{ $etudiant->id }}"
                         onclick="toggleStudent({{ $etudiant->id }})">
                        @if($etudiant->photo)
                            <img src="{{ asset('storage/' . $etudiant->photo) }}"
                                 alt="{{ $etudiant->prenom_fr }}">
                        @else
                            <div style="width:64px;height:64px;border-radius:50%;background:var(--accent);
                                        color:white;display:flex;align-items:center;justify-content:center;
                                        font-weight:700;font-size:1.2rem;margin:0 auto 8px">
                                {{ strtoupper(substr($etudiant->prenom_fr,0,1)) }}{{ strtoupper(substr($etudiant->nom_fr,0,1)) }}
                            </div>
                        @endif
                        <div class="name">{{ $etudiant->prenom_fr }} {{ $etudiant->nom_fr }}</div>
                        <div class="absent-mark">❌ Absent</div>
                    </div>
                </label>
            </div>
            @endforeach
        </div>

        <div class="d-flex align-items-center gap-3">
            <button type="submit" class="btn-primary-app">
                ✅ Valider les absences
            </button>
            <span id="count-label" style="color:#6b7a99;font-size:.875rem">0 absent(s) sélectionné(s)</span>
        </div>
    </form>
    @endif
</div>

<style>
.student-card { cursor: pointer; transition: all .2s; }
.student-card.absent {
    border-color: #e94560;
    background: rgba(233,69,96,0.08);
}
.student-card.absent .absent-mark { display: block !important; }
</style>

<script>
function toggleStudent(id) {
    const card = document.getElementById('card_' + id);
    const checkbox = document.getElementById('etudiant_' + id);
    card.classList.toggle('absent');
    checkbox.checked = card.classList.contains('absent');
    updateCount();
}
function selectAll() {
    document.querySelectorAll('.etudiant-checkbox').forEach(cb => {
        cb.checked = true;
        document.getElementById('card_' + cb.value).classList.add('absent');
    });
    updateCount();
}
function deselectAll() {
    document.querySelectorAll('.etudiant-checkbox').forEach(cb => {
        cb.checked = false;
        document.getElementById('card_' + cb.value).classList.remove('absent');
    });
    updateCount();
}
function updateCount() {
    const count = document.querySelectorAll('.etudiant-checkbox:checked').length;
    document.getElementById('count-label').textContent = count + ' absent(s) sélectionné(s)';
}
</script>
@endisset

@endsection