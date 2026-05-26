<!DOCTYPE html>
<html>
<head>
    <title>Student Validation</title>
</head>
<body>

<h2>Student Form</h2>

<form action="{{ route('student.store') }}" method="POST">
    @csrf

    <label>Name:</label>
    <input type="text" name="name">
    <span style="color:red;">
        {{$errors->first('name')}}
    </span>
    <br>
    <br>

    <label>Email:</label>
    <input type="text" name="email">
    <span style="color:red;">
        {{$errors->first('email')}}
    </span>
    <br>
    <br>

    <label>Age:</label>
    <input type="text" name="age">
    <span style="color:red;">
        {{$errors->first('age')}}
    </span>
    <br>
    <br>

    <button type="submit">Save</button>
</form>

<hr>

<h2>Saved Students</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Age</th>
    </tr>

    @foreach($students as $student)
    <tr>
        <td>{{ $student->id }}</td>
        <td>{{ $student->name }}</td>
        <td>{{ $student->email }}</td>
        <td>{{ $student->age }}</td>
    </tr>
    @endforeach

</table>

</body>
</html>