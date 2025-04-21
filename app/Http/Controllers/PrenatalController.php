<?php

// app/Http/Controllers/PrenatalController.php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\PrenatalRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\DeepseekAnalysisService;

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

    
    public function getAnalysis($pID)
    {
        $record = PrenatalRecord::where('pID', $pID)
        ->orderBy('visit_date', 'desc')
        ->firstOrFail();
        
        return response()->json([
            'success' => true,
            'analysis' => [
                'risk_assessment' => $record->risk_assessment 
                    ? json_decode($record->risk_assessment, true) 
                    : null,
                'recommendations' => $record->ai_recommendations 
                    ? json_decode($record->ai_recommendations, true) 
                    : null,
                'urgency_level' => $record->urgency_level,
                'blood_pressure' => $record->blood_pressure,
                'hemoglobin_count' => $record->hemoglobin_count,
                'clinical_insights' => $record->clinical_insights,  
                'key_findings' => $record->key_findings
            ]
        ]);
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


public function store(Request $request, DeepseekAnalysisService $aiService)
{
    // Validate request
    $validated = $request->validate([
        'pID' => 'required|exists:patients,pID',
        'visit_date' => 'required|date',
        'weight' => 'required|numeric|min:0',
        'height' => 'required|numeric|min:0',
        'age_of_gestation' => 'required|integer|min:1',
        'systolic' => 'required|integer|between:50,300',
        'diastolic' => 'required|integer|between:30,200',
        'nutritional_status' => 'required|in:Normal,Underweight,Overweight',
        'birth_plan' => 'nullable|string|max:255',
        'dental_examination' => 'nullable|string|max:255',
        'laboratory_tests_date' => 'nullable|date',
        'hemoglobin_count' => 'nullable|numeric|min:0|max:20',
        'urinalysis' => 'nullable|string|max:255',
        'complete_blood_count' => 'nullable|string|max:255',
        'sti_syndromic_approach' => 'nullable|in:Syphilis,HIV,Hepatitis B',
        'stool_examination' => 'nullable|string|max:255',
        'acetic_acid_wash' => 'nullable|string|max:255',
        'tetanus_vaccine_date' => 'nullable|date',
        'treatments' => 'nullable|in:Syphilis,Antiretroviral,Bacteriuria,Anemia',
        'date_returned' => 'nullable|date',
        'health_service_provider' => 'nullable|string|max:255',
        'remarks' => 'nullable|string|max:500',
    ]);

    try {
        DB::beginTransaction();

        // Create record
        $record = PrenatalRecord::create($validated);

        // Get patient age
        $patientAge = Patient::findOrFail($validated['pID'])->age;

        // Generate AI analysis
        $analysis = $aiService->analyzePrenatalVisit([
            'age' => $patientAge,
            'gestation_weeks' => $validated['age_of_gestation'],
            'systolic' => $validated['systolic'],
            'diastolic' => $validated['diastolic'],
            'weight' => $validated['weight'],
            'hemoglobin_count' => $validated['hemoglobin_count'] ?? null,
            'urinalysis' => $validated['urinalysis'] ?? null
        ]);

        // Update with AI results
     
        $record->update([
            'risk_assessment' => json_encode($analysis['risk_assessment']), // Save as JSON
            'ai_recommendations' => json_encode($analysis['ai_recommendations']),
            'urgency_level' => $analysis['urgency_level'],
            'blood_pressure' => "{$validated['systolic']}/{$validated['diastolic']}",
            'key_findings' => json_encode($analysis['key_findings']), // Encode once
            'clinical_insights' => $analysis['clinical_insights']
        ]);

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Prenatal record created with AI analysis',
            'data' => [
                'record' => $record,
                'analysis' => $analysis,
                'key_findings' => json_decode($record->key_findings, true) ?: [], // Decode properly
                'clinical_insights' => $record->clinical_insights
            ]
        ], 201);

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        DB::rollBack();
        Log::error("Patient not found: " . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Patient not found',
            'error' => $e->getMessage()
        ], 404);

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error("Prenatal record creation failed: " . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to create prenatal record',
            'error' => $e->getMessage()
        ], 500);
    }
}

    // Add this method to your PrenatalController

    public function addRecordForPatient(Request $request, DeepseekAnalysisService $aiService, $pID)
    {
        // Validate the patient exists
        $patient = Patient::where('pID', $pID)->first();
        
        if (!$patient) {
            return response()->json([
                'success' => false,
                'message' => 'Patient not found'
            ], 404);
        }
    
        // Validate the request data
        $validatedData = $request->validate([
                'visit_date' => 'required|date',
                'weight' => 'required|numeric|min:0',
                'height' => 'required|numeric|min:0',
                'age_of_gestation' => 'required|integer|min:0',
                'systolic' => 'required|integer|between:50,300',
                'diastolic' => 'required|integer|between:30,200',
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
    
        // Add the patient ID to the data
        $validatedData['pID'] = $pID;
    
        // Create the record
        try {
            DB::beginTransaction();
            $record = PrenatalRecord::create($validatedData);
            
            $patientAge = Patient::findOrFail($validatedData['pID'])->age;

              // Generate AI analysis
              $analysis = $aiService->analyzePrenatalVisit([
                'age' => $patientAge,
                'gestation_weeks' => $validatedData['age_of_gestation'],
                'systolic' => $validatedData['systolic'],
                'diastolic' => $validatedData['diastolic'],
                'weight' => $validatedData['weight'],
                'hemoglobin_count' => $validatedData['hemoglobin_count'] ?? null,
                'urinalysis' => $validatedData['urinalysis'] ?? null
            ]);
    

            $record->update([
                'risk_assessment' => json_encode($analysis['risk_assessment']), // Save as JSON
                'ai_recommendations' => json_encode($analysis['ai_recommendations']),
                'urgency_level' => $analysis['urgency_level'],
                'blood_pressure' => "{$validatedData['systolic']}/{$validatedData['diastolic']}",
                'key_findings' => json_encode($analysis['key_findings']), // Encode once
                'clinical_insights' => $analysis['clinical_insights']
            ]);

            DB::commit();
    
            return response()->json([
                'success' => true,
                'message' => 'Prenatal record created with AI analysis',
                'data' => [
                    'record' => $record,
                    'analysis' => $analysis,
                    'key_findings' => json_decode($record->key_findings, true) ?: [], // Decode properly
                    'clinical_insights' => $record->clinical_insights
                ]
            ], 201);
    
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            DB::rollBack();
            Log::error("Patient not found: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Patient not found',
                'error' => $e->getMessage()
            ], 404);
    
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Prenatal record creation failed: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to create prenatal record',
                'error' => $e->getMessage()
            ], 500);
        }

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
            'visit_date' => $record->visit_date,
            'weight' => $record->weight,
            'height' => $record->height,
            'age_of_gestation' => $record->age_of_gestation,
            'systolic' => $record->systolic,
            'diastolic' => $record->diastolic,
            'nutritional_status' => $record->nutritional_status,
            'birth_plan' => $record->birth_plan, 
            'dental_examination' => $record->dental_examination,
            'laboratory_tests_date' => $record->laboratory_tests_date, 
            'hemoglobin_count' => $record->hemoglobin_count,
            'urinalysis' => $record->urinalysis,
            'complete_blood_count' => $record->complete_blood_count, 
            'sti_syndromic_approach' => $record->sti_syndromic_approach, //
            'stool_examination' => $record->stool_examination, //
            'acetic_acid_wash' => $record->acetic_acid_wash, //
            'tetanus_vaccine_date' => $record->tetanus_vaccine_date,
            'treatments' => $record->treatments,
            'date_returned' => $record->date_returned,
            'health_service_provider' => $record->health_service_provider,
            'remarks' => $record->remarks,
        ]);
    }
   
    // utrohon pa ni
    public function update(Request $request, $pID)
    {
        // Find the prenatal visit
        $prenatalVisit = PrenatalRecord::find($pID);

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

    public function getLatest($pID)
    {
        return PrenatalRecord::where('pID', $pID)
            ->latest()
            ->first();
    }
    

    // Delete the specified prenatal visit
    public function destroy($pID)
    {
        $prenatalVisit = PrenatalRecord::find($pID);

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