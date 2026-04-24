<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ComplaintController extends Controller
{
    use AuthorizesRequests;

    /**
     * Liste toutes les plaintes (Triées par les plus récentes)
     */
    public function index()
    {
        $complaints = Complaint::latest()->get();
        return view('complaints.index', compact('complaints'));
    }

    /**
     * Afficher le formulaire de création " ""
     */
    public function create() 
    {
        return view('complaints.create');
    }

    /**
     * Enregistrer la plainte initiale
     */
    public function store(Request $request) 
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'required|string',
            'plaintiff_name' => 'required|string|max:255',
            'location'       => 'required|string|max:255',
            'incident_date'  => 'required|date',
            'priority'       => 'required|in:basse,normal,urgente',
            'folder_id'      => 'nullable|exists:folders,id'
        ]);

        Complaint::create($validated);

        return redirect()->route('complaints.index')->with('success', 'Votre plainte a été enregistrée avec succès !');
    }

    /**
     * Afficher les détails d'une plainte (Consultation)
     */
    public function show(Complaint $complaint)
    {
        $this->authorize('view', $complaint); 
        return view('complaints.show', compact('complaint'));
    }

    /**
     * Afficher le formulaire de modification (Agent/Commissaire)
     */
    public function edit(Complaint $complaint)
    {
        $this->authorize('update', $complaint); 
        return view('complaints.edit', compact('complaint'));
    }

    /**
     * Mettre à jour la plainte (Inclus le changement de statut pour le Commissaire)
     */
    public function update(Request $request, Complaint $complaint) 
    {
        $this->authorize('update', $complaint);

        $rules = [
            'title'       => 'required|max:255',
            'description' => 'required',
            'priority'    => 'required|in:basse,normal,urgente',
        ];

        // LOGIQUE COMMISSAIRE : Si l'utilisateur a le droit de changer le statut
        // On ajoute la règle de validation pour le statut
        if ($request->user()->can('changeStatus', $complaint)) {
            $rules['status'] = 'required|in:en_attente,en_cours,traitee,rejetee';
        }

        $validated = $request->validate($rules);
        $complaint->update($validated);

        return redirect()->route('complaints.index')->with('success', 'La plainte a été mise à jour avec succès.');
    }

    /**
     * Supprimer une plainte
     */
    public function destroy(Complaint $complaint)
    {
        // On vérifie si l'utilisateur (souvent le commissaire) est autorisé à supprimer
        $this->authorize('delete', $complaint);

        $complaint->delete();

        return redirect()->route('complaints.index')->with('success', 'La plainte a été supprimée définitivement.');
    }
}