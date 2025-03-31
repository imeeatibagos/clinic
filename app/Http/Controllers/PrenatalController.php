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
        try {
            $records = PrenatalRecord::with(['patient'])
                ->orderBy('visit_date', 'desc')
                ->get();
    
            return response()->json([
                'success' => true,
                'data' => $records, // Ensure this is an array
                'count' => $records->count(),
                'message' => 'Prenatal records retrieved successfully'
            ]);
    
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve prenatal records',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function count()
    {
        $count = PrenatalRecord::count();
        
        return response()->json([
            'success' => true,
            'total_prenatal_records' => $count,
            'message' => 'Total prenatal records retrieved successfully'
        ]);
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
    public function show($pID) {
        // Eager load relationships if needed
        $record = PrenatalRecord::with(['patient'])
                   ->where('pID', $pID)
                   ->first(); // Change to first() instead of get()
    
        if (!$record) {
            return response()->json(['message' => 'No prenatal record found'], 404);
        }
    
        
        return response()->json([
            'pID' => $record->pID,
            'visitDate' => $record->visit_date,
            'weight' => $record->weight,
            'height' => $record->height,
            'gestationAge' => $record->age_of_gestation,
            'bloodPressure' => $record->blood_pressure,
            'nutritionalStatus' => $record->nutritional_status,
            'birthPlan' => $record->birth_plan,
            'dentalExam' => $record->dental_examination,
            'labTestsDate' => $record->laboratory_tests_date,
            'hemoglobinCount' => $record->hemoglobin_count,
            'urinalysis' => $record->urinalysis,
            'cbc' => $record->complete_blood_count,
            'stiSyndromic' => $record->sti_syndromic_approach,
            'stoolExam' => $record->stool_examination,
            'aceticAcidWash' => $record->acetic_acid_wash,
            'tetanusVaccineDate' => $record->tetanus_vaccine_date,
            'treatments' => $record->treatments,
            'dateReturned' => $record->date_returned,
            'healthProvider' => $record->health_service_provider,
            'remarks' => $record->remarks,
        ]);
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