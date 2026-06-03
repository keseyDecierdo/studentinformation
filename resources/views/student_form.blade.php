<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Create Student</title>
</head>
<body>
@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@if($errors->any())
    <div>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('student.store') }}">
    @csrf
    <div>
        <label>First Name</label>
        <input type="text" name="first_name" value="{{ old('first_name') }}">
    </div>
    <div>
        <label>Last Name</label>
        <input type="text" name="last_name" value="{{ old('last_name') }}">
    </div>
    <div>
        <label>Course</label>
        <input type="text" name="course" value="{{ old('course') }}">
    </div>
    <div>
        <label>Year Level</label>
        <input type="number" name="year_level" value="{{ old('year_level') }}">
    </div>
    <div>
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}">
    </div>
    <div>
        <button type="submit">Save</button>
    </div>
</form>
</body>
</html>
