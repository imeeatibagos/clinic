<?php


namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\HealthSurvey;
use App\Models\Patient;
use Illuminate\Http\Request;

class HealthSurveyController extends Controller
{
    // Get all health surveys for a specific patient
    public function index($pID)
    {
        $patient = Patient::find($pID);

        if (!$patient) {
            return response()->json(['message' => 'Patient not found'], 404);
        }

        $healthSurveys = $patient->healthSurveys;
        return response()->json($healthSurveys);
    }

    // Get a specific health survey
    public function show($pID, $hsID)
    {
        $healthSurvey = HealthSurvey::where('pID', $pID)->find($hsID);

        if (!$healthSurvey) {
            return response()->json(['message' => 'Health survey not found'], 404);
        }

        return response()->json($healthSurvey);
    }

    // Create a new health survey for a specific patient
    public function store(Request $request, $pID)
    {
        $patient = Patient::find($pID);

        if (!$patient) {
            return response()->json(['message' => 'Patient not found'], 404);
        }

        $request->validate([
            'systolic'  => 'required|integer|between:50,300',
            'diastolic' => 'required|integer|between:30,200',
            'WT' => 'required|numeric',
            'HT' => 'required|numeric',
            'BMI' => 'nullable|numeric',
            'WAIST' => 'nullable|numeric',
            'RR' => 'nullable|string',
            'TEMP' => 'nullable|numeric',
            'FBS' => 'nullable|numeric',
            'survey_date' => 'required|date',
        ]);

        $healthSurvey = $patient->healthSurveys()->create($request->all());

        return response()->json($healthSurvey, 201);
    }

    // Update a health survey
    public function update(Request $request, $pID, $hsID)
    {
        $healthSurvey = HealthSurvey::where('pID', $pID)->find($hsID);

        if (!$healthSurvey) {
            return response()->json(['message' => 'Health survey not found'], 404);
        }

        $request->validate([
            'BP' => 'sometimes|string',
            'WT' => 'sometimes|numeric',
            'HT' => 'sometimes|numeric',
            'BMI' => 'nullable|numeric',
            'WAIST' => 'nullable|numeric',
            'RR' => 'nullable|string',
            'TEMP' => 'nullable|numeric',
            'FBS' => 'nullable|numeric',
            'survey_date' => 'sometimes|date',
        ]);

        $healthSurvey->update($request->all());

        return response()->json($healthSurvey);
    }

    // Delete a health survey
    public function destroy($pID, $hsID)
    {
        $healthSurvey = HealthSurvey::where('pID', $pID)->find($hsID);

        if (!$healthSurvey) {
            return response()->json(['message' => 'Health survey not found'], 404);
        }

        $healthSurvey->delete();

        return response()->json(['message' => 'Health survey deleted successfully']);
    }
}