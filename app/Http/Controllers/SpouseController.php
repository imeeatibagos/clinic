<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Spouse;

class SpouseController extends Controller
{
    public function storeSpouse(Request $request, $pID)
{
    // Validate incoming spouse data
    $validatedData = $request->validate([
        'firstname' => 'required|string|max:50',
        'middlename' => 'nullable|string|max:50',
        'lastname' => 'required|string|max:50',
        'suffix' => 'nullable|string|max:10',
        'age' => 'required|integer|min:18',
        'birthdate' => 'required|date',
        'occupation' => 'nullable|string|max:100',
    ]);

    // Find the patient
    $patient = Patient::find($pID);
    if (!$patient) {
        return response()->json(['message' => 'Patient not found'], 404);
    }

    // Create a new spouse for the patient
    $spouse = new Spouse($validatedData);
    $spouse->pID = $pID; // Associate the spouse with the patient
    $spouse->save();

    return response()->json(['message' => 'Spouse added successfully', 'spouse' => $spouse], 201);
}

public function getSpouse($pID)
{
    // Find the patient
    $patient = Patient::find($pID);
    if (!$patient) {
        return response()->json(['message' => 'Patient not found'], 404);
    }

    // Get the spouse of the patient
    $spouse = $patient->spouse;
    if (!$spouse) {
        return response()->json(['message' => 'Spouse not found'], 404);
    }

    return response()->json($spouse);
}

public function updateSpouse(Request $request, $pID)
{
    // Find the patient and spouse
    $patient = Patient::find($pID);
    if (!$patient) {
        return response()->json(['message' => 'Patient not found'], 404);
    }

    $spouse = $patient->spouse;
    if (!$spouse) {
        return response()->json(['message' => 'Spouse not found'], 404);
    }

    // Validate the incoming spouse data
    $validatedData = $request->validate([
        'firstname' => 'required|string|max:50',
        'middlename' => 'nullable|string|max:50',
        'lastname' => 'required|string|max:50',
        'suffix' => 'nullable|string|max:10',
        'age' => 'required|integer|min:18',
        'birthdate' => 'required|date',
        'occupation' => 'nullable|string|max:100',
    ]);

    // Update the spouse details
    $spouse->update($validatedData);

    return response()->json(['message' => 'Spouse updated successfully', 'spouse' => $spouse]);
}

public function deleteSpouse($pID)
{
    // Find the patient and spouse
    $patient = Patient::find($pID);
    if (!$patient) {
        return response()->json(['message' => 'Patient not found'], 404);
    }

    $spouse = $patient->spouse;
    if (!$spouse) {
        return response()->json(['message' => 'Spouse not found'], 404);
    }

    // Delete the spouse
    $spouse->delete();

    return response()->json(['message' => 'Spouse deleted successfully']);
}

}
