<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\ProfileController;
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

Route::get('/', function () {
    return view('inscription');
});

// Route::get('/dashboard', function () {
//     return view('admin.index');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });
//Route::get('/', [AdminController::class, 'index'])->name('admin.inscription');
Route::get('/fichepdf/{id}', [CandidateController::class, 'generatePDF'])->name('admin.fichepdf');
Route::post('/savecandidature', [CandidateController::class, 'savecandidature'])->name('admin.savecandidature');
Route::get('/logout', [CandidateController::class, 'destroy'])->name('admin.logout');
Route::get('/thanks', [CandidateController::class, 'thanks'])->name('admin.thanks');
Route::get('/downloadpdf/{id}/fiche', [CandidateController::class, 'downloadpdf'])->name('admin.downloadpdf');

Route::get('/welcome', [AdminController::class, 'welcome'])->name('admin.welcome');
// Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    // //Admin all routes
    Route::controller(AdminController::class)->middleware(['auth', 'verified'])->group(function () {
        Route::get('/dashboard',  'index')->name('admin.dashboard');
        Route::get('/logout', 'destroy')->name('admin.logout');
        Route::get('/users', 'utilisateurs')->name('admin.users');
        Route::get('/adduser', 'adduser')->name('admin.adduser');
        Route::post('/saveuser', 'saveuser')->name('admin.saveuser');
        Route::get('/edituser/{id}', 'edituser')->name('admin.edituser');
        Route::put('/updateuser/{id}', 'updateuser')->name('admin.updateuser');
        Route::get('/lockuser/{id}', 'lockuser')->name('admin.lockuser');
        Route::get('/unlockuser/{id}', 'unlockuser')->name('admin.unlockuser');
        Route::get('/resetpassword/{id}', 'resetpassword')->name('admin.resetpassword');
        Route::put('/updatepassword/{id}', 'updatepassword')->name('admin.updatepassword');
        Route::delete('/deleteuser/{id}', 'deleteuser')->name('admin.deleteuser');
        Route::get('/candidats', 'candidats')->name('admin.candidats');
        Route::get('/fichecandidat/{id}/', 'fichecandidat')->name('admin.fichecandidat');
        Route::get('/editcandidature/{id}', 'editcandidature')->name('admin.editcandidature');
        Route::put('/updatecandidature/{id}', 'updatecandidature')->name('admin.updatecandidature');
        Route::delete('/deletecandidat/{id}', 'deletecandidat')->name('admin.deletecandidat');
        Route::get('/importcandidats', 'importcandidats')->name('admin.importcandidats');
        Route::post('/processcsv', 'processcsv')->name('admin.processcsv');
        Route::get('/previewcsv', 'previewcsv')->name('admin.previewcsv');
        Route::post('/savedatas', 'savedatas')->name('admin.savedatas');
        Route::delete('/destroycandidats', 'destroycandidats')->name('admin.destroycandidats');
        Route::get('/exportcandidats', 'exportcandidats')->name('admin.exportcandidats');

    });

require __DIR__.'/auth.php';
