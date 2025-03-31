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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/register', [AuthController::class, 'register']);
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']); 

Route::middleware('auth:sanctum')->controller(PatientController::class)->group(function () {
    Route::get('/patients', 'index');
    Route::post('/patients', 'store');
    Route::get('/patients/count', 'getPatientCount');
    Route::get('/patients/search', 'search');
    Route::get('/patients/{pID}', 'show');
    Route::put('/patients/update/{pID}', 'update');
    Route::delete('/patients/delete/{pID}', 'destroy');
    Route::get('/qrcode/{pID}', 'generateQRCode');
   

    Route::prefix('patients/{pID}/spouse')->group(function () {
        // Route::get('/', [SpouseController::class, 'index']);
        Route::post('/store', [SpouseController::class, 'storeSpouse']);
        Route::get('{sID}', [SpouseController::class, 'getSpouse']);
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
    });
    

    
    Route::get('/patients/{pID}/health-surveys', [HealthSurveyController::class, 'index']); // Get all health surveys for a patient
    Route::get('/patients/{pID}/health-surveys/{hsID}', [HealthSurveyController::class, 'show']); // Get a specific health survey
    Route::post('/patients/{pID}/health-surveys', [HealthSurveyController::class, 'store']); // Create a new health survey
    Route::put('/patients/{pID}/health-surveys/{hsID}', [HealthSurveyController::class, 'update']); // Update a health survey
    Route::delete('/patients/{pID}/health-surveys/{hsID}', [HealthSurveyController::class, 'destroy']); // Delete a health survey

   

    // Get all patient records
    Route::get('/patient-history', [PatientHistoryController::class, 'index']);

    // Get a single patient record by ID
    Route::get('/patient-history/{id}', [PatientHistoryController::class, 'show']);

    // Create a new patient record
    Route::post('/patient-history', [PatientHistoryController::class, 'store'])->middleware('auth:sanctum');

    // Update a patient record
    Route::put('/patient-history/{id}', [PatientHistoryController::class, 'update']);

    // Delete a patient record
    Route::delete('/patient-history/{id}', [PatientHistoryController::class, 'destroy']);


    Route::get('/patients/prenatal/all', [PrenatalController::class, 'getallPrenatal']); // Get all prenatal visits
    Route::get('/patients/prenatal/count', [PrenatalController::class, 'count']);
    Route::get('/patients/prenatal/view/{pID}', [PrenatalController::class, 'show']); // Get a specific prenatal visit
    Route::post('/patients/prenatal/add-record', [PrenatalController::class, 'store']); // Create a new prenatal visit
    Route::put('/patients/prenatal/{id}', [PrenatalController::class, 'update']); // Update a specific prenatal visit
    Route::delete('/patients/prenatal/{id}', [PrenatalController::class, 'destroy']); // Delete a specific prenatal visit


});


