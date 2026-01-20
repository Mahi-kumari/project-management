<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\EmployeeProjectController;


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


Route::middleware(['auth.jwt'])->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);


    Route::prefix('employees')->group(function () {
        Route::get('/', [EmployeeController::class, 'index'])->middleware('role:ADMIN,MANAGER');
        Route::post('/', [EmployeeController::class, 'store'])->middleware('role:ADMIN');
        Route::get('/{id}', [EmployeeController::class, 'show'])->middleware('role:ADMIN,MANAGER');
        Route::put('/{id}', [EmployeeController::class, 'update'])->middleware('role:ADMIN');
        Route::delete('/{id}', [EmployeeController::class, 'destroy'])->middleware('role:ADMIN');
    });


    Route::prefix('projects')->group(function () {
        Route::get('/', [ProjectController::class, 'index'])->middleware('role:ADMIN,MANAGER,EMPLOYEE');
        Route::post('/', [ProjectController::class, 'store'])->middleware('role:ADMIN,MANAGER');
        Route::get('/{id}', [ProjectController::class, 'show'])->middleware('role:ADMIN,MANAGER,EMPLOYEE');
        Route::put('/{id}', [ProjectController::class, 'update'])->middleware('role:ADMIN,MANAGER');
        Route::delete('/{id}', [ProjectController::class, 'destroy'])->middleware('role:ADMIN');
    });

    Route::prefix('assignments')->group(function () {

        Route::post('/assign', [EmployeeProjectController::class, 'assign'])->middleware('role:ADMIN,MANAGER');
        
 
        Route::get('/', [EmployeeProjectController::class, 'index'])->middleware('role:ADMIN,MANAGER');
        
  
        Route::get('/employee/{employeeId}', [EmployeeProjectController::class, 'employeeProjects']);
     
        Route::delete('/remove', [EmployeeProjectController::class, 'removeAssignment'])->middleware('role:ADMIN');
    });

  
    Route::get('/my-projects', function (Request $request) {
        $user = $request->auth_user;
        
      
        if ($user->isEmployee()) {
          
            $employeeId = $user->id;
            
            $controller = app(EmployeeProjectController::class);
            return $controller->employeeProjects($employeeId);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Access denied'
        ], 403);
    })->middleware('role:EMPLOYEE');
});