<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Models\Absence;

class DashboardController extends Controller
{
    public function index()
    {
        $etudiant_id      = auth()->user()->personne_id;
        $annee            = '2025/2026';

        $absences_annee = Absence::where('etudiant_id', $etudiant_id)
                                 ->where('annee_academique', $annee)
                                 ->get();

        $total          = $absences_annee->count();
        $justifiees     = $absences_annee->where('etat', 'justifiee')->count();
        $non_justifiees = $absences_annee->where('etat', 'non_justifiee')->count();
        $en_attente     = $absences_annee->where('etat', 'en_attente')->count();

        $dernieres_absences = Absence::where('etudiant_id', $etudiant_id)
                                     ->where('annee_academique', $annee)
                                     ->with('element')
                                     ->latest('date_heure')
                                     ->take(5)
                                     ->get();

        return view('etudiant.dashboard', compact(
            'total', 'justifiees', 'non_justifiees', 'en_attente', 'dernieres_absences'
        ));
    }
}