<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\PregHistory;

class PregHistoryController extends Controller
{
    /**
     * Store a new pregnancy history record
     */
    public function storePregHistory(Request $request)
{
    // Validate incoming data including pID
    $validatedData = $request->validate([
        'pID' => 'required|exists:patients,pID', 
        'G' => 'required|integer|min:0',
        'P' => 'required|integer|min:0',
        'Term' => 'nullable|integer|min:0',
        'Preterm' => 'boolean',
        'Abortion' => 'boolean',
        'Living' => 'boolean',
        'dateof_abortion' => 'nullable|date|required_if:Abortion,true',
        'dateof_last_delivery' => 'nullable|date',
        'LMP' => 'required|date',
        'EDC' => 'required|date|after:LMP',
        'familyplanningmethod' => 'nullable|string|max:255',
        'remarks' => 'nullable|string'
    ], [
        'EDC.after' => 'Estimated delivery date must be after last menstrual period',
        'dateof_abortion.required_if' => 'Date of abortion is required when abortion is true',
        'pID.exists' => 'Patient not found'
    ]);

    // Create new pregnancy history record
    $pregHistory = PregHistory::create($validatedData);

    return response()->json([
        'message' => 'Pregnancy history added successfully',
        'data' => $pregHistory
    ], 201);
}

    /**
     * Get pregnancy history records for a patient
     */
    public function getPregHistory($pID)
    {
        // Find the patient
        $patient = Patient::find($pID);
        if (!$patient) {
            return response()->json(['message' => 'Patient not found'], 404);
        }

        // Get all pregnancy history records for the patient
        $pregHistories = $patient->pregnancyHistories()->orderBy('created_at', 'desc')->get();

        if ($pregHistories->isEmpty()) {
            return response()->json(['message' => 'No pregnancy history records found'], 404);
        }

        return response()->json($pregHistories);
    }

    /**
     * Get a specific pregnancy history record
     */
    public function getSinglePregHistory($pID)
    {
        // Find the patient
        $patient = Patient::find($pID);
        if (!$patient) {
            return response()->json(['message' => 'Patient not found'], 404);
        }

        // Find the specific pregnancy history record
        $pregHistory = PregHistory::where('pID', $pID)
                        ->first();

        if (!$pregHistory) {
            return response()->json(['message' => 'Pregnancy history record not found'], 404);
        }

        return response()->json($pregHistory);
    }

    /**
     * Update a pregnancy history record
     */
    public function updatePregHistory(Request $request, $pID)
    {
        // Find the patient
        $patient = Patient::find($pID);
        if (!$patient) {
            return response()->json(['message' => 'Patient not found'], 404);
        }

        // Find the specific pregnancy history record
        $pregHistory = PregHistory::where('pID', $pID)
                        ->first();

        if (!$pregHistory) {
            return response()->json(['message' => 'Pregnancy history record not found'], 404);
        }

        // Validate the incoming pregnancy history data
        $validatedData = $request->validate([
            'G' => 'sometimes|integer|min:0',
            'P' => 'sometimes|integer|min:0',
            'Term' => 'nullable|integer|min:0',
            'Preterm' => 'sometimes|boolean',
            'Abortion' => 'sometimes|boolean',
            'Living' => 'sometimes|boolean',
            'dateof_abortion' => 'nullable|date|required_if:Abortion,true',
            'dateof_last_delivery' => 'nullable|date',
            'LMP' => 'sometimes|date',
            'EDC' => 'sometimes|date|after:LMP',
            'familyplanningmethod' => 'nullable|string|max:255',
            'remarks' => 'nullable|string'
        ]);

        // Update the pregnancy history record
        $pregHistory->update($validatedData);

        return response()->json([
            'message' => 'Pregnancy history updated successfully', 
            'pregHistory' => $pregHistory
        ]);
    }

    /**
     * Delete a pregnancy history record
     */
    public function deletePregHistory($pID, $pregID)
    {
        // Find the patient
        $patient = Patient::find($pID);
        if (!$patient) {
            return response()->json(['message' => 'Patient not found'], 404);
        }

        // Find the specific pregnancy history record
        $pregHistory = PregHistory::where('pID', $pID)
                        ->where('pregID', $pregID)
                        ->first();

        if (!$pregHistory) {
            return response()->json(['message' => 'Pregnancy history record not found'], 404);
        }

        // Check if this history is linked to any prenatal records
        if ($pregHistory->prenatalRecords()->exists()) {
            return response()->json([
                'message' => 'Cannot delete pregnancy history with associated prenatal records'
            ], 422);
        }

        // Delete the pregnancy history record
        $pregHistory->delete();

        return response()->json(['message' => 'Pregnancy history deleted successfully']);
    }

    /**
     * Get current pregnancy (where EDC is in the future)
     */
    public function getCurrentPregnancy($pID)
    {
        // Find the patient
        $patient = Patient::find($pID);
        if (!$patient) {
            return response()->json(['message' => 'Patient not found'], 404);
        }

        // Get current pregnancy (EDC in future)
        $currentPregnancy = $patient->pregnancyHistories()
                            ->where('EDC', '>=', now())
                            ->orderBy('EDC', 'asc')
                            ->first();

        if (!$currentPregnancy) {
            return response()->json(['message' => 'No current pregnancy found'], 404);
        }

        return response()->json($currentPregnancy);
    }
}