<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\VetController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\RoleController;


Route::get('/register', [AuthenticationController::class, 'ShowRegisterPage'])->name('register_page');
Route::post('/register', [AuthenticationController::class, 'Register_User'])->name('register_user');
Route::get('/register_record_display', [AuthenticationController::class, 'show'])->name('register_record_display');
Route::post('/register_record_edit', [AuthenticationController::class, 'edit'])->name('register_record_edit');
Route::post('/register_record_update', [AuthenticationController::class, 'update'])->name('register_record_update');
Route::post('/register_record_delete', [AuthenticationController::class, 'delete'])->name('register_record_delete');



Route::get('/login', [AuthenticationController::class, 'ShowLoginPage'])->name('login_page');
Route::post('/login', [AuthenticationController::class, 'Login_User'])->name('login_user');


// Route::get('/logout', [AuthenticationController::class, 'logout'])->name('logout');


Route::get('/manager_dashboard', [AuthenticationController::class, 'manager_dashboard'])->name('manager_dashboard');
Route::get('/owner_dashboard', [AuthenticationController::class, 'owner_dashboard'])->name('owner_dashboard');
Route::get('/vet_dashboard', [AuthenticationController::class, 'vet_dashboard'])->name('vet_dashboard');



// owner module
Route::get('/owner_record_store',[OwnerController::class,'index'])->name('owner_record_index');
Route::post('/owner_record_store',[OwnerController::class,'store'])->name('owner_record_store');

Route::get('/owner_record_display',[OwnerController::class,'show'])->name('owner_record_display');
Route::post('/owner_record_edit',[OwnerController::class,'edit'])->name('owner_record_edit');
Route::post('/owner_record_update',[OwnerController::class,'update'])->name('owner_record_update');
Route::post('/owner_record_delete',[OwnerController::class,'delete'])->name('owner_record_delete');


// vet module


Route::get('/vet_record_store',[VetController::class,'index'])->name('vet_record_index');
Route::post('/vet_record_store',[VetController::class,'store'])->name('vet_record_store');
Route::get('/vet_record_display',[VetController::class,'show'])->name('vet_record_display');
Route::post('/vet_record_edit',[VetController::class,'edit'])->name('vet_record_edit');
Route::post('/vet_record_update',[VetController::class,'update'])->name('vet_record_update');
Route::post('/vet_record_delete',[VetController::class,'delete'])->name('vet_record_delete');


// appointment module
Route::get('/appointment_record_store',[AppointmentController::class,'index'])->name('appointment_record_index');
Route::post('/appointment_record_store',[AppointmentController::class,'store'])->name('appointment_record_store');
Route::get('/appointment_record_display',[AppointmentController::class,'show'])->name('appointment_record_display');
Route::get('/appointment_record_display2',[AppointmentController::class,'show2'])->name('appointment_record_display2');
Route::post('/appointment_record_edit',[AppointmentController::class,'edit'])->name('appointment_record_edit');
Route::post('/appointment_record_update',[AppointmentController::class,'update'])->name('appointment_record_update');
Route::post('/appointment_record_delete',[AppointmentController::class,'delete'])->name('appointment_record_delete');


// health module
Route::get('/health_record_store',[HealthController::class,'index'])->name('health_record_index');
Route::post('/health_record_store',[HealthController::class,'store'])->name('health_record_store');
Route::get('/health_record_display',[HealthController::class,'show'])->name('health_record_display');
Route::post('/health_record_edit',[HealthController::class,'edit'])->name('health_record_edit');
Route::post('/health_record_update',[HealthController::class,'update'])->name('health_record_update');
Route::post('/health_record_delete',[HealthController::class,'delete'])->name('health_record_delete');


Route::get('/role_record_store', [RoleController::class,'index'])->name('role_record_index');
Route::post('/role_record_store',[RoleController::class,'store'])->name('role_record_store');
Route::get('/role_record_display',[RoleController::class,'show'])->name('role_record_display');
Route::post('/role_record_edit',[RoleController::class,'edit'])->name('role_record_edit');
Route::post('/role_record_update',[RoleController::class,'update'])->name('role_record_update');
Route::post('/role_record_delete',[RoleController::class,'delete'])->name('role_record_delete');

