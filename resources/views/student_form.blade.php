<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Student</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/student_form.css'])
    @else
        <link rel="stylesheet" href="{{ asset('css/student_form.css') }}">
    @endif
</head>

<body>
<div class="page">
    <main class="card">
        <h1>Create Student</h1>
        <p class="subtitle">Add a new student record to the system.</p>

        @if(session('success'))
            <div class="message">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="errors">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('student.store') }}">
            @csrf

            <div class="field-group">
                <label for="first_name">First Name</label>
                <input id="first_name" type="text" name="first_name" value="{{ old('first_name') }}" placeholder="First name" required>
                @error('first_name')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="field-group">
                <label for="last_name">Last Name</label>
                <input id="last_name" type="text" name="last_name" value="{{ old('last_name') }}" placeholder="Last name" required>
                @error('last_name')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="field-group">
                <label for="course">Course</label>
                <select id="course" name="course" required>
                    <option value="" disabled {{ old('course') ? '' : 'selected' }}>Select course</option>
                    <option value="BSIT" {{ old('course') === 'BSIT' ? 'selected' : '' }}>BSIT</option>
                    <option value="CTE" {{ old('course') === 'CTE' ? 'selected' : '' }}>CTE</option>
                    <option value="CHTM" {{ old('course') === 'CHTM' ? 'selected' : '' }}>CHTM</option>
                    <option value="SHS" {{ old('course') === 'SHS' ? 'selected' : '' }}>SHS</option>
                    <option value="BSCRIM" {{ old('course') === 'BSCRIM' ? 'selected' : '' }}>BSCRIM</option>
                    <option value="CBAE" {{ old('course') === 'CBAE' ? 'selected' : '' }}>CBAE</option>
                </select>
                @error('course')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="field-group">
                <label for="year_level">Year Level</label>
                <input id="year_level" type="number" name="year_level" min="1" max="6" value="{{ old('year_level') }}" placeholder="Year level" required>
                @error('year_level')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="field-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
                @error('email')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit">Save</button>
        </form>
    </main>
</div>
</body>
</html>
