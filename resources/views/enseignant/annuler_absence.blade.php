@extends('layouts.app')
@section('title', 'Annuler une absence')
@section('content')

<div class="page-header mb-4">
    <div>
        <h4>❌ Annuler une absence</h4>
        <p style="color:#6b7a99">Vous pouvez annuler uniquement les absences récentes</p>
    </div>
</div>

<div class="table-card">
    <div class="table-card-header">
        <h2>📋 Absences saisies</h2>
    </div>
    <table class="table mb-0">
        <thead>
            <tr>
                <th>Étudiant</th>
                <th>Élément</th>
                <th>Type</th>
                <th>Date</th>
                <th>État</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($absences as $abs)
            <tr>
                <td>
                    <strong>{{ $abs->etudiant->prenom_fr }} {{ $abs->etudiant->nom_fr }}</strong>
                    <div style="font-size:.75rem;color:#6b7a99">{{ $abs->etudiant->massar }}</div>
                </td>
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
                <td>
                    @if($abs->etat !== 'annulee')
                    <form method="POST" action="{{ route('enseignant.annulation.annuler', $abs->id) }}"
                          onsubmit="return confirm('Confirmer l\'annulation de cette absence ?')">
                        @csrf
                        <button type="submit" class="btn-sm-danger">❌ Annuler</button>
                    </form>
                    @else
                        <span style="color:#94a3b8;font-size:.8rem">Déjà annulée</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Aucune absence saisie</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection