<?php

use App\Http\Controllers\CinemaController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TicketsController;
use App\Http\Middleware\isGuest;
use App\Models\Cinema;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Route;
use PhpParser\Node\Expr\PostDec;
use PHPUnit\Framework\Attributes\Ticket;

Route::get('/', [MovieController::class, 'home'])->name('home');
Route::get('/movies/all', [MovieController::class, 'homeAllMovie'])->name('home.movies.all');
Route::get('/schedules/{movie_id}', [MovieController::class, 'movieSchedules'])->name('schedules.detail');

Route::get('/cinema/list', [CinemaController::class, 'listCinema'])->name('cinemas.list');
Route::get('cinema/{cinema_id}/schedules', [CinemaController::class, 'cinemaSchedule'])->name('cinemas.schedules');

Route::middleware('isUser')->group(function(){
    Route::get('/schedules/{schedulesid}/hour/{hourid}/show-seats', [TicketsController::class, 'showSeats'])->name('schedules.show_seats');
    Route::prefix('/tickets')->name('tickets.')->group(function(){
        Route::get('/', [TicketsController::class, 'index'])->name('index');
        Route::post('/', [TicketsController::class, 'store'])->name('store');
        Route::get('/{ticketId}/order', [TicketsController::class, 'ticketOrder'])->name('Order');
        Route::post('/{ticketId}/barcode', [TicketsController::class , 'createBarcode'])->name('barcode');
        Route::get('/{ticketId}/payment', [TicketsController::class, 'paymentPage'])->name('payment');
        Route::post('/{ticketId}/payment/complete', [TicketsController::class, 'completePayment'])->name('payment.complete');
        Route::patch('/{ticketId}/payment/proof', [TicketsController::class, 'proofPayment'])->name('payment.proof');
        Route::get('/{ticketId}', [TicketsController::class, 'show'])->name('show');
        Route::get('/{ticketId}/export', [TicketsController::class, 'exportPdf'])->name('export.pdf');
    });
});

Route::get('/signup', function () {
    return view('signup');
})->name('signup')->middleware('isGuest');

Route::get('/login', function () {
    return view('login');
})->name('login')->middleware('isGuest');

// http method
// 1 get
// 2 Post
// 3 pathch/put
// 4 delete
Route::post('/signup', [UserController::class, 'singup'])->name('register.singup')->middleware('isGuest');
Route::post('/login', [UserController::class, 'login'])->name('login.auth')->middleware('isGuest');

Route::get('/logout', [UserController::class, 'logout'])->name('logout');

Route::middleware('isAdmin')->prefix('/admin')->name('admin.')->group(function() {
    Route::get('/tickets/chart', [TicketsController::class, 'chartData'])->name('tickets-chart');
    Route::get('/dashboard', function(){
        return view('admin.dashboard');
    })->name('dashboard');

    Route::prefix('/cinema')->name('cinema.')->group(function() {
        Route::get('/', [CinemaController::class, 'index'])->name('index');
        Route::get('/create', [CinemaController::class, 'create'])->name('create');
        Route::post('/store', [CinemaController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [CinemaController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [CinemaController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [CinemaController::class, 'destroy'])->name('delete');
        Route::get('/export', [CinemaController::class, 'exportExcel'])->name('export');
        Route::get('/datatables', [CinemaController::class, 'dataForDatatables'])->name('datatables');

        Route::get('/trash', [CinemaController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [CinemaController::class, 'restore'])->name('restore');
        Route::delete('/delet-permanet/{id}', [CinemaController::class, 'deletePermanent'])->name('delete_permanent');
    });

    Route::prefix('/users')->name('users.')->group(function(){
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/store', [UserController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [UserController::class, 'destroy'])->name('delete');
        Route::get('/export', [UserController::class, 'exportExcel'])->name('export');
        Route::get('/datatables', [UserController::class, 'dataForDatatables'])->name('datatables');

        Route::get('/trash', [UserController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [UserController::class, 'restore'])->name('restore');
        Route::delete('/delet-permanet/{id}', [UserController::class, 'deletePermanent'])->name('deletePermanent');

    });

    Route::prefix('/movies')->name('movies.')->group(function(){
        Route::get('/chart', [MovieController::class, 'dataChart'])->name('chart');
        Route::get('/', [MovieController::class, 'index'])->name('index');
        Route::get('/create', [MovieController::class , 'create'])->name('create');
        Route::post('/store', [MovieController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [MovieController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [MovieController::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [MovieController::class, 'destroy'])->name('delete');
        Route::patch('/{id}/toggle', [MovieController::class, 'toggle'])->name('toggle');
        Route::get('/export', [MovieController::class, 'exportExcel'])->name('export');
        Route::get('/datatables', [MovieController::class, 'dataForDatatables'])->name('datatables');
        

        Route::get('/trash', [MovieController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [MovieController::class, 'restore'])->name('restore');
        Route::delete('/delet-permanet/{id}', [MovieController::class, 'deletePermanent'])->name('delete_permanent');


    });

});

Route::middleware('isStaff')->prefix('/staff')->name('staff.')->group(function(){
    Route::prefix('/promos')->name('promos.')->group(function(){
        Route::get('/', [PromoController::class, 'index'])->name('index');
        Route::get('/create', [PromoController::class , 'create'])->name('create');
        Route::post('/store', [PromoController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [PromoController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [PromoController::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [PromoController::class, 'destroy'])->name('delete');
        Route::patch('/toggle/{id}', [PromoController::class, 'toggle'])->name('toggle');
        Route::get('/datatables', [PromoController::class, 'dataForDatatables'])->name('datatables');


        Route::get('/trash', [PromoController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [PromoController::class, 'restore'])->name('restore');
        Route::delete('/delet-permanet/{id}', [PromoController::class, 'deletePermanent'])->name('delete_permanent');
    });

    Route::prefix('/schedules')->name('schedules.')->group(function(){
        Route::get('/', [ScheduleController::class, 'index'])->name('index');
        Route::post('/store', [ScheduleController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [ScheduleController::class, 'edit'])->name('edit');
        Route::patch('/update/{id}', [ScheduleController::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [ScheduleController::class, 'destroy'])->name('delete');
        Route::get('/datatables', [ScheduleController::class, 'dataForDatatables'])->name('datatables');


        Route::get('/trash', [ScheduleController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [ScheduleController::class, 'restore'])->name('restore');
        Route::delete('/delet-permanet/{id}', [ScheduleController::class, 'deletePermanent'])->name('delete_permanent');
    });
});