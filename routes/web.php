<?php

use App\Http\Controllers\MainController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RequestController;
use App\Models\Request;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Route::get('/', function () {
//     return Inertia::render('Welcome', [
//         'canLogin' => Route::has('login'),
//         'canRegister' => Route::has('register'),
//         'laravelVersion' => Application::VERSION,
//         'phpVersion' => PHP_VERSION,
//     ]);
// });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        $requests = Request::query()->where('user_id', auth()->id());
        $data = [
            ['title' => 'Total Requests', 'count' => $requests->count(), 'bg' => 'bg-blue-100'],
            ['title' => 'Total Requested Requests', 'count' => $requests->where('status', 'requested')->count(), 'bg' => 'bg-red-100'],
            ['title' => 'Total In Progress Requests', 'count' => $requests->where('status', 'inprogress')->count(), 'bg' => 'bg-green-100'],
            ['title' => 'Total Hold Requests', 'count' => $requests->where('status', 'hold')->count(), 'bg' => 'bg-red-100'],
            ['title' => 'Total Pending Requests', 'count' => $requests->where('status', 'pending')->count(), 'bg' => 'bg-yellow-100'],
            ['title' => 'Total Cancle Requests', 'count' => $requests->where('status', 'cancle')->count(), 'bg' => 'bg-gray-100'],
            ['title' => 'Total Completed Requests', 'count' => $requests->where('status', 'completed')->count(), 'bg' => 'bg-yellow-100'],
            ['title' => 'Total Publicly Requests', 'count' => $requests->where('publicly', 'yes')->count(), 'bg' => 'bg-blue-100'],
            ['title' => 'Total Not Publicly Requests', 'count' => $requests->where('publicly', 'no')->count(), 'bg' => 'bg-gray-100'],
        ];

        return Inertia::render('Dashboard', [
            'data' => $data,
        ]);
    })->name('dashboard');

    Route::get('/my-requests', [RequestController::class, 'getRequests'])->name('my.requests');
    Route::get('/my-request/{id}', [RequestController::class, 'getRequestDetails'])->name('my.request.details');
    Route::post('/request', [RequestController::class, 'store'])->name('request.store');
    Route::post('/request/{item}', [RequestController::class, 'update'])->name('request.update');
    Route::delete('/request/{request}', [RequestController::class, 'delete'])->name('request.destroy');

    Route::post('/request-detail', [RequestController::class, 'addRequestDetails'])->name('request.detail.store');
    Route::post('/request-detail/{item}', [RequestController::class, 'updateRequestDetails'])->name('request.detail.update');
    Route::post('/request-detail-status/{request}', [RequestController::class, 'statusRequestDetails'])->name('request.detail.status');
    Route::delete('/request-detail/{request}', [RequestController::class, 'deleteRequestDetails'])->name('request.detail.destroy');
});

Route::get('/countries', [MainController::class, 'getCountry']);
Route::get('/states/{countryId}', [MainController::class, 'getState']);
Route::get('/cities/{stateId}', [MainController::class, 'getCity']);


require __DIR__ . '/auth.php';
require __DIR__ . '/front.php';
