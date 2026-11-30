<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HotelController;

Route::get('/', [HotelController::class, 'home'])->name('home');
Route::get('/rooms', [HotelController::class, 'rooms'])->name('rooms');
Route::get('/book/{room}', [HotelController::class, 'createBooking'])->name('booking.create');
Route::post('/bookings', [HotelController::class, 'storeBooking'])->name('booking.store');
Route::get('/my-bookings', [HotelController::class, 'myBookings'])->name('bookings.mine');
Route::post('/bookings/{booking}/cancel', [HotelController::class, 'cancelBooking'])->name('booking.cancel');
Route::post('/login', [HotelController::class, 'login'])->name('login');
Route::post('/logout', [HotelController::class, 'logout'])->name('logout');
Route::get('/admin/{section?}', [HotelController::class, 'admin'])->name('admin')->where('section', 'dashboard|bookings|rooms|customers|reports');
Route::post('/admin/rooms', [HotelController::class, 'saveRoom'])->name('admin.rooms.save');
Route::delete('/admin/rooms/{room}', [HotelController::class, 'deleteRoom'])->name('admin.rooms.delete');
Route::patch('/admin/rooms/{room}/status', [HotelController::class, 'roomStatus'])->name('admin.rooms.status');
Route::patch('/admin/bookings/{booking}/status', [HotelController::class, 'bookingStatus'])->name('admin.bookings.status');
Route::get('/admin/export', [HotelController::class, 'export'])->name('admin.export');

// Standalone XAUUSD signal workspace; it does not place or manage trades.
Route::view('/trading', 'trading')->name('trading');
