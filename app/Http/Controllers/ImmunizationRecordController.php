<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ImmunizationRecord;
use App\Models\Patient;

class ImmunizationRecordController extends Controller {
    

    // add duplication validation
    // add error validations and others security
    public function index() 
    {
        try {
            $records = ImmunizationRecord::with(['patient', 'vaccines'])->get();
            
            return response()->json([
                'success' => true,
                'data' => $records,
                'count' => $records->count(),
                'message' => 'Immunization records retrieved successfully'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve immunization records',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function show($pID) {
        $record = ImmunizationRecord::with(['patient', 'vaccines'])->where('pID', $pID)->first();
        
        if (!$record) {
            return response()->json(['message' => 'Immunization record not found'], 404);
        }
    
       
    
        return response()->json([
            'pID' => $record->pID,
            'motherName' => $record->motherName,
            'fatherName' => $record->fatherName,
            'birthWeight' => $record->birthWeight,
            'birthHeight' => $record->birthHeight,
            'doses' => $record->doses,
            'remarks' => $record->remarks,

        ]);
    }

    public function count()
    {
        try {
            $count = ImmunizationRecord::count();
            
            return response()->json([
                'success' => true,
                'count' => $count,
                'message' => 'Total immunization records count retrieved successfully'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get immunization records count',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function store(Request $request) {
        $request->validate([
            'pID' => 'required|exists:patients,pID',
            'motherName' => 'required|string',
            'fatherName' => 'required|string',
            'birthWeight' => 'required|numeric|min:0',
            'birthHeight' => 'required|numeric|min:0',
            'doses' => 'integer|min:0',
            'remarks' => 'nullable|string',
        ]);

        $record = ImmunizationRecord::create($request->all());

        return response()->json([
            'message' => 'Immunization record created successfully',
            'record' => $record
        ], 201);
    }

    public function update(Request $request, $id) {
        $record = ImmunizationRecord::findOrFail($id);

        $validated = $request->validate([
            'motherName' => 'string',
            'fatherName' => 'string',
            'birthWeight' => 'numeric|min:0',
            'birthHeight' => 'numeric|min:0',
            'doses' => 'integer|min:0',
            'remarks' => 'nullable|string',
        ]);

        $record->update($validated);

        return response()->json([
            'message' => 'Immunization record updated successfully',
            'record' => $record
        ]);
    }
    public function getLatest($pID)
{
    return ImmunizationRecord::where('pID', $pID)
        ->latest()
        ->first();
}

    public function destroy($id) {
        $record = ImmunizationRecord::findOrFail($id);
        $record->delete();

        return response()->json(['message' => 'Immunization record deleted successfully']);
    }
}
