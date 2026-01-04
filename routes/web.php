<?php

use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\SettingController;
use Illuminate\Http\Request;
use App\Http\Controllers\admin\EducationController;
use App\Http\Controllers\admin\ServiceController;
use App\Http\Controllers\admin\SkillController;
use App\Http\Controllers\admin\ProjectController;
use App\Http\Controllers\admin\ExperienceController;
use App\Http\Controllers\FrontendController;
use App\Models\Service;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('auth/login');
// });
 Route::get('/', [FrontendController::class, 'index'])->name('front');

//Admin
Route::middleware('auth')->group(callback: function () {
    //Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


     //education Section
    Route::get('/education', [EducationController::class, 'index'])->name('education.index');
    Route::post('/education-store', [EducationController::class, 'store'])->name('education.store');
    Route::put('/education-update/{id}', [EducationController::class, 'update'])->name('education.update');
    Route::get('/education-delete/{id}', [EducationController::class, 'delete'])->name('education.delete');

    //service Section
    Route::get('/service', [ServiceController::class, 'index'])->name('service.index');
    Route::post('/service-store', [ServiceController::class, 'store'])->name('service.store');
    Route::put('/service-update/{id}', [ServiceController::class, 'update'])->name('service.update');
    Route::get('/service-delete/{id}', [ServiceController::class, 'delete'])->name('service.delete');

    //skill Section
    Route::get('/skill', [SkillController::class, 'index'])->name('skill.index');
    Route::post('/skill-store', [SkillController::class, 'store'])->name('skill.store');
    Route::put('/skill-update/{id}', [SkillController::class, 'update'])->name('skill.update');
    Route::get('/skill-delete/{id}', [SkillController::class, 'delete'])->name('skill.delete');

    //project Section
    Route::get('/project', [ProjectController::class, 'index'])->name('project.index');
    Route::post('/project-store', [ProjectController::class, 'store'])->name('project.store');
    Route::put('/project-update/{id}', [ProjectController::class, 'update'])->name('project.update');
    Route::get('/project-delete/{id}', [ProjectController::class, 'delete'])->name('project.delete');

    //experience Section
    Route::get('/experience', [ExperienceController::class, 'index'])->name('experience.index');
    Route::post('/experience-store', [ExperienceController::class, 'store'])->name('experience.store');
    Route::put('/experience-update/{id}', [ExperienceController::class, 'update'])->name('experience.update');
    Route::get('/experience-delete/{id}', [ExperienceController::class, 'delete'])->name('experience.delete');

    // setting Session
    Route::get('setting', [SettingController::class, 'index'])->name('setting.index');
    Route::post('setting-stote-update/{id?}', [SettingController::class, 'createOrUpdate'])->name('setting.createOrUpdate');

});
require __DIR__.'/auth.php';
