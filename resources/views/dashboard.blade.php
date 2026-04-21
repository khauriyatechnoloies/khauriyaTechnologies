<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
</head>

<body>

    @auth
    <h2>Welcome, {{ auth()->user()->name }}</h2>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
    @endauth

</body>

</html>