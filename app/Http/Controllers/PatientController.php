<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Validator;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\PrenatalRecord;
use App\Models\Immunize;
use App\Models\ImmunizationRecord;
use App\Models\Spouse;
use App\Models\HealthSurvey;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;




class PatientController extends Controller
{

    public function index()
    {
        // Fetch all patients from the database
        $patients = Patient::all();

        // Return the patients as a JSON response
        return response()->json($patients);
    }



    // add og validation for duplicate patient
    

    
    public function store(Request $request)
    {
        // Validate the request
        $validatedData = $request->validate([
            'firstname' => 'required|string|max:50',
            'middlename' => 'nullable|string|max:50',
            'lastname' => 'required|string|max:50',
            'suffix' => 'nullable|string|max:10',
            'sex' => 'required|in:male,female',
            'birthdate' => 'required|date',
            'age' => 'nullable|integer',
            'placeofbirth' => 'required|string|max:100',
            'civilstatus' => 'required|in:Single,Married,Divorced,Live-in', //add Live-in
            'contactNumber' => 'nullable|string|max:20',
            'address' => 'required|string|max:255',
            'educational_attainment' => 'nullable|string|max:100',
            'employment_status' => 'nullable|string|max:50',
            'occupation' => 'nullable|string|max:50',
            'PHIC_membership' => 'nullable|in:NHTS,LGU,4Ps',
            'Family_Position' => 'nullable|in:Father,Mother,Son,Daughter,Others',
        ]);
    
        // Convert birthdate to standard format
        $birthdate = Carbon::parse($validatedData['birthdate'])->format('Y-m-d');
    
        // Check for duplicate patient (firstname + middlename + lastname + birthdate)
        $existingPatient = Patient::whereRaw('LOWER(firstname) = ?', [strtolower($validatedData['firstname'])])
            ->whereRaw('LOWER(middlename) = ?', [strtolower($validatedData['middlename'] ?? '')])
            ->whereRaw('LOWER(lastname) = ?', [strtolower($validatedData['lastname'])])
            ->whereDate('birthdate', $birthdate)
            ->first();
    
        if ($existingPatient) {
            return response()->json([
                'message' => 'Patient already exists in the system',
                'existing_patient' => $existingPatient
            ], 409);
        }
    
        // Calculate age if not provided
        if (empty($validatedData['age'])) {
            $validatedData['age'] = Carbon::parse($validatedData['birthdate'])->age;
        }
    
        // Add creator information
        $validatedData['added_by_id'] = auth()->id();
        $validatedData['added_by_role'] = auth()->user()->role;
    
        // Start database transaction
        DB::beginTransaction();
    
        try {
            // Create the patient
            $patient = Patient::create($validatedData);
    
            // Commit transaction
            DB::commit();
    
            // Return success response
            return response()->json([
                'message' => 'Patient added successfully!',
                'pID' => $patient->pID,
                'patient' => $patient
            ], 201);
    
        } catch (\Exception $e) {
            // Rollback transaction on error
            DB::rollBack();
    
            return response()->json([
                'message' => 'Error creating patient',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show($pID)
    {
        // Retrieve the patient with the provided ID and eager load the spouse relationship
        $patient = Patient::with('spouse')->find($pID);
    
        // Check if the patient exists
        if (!$patient) {
            return response()->json(['message' => 'Patient not found in the database'], 404);
        }
    
        // Return the patient details along with spouse details
        return response()->json($patient);
    }
    
    public function generateQRCode($pID)
    {
        $patient = Patient::where('pID', $pID)->first();
        if (!$patient) {
            return response()->json(['message' => 'Patient not found'], 404);
        }
    
        // Get all services the patient has
        $hasPrenatal = PrenatalRecord::where('pID', $pID)->exists();
        $hasImmunization = ImmunizationRecord::where('pID', $pID)->exists();
    
        $qrData = [
            'patient_id' => $patient->pID,
            'name' => "{$patient->firstname} {$patient->lastname}",
            'services' => [
                'prenatal' => $hasPrenatal,
                'immunization' => $hasImmunization
                
            ],
            'last_updated' => now()->toDateTimeString()
        ];
    
        $qrCode = QrCode::format('png')
            ->size(450)
            ->generate(json_encode($qrData));
    
        return response($qrCode)->header('Content-Type', 'image/png');
    }

    // for dashboard patient count
    public function getPatientCount()
    {
        $count = Patient::count();
        return response()->json(['count' => $count]);
    }

    //add og validation for duplicated update patient
    public function update(Request $request, $pID)
    {
        // Validate the incoming data
        $validator = Validator::make($request->all(), [
            'firstname' => 'required|string|max:255',
            'middlename' => 'nullable|string|max:255',
            'lastname' => 'required|string|max:255',
            'suffix' => 'nullable|string|max:10',
            'sex' => 'required|in:male,female',
            'birthdate' => 'required|date',
            'age' => 'nullable|integer',
            'placeofbirth' => 'required|string|max:255',
            'civilstatus' => 'required|string|max:50',
            'contactNumber' => 'required|string|max:15',
            'address' => 'required|string|max:255',
            'educational_attainment' => 'nullable|string|max:255',
            'employment_status' => 'nullable|string|max:50',
            'occupation' => 'nullable|string|max:100',
            'PHIC_membership' => 'nullable|string|max:100',
            'Family_Position' => 'nullable|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 400);
        }

        // Find the patient by ID
        $patient = Patient::find($pID);
        if (!$patient) {
            return response()->json(['message' => 'Patient not found'], 404);
        }

        // Update the patient
        $patient->update($request->all());

        // Return the updated patient data
        return response()->json(['message' => 'Patient updated successfully', 'data' => $patient], 200);
    }

    // Delete patient
    public function destroy($pID)
    {
        // Find the patient by ID
        $patient = Patient::find($pID);
        if (!$patient) {
            return response()->json(['message' => 'Patient not found'], 404);
        }

        // Delete the patient
        $patient->delete();

        return response()->json(['message' => 'Patient deleted successfully'], 200);
    }


    public function search(Request $request)
    {
        // Get the search query from the request
        $query = $request->input('query');

        // Validate that the query is not empty
        if (!$query) {
            return response()->json(['message' => 'Query is required'], 400);
        }

        // Search for patients by name or ID
        $patients = Patient::where('pID', 'LIKE', "%{$query}%")
            ->orWhere('firstname', 'LIKE', "%{$query}%")
            ->orWhere('lastname', 'LIKE', "%{$query}%")
            ->get();

        // Return the results
        return response()->json($patients);
    }

    public function verifyPatientAccess($pID)
{
    $user = Auth::user();
    $patient = Patient::findOrFail($pID);

    // Default permissions
    $canAccess = false;
    $canEdit = false;

    // Rule 1: Creator always has full access
    if ($user->id === $patient->added_by_id) {
        $canAccess = true;
        $canEdit = true;
    }
    // Rule 2: Nurse scanning BHW-added patient
    elseif ($user->role === 'NURSE' && $patient->added_by_role === 'BHW') {
        $canAccess = true;
        $canEdit = true;
    }
    // Rule 3: BHW scanning Nurse-added patient
    elseif ($user->role === 'BHW' && $patient->added_by_role === 'NURSE') {
        $canAccess = true;
        $canEdit = false; // BHWs get view-only for nurse-added patients
    }
    // Rule 4: Same-role access (view only)
    elseif ($user->role === $patient->added_by_role) {
        $canAccess = true;
        $canEdit = true; // Change to false if same-role should be view-only
    }

    if (!$canAccess) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized access to this patient record',
            'debug_info' => [
                'your_role' => $user->role,
                'patient_creator_role' => $patient->added_by_role,
                'expected_access' => 'You can only scan patients you created or those created by '. 
                    ($user->role === 'NURSE' ? 'BHWs' : 'Nurses')
            ]
        ], 403);
    }

    return response()->json([
        'success' => true,
        'patient' => $patient->makeHidden(['sensitive_fields']),
        'permissions' => [
            'view' => true,
            'edit' => $canEdit,
            'delete' => false
        ],
        'access_info' => [
            'created_by' => $patient->added_by_role,
            'scanned_by' => $user->role,
            'is_owner' => $user->id === $patient->added_by_id
        ]
    ]);
}
}
