<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Immunize;
use App\Models\PatientVaccine;

class PatientVaccineController extends Controller {
    
    // Get all available vaccines
    public function getAllVaccines() {
        $vaccines = Immunize::all(); // Assuming 'Immunize' is your vaccines table model

        if ($vaccines->isEmpty()) {
            return response()->json(['message' => 'No vaccines available'], 404);
        }

        return response()->json($vaccines);
    }


    // Assign a vaccine to a patient
    public function assignVaccine(Request $request, $pID) {
        $request->validate([
            'vacID' => 'required|exists:immunization,vacID',
            'dateGiven' => 'nullable|date',
            'given' => 'boolean'
        ]);

        $patient = Patient::findOrFail($pID);
        $patient->immunizations()->attach($request->vacID, [
            'dateGiven' => $request->dateGiven,
            'given' => $request->given ?? false
        ]);

        return response()->json(['message' => 'Vaccine assigned successfully']);
    }

    // Get patient's vaccines
    public function getVaccines($pID) {
        $patient = Patient::with('immunizations')->findOrFail($pID);
    
        if ($patient->  immunizations->isEmpty()) {
            return response()->json(['message' => 'No immunization records found'], 404);
        }
    
        $vaccines = $patient->immunizations->map(function ($pv) {
            return [
                'vacID' => $pv->vacID,
                'vacName' => $pv->vacName,
                'patientCategory' => $pv->patientCategory,
                'dateGiven' => $pv->pivot->dateGiven,
                'given' => $pv->pivot->given
            ];
        });
    
        return response()->json($vaccines);
    }
    
    
    
}
