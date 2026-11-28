<?php

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

// Home page
Route::get('/', function () {
    return redirect()->route('students.index');
})->name('home');

// Workshop routes
Route::get('/hello', function () {
    return 'Hello, Laravel!';
});

Route::get('/about', function () {
    return 'This is the About page.';
});

// Display all students
Route::get('/students', function () {
    return view('student.list', [
        'students' => Student::all(),
    ]);
})->name('students.index');

// Create student form
Route::get('/students/create', function () {
    return view('student.create');
})->name('students.create');

// Store student
Route::post('/students', function (Request $request) {

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:students,email',
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string|max:500',
        'date_of_birth' => 'nullable|date',
    ]);

    Student::create($validated);

    return redirect()->route('students.index')
        ->with('success', 'Student added successfully!');

})->name('students.store');
// Student details
Route::get('/students/{id}', function (int $id) {
    /** @var view-string $viewName */
    $viewName = 'student.detail';

    return view($viewName, [
        'student' => Student::findOrFail($id),
    ]);
});

// Edit student form
Route::get('/students/{id}/edit', function (int $id) {
    /** @var view-string $viewName */
    $viewName = 'student.edit';

    return view($viewName, [
        'student' => Student::findOrFail($id),
    ]);
})->name('students.edit');

// Update student
Route::put('/students/{id}', function (Request $request, int $id) {
    $student = Student::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => [
            'required',
            'email',
            'max:255',
            Rule::unique('students')->ignore($student->id),
        ],
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string|max:500',
        'date_of_birth' => 'nullable|date',
    ]);

    $student->update($validated);

    return redirect('/students/'.$student->id)
        ->with('success', 'Student updated successfully!');
})->name('students.update');

// Delete student
Route::delete('/students/{id}', function (int $id) {
    Student::findOrFail($id)->delete();

    return redirect()->route('students.index')
        ->with('success', 'Student deleted successfully!');
})->name('students.destroy');
