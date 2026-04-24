<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Http\Resources\ComplaintResource;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $complaints = Complaint::with('folder')->latest()->get();
        return ComplaintResource::collection($complaints);
    }

    /**
     * Store a newly created resource in storage.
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

        $complaint = Complaint::create($validated);

        return new ComplaintResource($complaint);
    }

    /**
     * Display the specified resource.
     */
    public function show(Complaint $complaint)
    {
        $complaint->load('folder');
        return new ComplaintResource($complaint);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Complaint $complaint)
    {
        $validated = $request->validate([
            'title'       => 'sometimes|required|max:255',
            'description' => 'sometimes|required',
            'priority'    => 'sometimes|required|in:basse,normal,urgente',
            'status'      => 'sometimes|required|in:en_attente,en_cours,traitee,rejetee',
            'folder_id'   => 'nullable|exists:folders,id'
        ]);

        $complaint->update($validated);

        return new ComplaintResource($complaint);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Complaint $complaint)
    {
        $complaint->delete();

        return response()->json(['message' => 'Plainte supprimée avec succès']);
    }
}
