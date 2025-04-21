<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\SpouseController;
use App\Http\Controllers\PatientVaccineController;
use App\Http\Controllers\ImmunizationRecordController;
use App\Http\Controllers\PrenatalController;
use App\Http\Controllers\HealthSurveyController;
use App\Http\Controllers\PatientHistoryController;
use App\Http\Controllers\PregHistoryController;
//use App\Http\Controllers\BackupController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });


// Public routes
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/register', [AuthController::class, 'register']);

// Authenticated routes (all roles)
Route::middleware('auth:sanctum')->group(function () {
    // Common endpoints
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // User profile (accessible to all authenticated users)
    Route::get('/user', function (Request $request) {
        return response()->json([
            'user' => $request->user(),
            'role' => $request->user()->role // Include role in response
        ]);
    });

    // Nurse-only routes
    Route::middleware(['auth:sanctum', 'role:NURSE'])
     ->prefix('nurse')
     ->group(function () {
        Route::post('/register-bhw', [AuthController::class, 'registerBHW']);
        //Route::post('/backup/run', [BackupController::class, 'runBackup']);
        
        Route::controller(PatientController::class)->prefix('patients')->group(function () {
            Route::get('/', 'index');              // GET /api/patients
            Route::post('/', 'store');             // POST /api/patients
            Route::get('/count', 'getPatientCount'); // GET /api/patients/count
            Route::get('/search', 'search');       // GET /api/patients/search
            Route::get('/{pID}', 'show');          // GET /api/patients/1
            Route::put('/update/{pID}', 'update'); // PUT /api/patients/update/1
            Route::delete('/delete/{pID}', 'destroy'); // DELETE /api/patients/delete/1
            Route::get('/qrcode/{pID}', 'generateQRCode'); // GET /api/patients/qrcode/1
            Route::get('/scan/{pID}', 'verifyPatientAccess');
        });

        Route::prefix('patients/spouse')->group(function () {
            // Route::get('/', [SpouseController::class, 'index']);
            Route::post('/{pID}/store', [SpouseController::class, 'storeSpouse']);
            Route::get('{pID}', [SpouseController::class, 'getSpouse']);
            Route::put('{sID}', [SpouseController::class, 'updateSpouse']);
            Route::delete('{sID}', [SpouseController::class, 'deleteSpouse']);
        });

        Route::post('/patients/{pID}/vaccines', [PatientVaccineController::class, 'assignVaccine']);
        Route::get('/patients/{pID}/vaccines', [PatientVaccineController::class, 'getVaccines']);
        Route::get('/vaccines', [PatientVaccineController::class, 'getAllVaccines']);
        
        Route::prefix('immunization-records')->group(function () {
            Route::get('/', [ImmunizationRecordController::class, 'index']); // Get all records
            Route::get('/count', [ImmunizationRecordController::class, 'count']);
            Route::get('/{pID}', [ImmunizationRecordController::class, 'show']); // Get by patient ID
            Route::post('/store', [ImmunizationRecordController::class, 'store']); // Create
            Route::put('/{id}', [ImmunizationRecordController::class, 'update']); // Update
            Route::delete('/{id}', [ImmunizationRecordController::class, 'destroy']); // Delete
            //Route::get('/stats', [ImmunizationRecordController::class, 'stats']);
            Route::get('/latest/{pID}', [ImmunizationRecordController::class, 'getLatest']);
        });
        
         // Get all patient records
    Route::get('/patient-history', [PatientHistoryController::class, 'index']);

    // Get a single patient record by ID
    Route::get('/patient-history/{pID}', [PatientHistoryController::class, 'show']);

    // Create a new patient record
    Route::post('/patient-history', [PatientHistoryController::class, 'store'])->middleware('auth:sanctum');

    // Update a patient record
    Route::put('/patient-history/{pID}', [PatientHistoryController::class, 'update']);

    // Delete a patient record
    Route::delete('/patient-history/{id}', [PatientHistoryController::class, 'destroy']);


    Route::get('/patients/prenatal/all', [PrenatalController::class, 'getallPrenatal']); // Get all prenatal visits
    Route::get('/patients/prenatal/count', [PrenatalController::class, 'count']);
    Route::get('/patients/prenatal/view/{pID}', [PrenatalController::class, 'show']); // Get a specific prenatal visit
    Route::post('/patients/prenatal/add-record', [PrenatalController::class, 'store']); // Create a new prenatal visit
    Route::post('/patients/true/prenatal/add-record/{pID}', [PrenatalController::class, 'addRecordForPatient']);
    Route::put('/patients/prenatal/{pID}', [PrenatalController::class, 'update']); // changed to use pID
    Route::delete('/patients/prenatal/delete/{pID}', [PrenatalController::class, 'destroy']); // changed to use pID
    Route::get('/prenatal/latest/{pID}', [PrenatalController::class, 'getLatest']);
    Route::get('/prenatal/analysis/{pID}', [PrenatalController::class, 'getAnalysis']); // Get AI analysis for a prenatal visit

    Route::get('/patients/{pID}/health-surveys', [HealthSurveyController::class, 'index']); // Get all health surveys for a patient
    Route::get('/patients/{pID}/health-surveys/{hsID}', [HealthSurveyController::class, 'show']); // Get a specific health survey
    Route::post('/patients/{pID}/health-surveys', [HealthSurveyController::class, 'store']); // Create a new health survey
    Route::put('/patients/{pID}/health-surveys/{hsID}', [HealthSurveyController::class, 'update']); // Update a health survey
    Route::delete('/patients/{pID}/health-surveys/{hsID}', [HealthSurveyController::class, 'destroy']); // Delete a health survey

    Route::prefix('patients/pregnancy-history')->group(function () {
        Route::post('/add-record', [PregHistoryController::class, 'storePregHistory']);
        Route::get('/', [PregHistoryController::class, 'getPregHistory']);
        Route::get('/current', [PregHistoryController::class, 'getCurrentPregnancy']);
        Route::get('/{pID}', [PregHistoryController::class, 'getSinglePregHistory']);
        Route::put('/update/{pID}', [PregHistoryController::class, 'updatePregHistory']);
        Route::delete('/{pregID}', [PregHistoryController::class, 'deletePregHistory']);
    });

});

    // // BHW-only routes
    Route::middleware('role:BHW')->group(function () {
        // Add BHW-specific routes here
        Route::controller(PatientController::class)->prefix('patients')->group(function () {
            Route::get('/', 'index');              // GET /api/patients
            Route::post('/', 'store');             // POST /api/patients
            //Route::get('/count', 'getPatientCount'); // GET /api/patients/count
            Route::get('/search', 'search');       // GET /api/patients/search
            Route::get('/{pID}', 'show');          // GET /api/patients/1
            Route::put('/update/{pID}', 'update'); // PUT /api/patients/update/1
            //Route::delete('/delete/{pID}', 'destroy'); // DELETE /api/patients/delete/1
            Route::get('/qrcode/{pID}', 'generateQRCode'); // GET /api/patients/qrcode/1
            Route::get('/scan/{pID}', 'verifyPatientAccess');
        });

       

        Route::prefix('immunization-records')->group(function () {
            Route::get('/', [ImmunizationRecordController::class, 'index']); // Get all records
            Route::get('/count', [ImmunizationRecordController::class, 'count']);
            Route::get('/{pID}', [ImmunizationRecordController::class, 'show']); // Get by patient ID
            Route::get('/latest/{pID}', [ImmunizationRecordController::class, 'getLatest']);
            
        });

        Route::get('/patients/prenatal/all', [PrenatalController::class, 'getallPrenatal']); // Get all prenatal visits
        Route::get('/patients/prenatal/count', [PrenatalController::class, 'count']);
        Route::get('/patients/prenatal/view/{pID}', [PrenatalController::class, 'show']); // Get a specific prenatal visit
        Route::get('/prenatal/latest/{pID}', [PrenatalController::class, 'getLatest']);

        
        Route::get('/patients/{pID}/vaccines', [PatientVaccineController::class, 'getVaccines']);
        Route::get('/vaccines', [PatientVaccineController::class, 'getAllVaccines']);
        
        Route::prefix('patients/spouse')->group(function () {
            // Route::get('/', [SpouseController::class, 'index']);
            Route::post('/{pID}/store', [SpouseController::class, 'storeSpouse']);
            Route::get('{pID}', [SpouseController::class, 'getSpouse']);
            Route::put('{sID}', [SpouseController::class, 'updateSpouse']);
            Route::delete('{sID}', [SpouseController::class, 'deleteSpouse']);
        });

        Route::get('/patients/{pID}/health-surveys', [HealthSurveyController::class, 'index']); // Get all health surveys for a patient
        Route::get('/patients/{pID}/health-surveys/{hsID}', [HealthSurveyController::class, 'show']); // Get a specific health survey
        Route::post('/patients/{pID}/health-surveys', [HealthSurveyController::class, 'store']); // Create a new health survey
        Route::put('/patients/{pID}/health-surveys/{hsID}', [HealthSurveyController::class, 'update']); // Update a health survey
        Route::delete('/patients/{pID}/health-surveys/{hsID}', [HealthSurveyController::class, 'destroy']); // Delete a health survey
    
    });

        Route::get('/patient-history', [PatientHistoryController::class, 'index']);

        // Get a single patient record by ID
        Route::get('/patient-history/{pID}', [PatientHistoryController::class, 'show']);

        // Create a new patient record
        Route::post('/patient-history', [PatientHistoryController::class, 'store'])->middleware('auth:sanctum');

        // Update a patient record
        Route::put('/patient-history/{pID}', [PatientHistoryController::class, 'update']);

        // Delete a patient record
        Route::delete('/patient-history/{id}', [PatientHistoryController::class, 'destroy']);

        Route::prefix('patients/pregnancy-history')->group(function () {
            Route::post('/add-record', [PregHistoryController::class, 'storePregHistory']);
            Route::get('/', [PregHistoryController::class, 'getPregHistory']);
            Route::get('/current', [PregHistoryController::class, 'getCurrentPregnancy']);
            Route::get('/{pID}', [PregHistoryController::class, 'getSinglePregHistory']);
           
        });


   
});


    
  
Route::get('/list-models', function() {
    $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . env('OPENROUTER_API_KEY')
    ])->get('https://openrouter.ai/api/v1/models');
    
    return $response->json();
});