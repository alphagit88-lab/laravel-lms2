<?php

use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;

use App\Models\User;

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

Route::get('/auth/google', function () {
    return Socialite::driver('google')->redirect();
})->name('google.login');

Route::get('/auth/google/callback', function () {
    $googleUser = Socialite::driver('google')->user();

    $user = User::updateOrCreate([
        'email' => $googleUser->getEmail(),
    ], [
        'name' => $googleUser->getName(),
        'role' => 5,
        'google_id' => $googleUser->getId(),
        'password' => bcrypt(uniqid()),
    ]);

    Auth::login($user);

    return redirect('/dashboard');
});

Route::get('/', function () {
    //return view('homeDev');
    if(Auth::user()){
        return redirect(route('dashboard')); 
    }
    return view('auth.login');
})->name('site-url');

Auth::routes();

Route::get('/dashboard/switch_to/{id?}', [App\Http\Controllers\Dashboard\UsersController::class, 'switch_to'])->name('switch_to');
Route::middleware('switch.user')->get('/dashboard/my-profile', [App\Http\Controllers\Dashboard\UsersController::class, 'index'])->name('my-profile');
Route::middleware('switch.user')->post('/dashboard/my-profile/edit', [App\Http\Controllers\Dashboard\UsersController::class, 'edit']);

Route::middleware(['switch.user', 'ensure.profile.complete'])->group(function () {

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    
Route::get('/dashboard/users', [App\Http\Controllers\Dashboard\UsersController::class, 'index'])->name('users');
Route::post('/dashboard/users/add', [App\Http\Controllers\Dashboard\UsersController::class, 'add']);
Route::post('/dashboard/users/edit', [App\Http\Controllers\Dashboard\UsersController::class, 'edit']);

Route::get('/dashboard/classes', [App\Http\Controllers\Dashboard\Tuition_classsController::class, 'index'])->name('classes');
Route::get('/dashboard/exam-results', [App\Http\Controllers\Dashboard\Exam_resultsController::class, 'index'])->name('exam-results');
Route::get('/dashboard/categories', [App\Http\Controllers\Dashboard\CategorysController::class, 'index'])->name('categories');

Route::post('/dashboard/classes/add', [App\Http\Controllers\Dashboard\Tuition_classsController::class, 'add']);
Route::post('/dashboard/classes/edit', [App\Http\Controllers\Dashboard\Tuition_classsController::class, 'edit']);
Route::post('/dashboard/classes/add-to-class', [App\Http\Controllers\Dashboard\Tuition_classsController::class, 'add_to_class']);
Route::post('/dashboard/classes/add-contents', [App\Http\Controllers\Dashboard\Tuition_classsController::class, 'add_contents']);
Route::post('/dashboard/classes/edit-contents', [App\Http\Controllers\Dashboard\Tuition_classsController::class, 'edit_contents']);
Route::get('/classes/join/{id}', [App\Http\Controllers\Dashboard\Tuition_classsController::class, 'join']);
Route::get('/classes/join-approve/{id}', [App\Http\Controllers\Dashboard\Tuition_classsController::class, 'join_approve']);
//Route::get('/delete/classes/{id}', [App\Http\Controllers\Dashboard\Tuition_classsController::class, 'delete']);

Route::post('/dashboard/exam-results/add', [App\Http\Controllers\Dashboard\Exam_resultsController::class, 'add']);
Route::post('/dashboard/exam-results/edit', [App\Http\Controllers\Dashboard\Exam_resultsController::class, 'edit']);

Route::post('/dashboard/categories/add', [App\Http\Controllers\Dashboard\CategorysController::class, 'add']);
//Route::get('/delete/categories/{id}', [App\Http\Controllers\Dashboard\CategorysController::class, 'delete']);

Route::get('/dashboard/payments', [App\Http\Controllers\Dashboard\PaymentsController::class, 'index'])->name('payments');
Route::get('/dashboard/payments/add/{ro_id}', [App\Http\Controllers\Dashboard\PaymentsController::class, 'add_payment']);
});


// file permissions
Route::pattern('any', '.*');
Route::group(['prefix' => 'user-docs/{any}'], function () {
    Route::any('/', function () {
        if (!auth()->check()) {
            abort(404);
        }
    });
});