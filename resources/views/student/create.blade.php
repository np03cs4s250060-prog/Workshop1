
<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>

    <h1>Add New Student</h1>

    <a href="{{ route('students.index') }}">Back to Student List</a>

    <hr>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('students.store') }}" method="POST">

        @csrf

        <label>Name:</label><br>
        <input type="text" name="name" value="{{ old('name') }}" required>
        <br><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="{{ old('email') }}" required>
        <br><br>

        <label>Phone:</label><br>
        <input type="text" name="phone" value="{{ old('phone') }}" required>
        <br><br>

        <label>Address:</label><br>
        <textarea name="address">{{ old('address') }}</textarea>
        <br><br>

        <label>Date of Birth:</label><br>
        <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}">
        <br><br>

        <button type="submit">Save Student</button>

    </form>

</body>
</html>
<x-layouts.app title="Create Student">
    <h1>Create Student</h1>

    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <x-students.form :student="new \App\Models\Student()" />

        <button type="submit" class="btn">Create Student</button>

        <a href="{{ route('students.index') }}">Cancel</a>
    </form>
</x-layouts.app>
