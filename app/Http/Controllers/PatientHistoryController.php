<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\PatientHistory;



// add error validations and others security


class PatientHistoryController extends Controller
{
    // Get all patient records
    public function index()
    {
        $records = PatientHistory::all();
        return response()->json($records);
    }

    // Get a single patient record by ID
    public function show($id)
    {
        $record = PatientHistory::find($id);
        if (!$record) {
            return response()->json(['message' => 'Record not found'], 404);
        }
        return response()->json($record);
    }

    // Create a new patient record
    public function store(Request $request)
    {
        $request->validate([
            'pID' => 'required|exists:patients,pID',
            'HPN' => 'boolean',
            'DM' => 'boolean',
            'pastIllnesses' => 'nullable|in:Thyroid,Cardiac,TB,Asthma',
            'previous_hospitalization' => 'boolean',
            'previous_surgeries' => 'boolean',
            'known_allergies' => 'nullable|string',
            'pesonal_smoking' => 'nullable|boolean',
            'pesonal_stickperday' => 'nullable|integer',
            'pesonal_drinking' => 'nullable|boolean',
            'pesonal_bottleperday' => 'nullable|integer',
            'pesonal_substanceAbuse' => 'nullable|boolean',
            'fam_HPN' => 'boolean',
            'fam_DM' => 'boolean',
            'fam_Cardiac_Dse' => 'boolean',
            'fam_Others' => 'nullable|string',
        ]);

        $record = PatientHistory::create($request->all());
        return response()->json($record, 201);
    }

    // Update a patient record
    public function update(Request $request, $id)
    {
        $record = PatientHistory::find($id);
        if (!$record) {
            return response()->json(['message' => 'Record not found'], 404);
        }

        $request->validate([
            'HPN' => 'boolean',
            'DM' => 'boolean',
            'pastIllnesses' => 'nullable|in:Thyroid,Cardiac,TB,Asthma',
            'previous_hospitalization' => 'boolean',
            'previous_surgeries' => 'boolean',
            'known_allergies' => 'nullable|string',
            'smoking' => 'nullable|boolean',
            'stickperday' => 'nullable|integer',
            'drinking' => 'nullable|boolean',
            'bottleperday' => 'nullable|integer',
            'substanceAbuse' => 'nullable|boolean',
            'fam_HPN' => 'boolean',
            'fam_DM' => 'boolean',
            'fam_Cardiac_Dse' => 'boolean',
            'fam_Others' => 'nullable|string',
        ]);

        $record->update($request->all());
        return response()->json($record);
    }

    // Delete a patient record
    public function destroy($id)
    {
        $record = PatientHistory::find($id);
        if (!$record) {
            return response()->json(['message' => 'Record not found'], 404);
        }

        $record->delete();
        return response()->json(['message' => 'Record deleted']);
    }
}