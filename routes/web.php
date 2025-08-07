<?php

use Illuminate\Support\Facades\Route;

// routes/web.php

use App\Http\Controllers\StudentsController;

Route::get('/students', [StudentsController::class, 'index'])->name('students.index');
Route::get('/students/{id}', [StudentsController::class, 'show'])->name('students.show');