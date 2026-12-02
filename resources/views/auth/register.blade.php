<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register — CrewRot</title>
</head>
<body>
    <h1>Register CrewRot</h1>
    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif
    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <input type="text" name="name" value="{{ old('name') }}" required>
        <input type="email" name="email" value="{{ old('email') }}" required>
        <select name="role" required>
            <option value="karyawan">Karyawan</option>
            <option value="admin">Admin</option>
        </select>
        <input type="password" name="password" required>
        <input type="password" name="password_confirmation" required>
        <button type="submit">Daftar</button>
    </form>
</body>
</html>
