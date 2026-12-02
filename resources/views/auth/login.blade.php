<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login — CrewRot</title>
</head>
<body>
    <h1>Login CrewRot</h1>
    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif
    <form method="POST" action="{{ route('login.attempt') }}">
        @csrf
        <input type="email" name="email" value="{{ old('email') }}" required>
        <input type="password" name="password" required>
        <button type="submit">Masuk</button>
    </form>
</body>
</html>
