<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;

Route::get('/', [AdminController::class, 'home']);

Route::get('/home', [AdminController::class, 'index'])->name('home');

Route::get('/create_room', [AdminController::class, 'create_room'])
  ->middleware(['auth', 'admin']);

Route::post('add_room', [AdminController::class, 'add_room'])
  ->middleware(['auth', 'admin']);

Route::get('view_room', [AdminController::class, 'view_room'])
  ->middleware(['auth', 'admin']);

Route::get('delete_room/{id}', [AdminController::class, 'delete_room'])
  ->middleware(['auth', 'admin']);

Route::get('update_room/{id}', [AdminController::class, 'update_room'])
  ->middleware(['auth', 'admin']);

Route::post('edit_room/{id}', [AdminController::class, 'edit_room'])
  ->middleware(['auth', 'admin']);

Route::get('details_room/{id}', [HomeController::class, 'details_room']);

Route::post('/add_booking/{id}', [HomeController::class, 'add_booking']);

Route::get('/booking-confirmation/{id}', [HomeController::class, 'bookingConfirmation'])->name('booking.confirmation');

Route::get('/booking/{id}/download-pdf', [HomeController::class, 'downloadBookingPdf'])->name('booking.pdf');

Route::get('/bookings', [AdminController::class, 'bookings'])
  ->middleware(['auth', 'admin']);

Route::get('delete_booking/{id}', [AdminController::class, 'delete_booking'])
  ->middleware(['auth', 'admin']);

Route::get('approve_booking/{id}', [AdminController::class, 'approve_booking'])
  ->middleware(['auth', 'admin']);

Route::get('reject_booking/{id}', [AdminController::class, 'reject_booking'])
  ->middleware(['auth', 'admin']);

Route::get('view_gallery/', [AdminController::class, 'view_gallery'])
  ->middleware(['auth', 'admin']);

Route::post('upload_gallery/', [AdminController::class, 'upload_gallery'])
  ->middleware(['auth', 'admin']);

Route::get('delete_gallery/{id}', [AdminController::class, 'delete_gallery'])
  ->middleware(['auth', 'admin']);

Route::post('/contact', [HomeController::class, 'contact']);

Route::get('/all_messages', [AdminController::class, 'all_messages'])
  ->middleware(['auth', 'admin']);

Route::get('/send_mail/{id}', [AdminController::class, 'send_mail'])
  ->middleware(['auth', 'admin']);

Route::post('/mail/{id}', [AdminController::class, 'mail'])
  ->middleware(['auth', 'admin']);

Route::get('/our_room', [HomeController::class, 'our_room'])->name('our_room');

Route::get('/hotel_gallery', [HomeController::class, 'hotel_gallery']);

Route::get('/contact_us', [HomeController::class, 'contact_us']);

Route::get('/language/{locale}', function ($locale) {
    if (!in_array($locale, ['en', 'fa'])) {
        abort(404);
    }
    session()->put('locale', $locale);
    return redirect()->back();
})->name('language.switch');
