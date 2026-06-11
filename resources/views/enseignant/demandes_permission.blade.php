@extends('layouts.app')
@section('title', 'Demandes de permission')
@section('content')

<div class="page-header mb-4">
    <div>
        <h4>📬 Demandes de permission</h4>
        <p style="color:#6b7a99">Consultez et traitez les demandes de vos étudiants</p>
    </div>
</div>

<div class="table-card">
    <div class="table-card-header">
        <h2>📋 Liste des demandes</h2>
        <span class="badge-role badge-admin">
            {{ $demandes->where('etat','en_attente')->count() }} en attente
        </span>
    </div>
    <table class="table mb-0">
        <thead>
            <tr>
                <th>Étudiant</th>
                <th>Message</th>
                <th>Date</th>
                <th>État</th>
                <th>Réponse</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($demandes as $demande)
            <tr>
                <td>
                    <strong>{{ $demande->etudiant->prenom_fr }} {{ $demande->etudiant->nom_fr }}</strong>
                    <div style="font-size:.75rem;color:#6b7a99">{{ $demande->etudiant->massar }}</div>
                </td>
                <td style="max-width:200px">
                    <span title="{{ $demande->message }}">
                        {{ Str::limit($demande->message, 60) }}
                    </span>
                </td>
                <td>{{ \Carbon\Carbon::parse($demande->created_at)->format('d/m/Y') }}</td>
                <td>
                    @if($demande->etat === 'en_attente')
                        <span class="badge-role badge-admin">⏳ En attente</span>
                    @else
                        <span class="badge-active">✅ Traitée</span>
                    @endif
                </td>
                <td>{{ $demande->reponse ?? '-' }}</td>
                <td>
                    @if($demande->etat === 'en_attente')
                    <form method="POST" action="{{ route('enseignant.demandes.repondre', $demande->id) }}"
                          class="d-flex gap-1">
                        @csrf
                        <button type="submit" name="reponse" value="OK" class="btn-sm-green">
                            ✅ OK
                        </button>
                        <button type="submit" name="reponse" value="Non" class="btn-sm-danger">
                            ❌ Non
                        </button>
                    </form>
                    @else
                        <span style="color:#94a3b8;font-size:.8rem">Traitée</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Aucune demande reçue</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection