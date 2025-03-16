<?php

// app/Http/Controllers/PrenatalController.php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\PrenatalRecord;
use Illuminate\Http\Request;

class PrenatalController extends Controller
{
    // Display a list of all prenatal visits
    public function getallPrenatal()
    {
        $patients = Patient::with('prenatalVisits')->get();
        return response()->json($patients);
    }

   

    // Store a new prenatal visit
    public function store(Request $request)
    {
        // Validate the request
        $request->validate([
            'pID' => 'required|exists:patients,pID',
            'visit_date' => 'required|date',
            'weight' => 'required|numeric|min:0',
            'height' => 'required|numeric|min:0',
            'age_of_gestation' => 'required|integer|min:0',
            'blood_pressure' => 'required|string',
            'nutritional_status' => 'required|in:Normal,Underweight,Overweight',
            'birth_plan' => 'nullable|string',
            'dental_examination' => 'nullable|string',
            'laboratory_tests_date' => 'nullable|date',
            'hemoglobin_count' => 'nullable|numeric|min:0',
            'urinalysis' => 'nullable|string',
            'complete_blood_count' => 'nullable|string',
            'sti_syndromic_approach' => 'nullable|in:Syphilis,HIV,Hepatitis B',
            'stool_examination' => 'nullable|string',
            'acetic_acid_wash' => 'nullable|string',
            'tetanus_vaccine_date' => 'nullable|date',
            'treatments' => 'nullable|in:Syphilis,Antiretroviral,Bacteriuria,Anemia',
            'date_returned' => 'nullable|date',
            'health_service_provider' => 'nullable|string',
            'remarks' => 'nullable|string',
        ]);
    
        // Create the prenatal visit
        $prenatalVisit = PrenatalRecord::create($request->all());
    
        // Return a JSON response
        return response()->json([
            'message' => 'Prenatal visit created successfully',
            'record' => $prenatalVisit
        ], 201);
    }

    // Display the specified prenatal visit
    public function show($id)
    {
        $prenatalVisit = PrenatalRecord::with('patient')->find($id);

        if (!$prenatalVisit) {
            return response()->json(['message' => 'Prenatal visit not found'], 404);
        }

        return response()->json($prenatalVisit);
    }

   
    // Update the specified prenatal visit
    public function update(Request $request, $id)
    {
        // Find the prenatal visit
        $prenatalVisit = PrenatalRecord::find($id);

        if (!$prenatalVisit) {
            return response()->json(['message' => 'Prenatal visit not found'], 404);
        }

        // Validate the request
        $request->validate([
            'visit_date' => 'required|date',
            'weight' => 'required|numeric|min:0',
            'height' => 'required|numeric|min:0',
            'age_of_gestation' => 'required|integer|min:0',
            'blood_pressure' => 'required|string',
            'nutritional_status' => 'required|in:Normal,Underweight,Overweight',
            'birth_plan' => 'nullable|string',
            'dental_examination' => 'nullable|string',
            'laboratory_tests_date' => 'nullable|date',
            'hemoglobin_count' => 'nullable|numeric|min:0',
            'urinalysis' => 'nullable|string',
            'complete_blood_count' => 'nullable|string',
            'sti_syndromic_approach' => 'nullable|in:Syphilis,HIV,Hepatitis B',
            'stool_examination' => 'nullable|string',
            'acetic_acid_wash' => 'nullable|string',
            'tetanus_vaccine_date' => 'nullable|date',
            'treatments' => 'nullable|in:Syphilis,Antiretroviral,Bacteriuria,Anemia',
            'date_returned' => 'nullable|date',
            'health_service_provider' => 'nullable|string',
            'remarks' => 'nullable|string',
        ]);

        // Update the prenatal visit
        $prenatalVisit->update($request->all());

        // Return a JSON response
        return response()->json([
            'message' => 'Prenatal visit updated successfully',
            'record' => $prenatalVisit
        ]);
    }
    // Delete the specified prenatal visit
    public function destroy($id)
    {
        $prenatalVisit = PrenatalRecord::find($id);

        if (!$prenatalVisit) {
            return response()->json(['message' => 'Prenatal visit not found'], 404);
        }

        $prenatalVisit->delete();

        // Return a JSON response
        return response()->json([
            'message' => 'Prenatal visit deleted successfully'
        ]);
    }
}