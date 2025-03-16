<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ImmunizationRecord;
use App\Models\Patient;

class ImmunizationRecordController extends Controller {
    
    public function index() {
        $records = ImmunizationRecord::with(['patient', 'vaccines'])->get();

        return response()->json($records);
    }

    public function show($pID) {
        $record = ImmunizationRecord::with(['patient', 'vaccines'])->where('pID', $pID)->first();
        
        if (!$record) {
            return response()->json(['message' => 'Immunization record not found'], 404);
        }
    
        // ✅ Check if vaccines exist
        if ($record->vaccines->isEmpty()) {
            return response()->json(['message' => 'No vaccines assigned'], 404);
        }
    
        return response()->json([
            'pID' => $record->pID,
            'motherName' => $record->motherName,
            'fatherName' => $record->fatherName,
            'birthWeight' => $record->birthWeight,
            'birthHeight' => $record->birthHeight,
            'doses' => $record->doses,
            'remarks' => $record->remarks,
            'immunization' => $record->vaccines->map(function ($vaccine) {
                return [
                    'vacID' => $vaccine->vacID,
                    'vacName' => $vaccine->vacName,
                    'vacCategory' => $vaccine->vacCategory,
                    'dateGiven' => $vaccine->pivot->dateGiven,
                    'given' => $vaccine->pivot->given
                ];
            })
        ]);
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

        $request->validate([
            'motherName' => 'string',
            'fatherName' => 'string',
            'birthWeight' => 'numeric|min:0',
            'birthHeight' => 'numeric|min:0',
            'doses' => 'integer|min:0',
            'remarks' => 'nullable|string',
        ]);

        $record->update($request->all());

        return response()->json([
            'message' => 'Immunization record updated successfully',
            'record' => $record
        ]);
    }

    public function destroy($id) {
        $record = ImmunizationRecord::findOrFail($id);
        $record->delete();

        return response()->json(['message' => 'Immunization record deleted successfully']);
    }
}
