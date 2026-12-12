
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body>
    <h1>Register</h1>

    @if ($errors->any())
        <div>
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <label for="name">Name:</label>
        <input type="text" id="name" name="name"
               value="{{ old('name') }}" required>

        <br><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email"
               value="{{ old('email') }}" required>

        <br><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <br><br>

        <label for="password_confirmation">Confirm Password:</label>
        <input type="password" id="password_confirmation"
               name="password_confirmation" required>

        <br><br>

        <button type="submit">Register</button>
    </form>

    <p>Already have an account?
        <a href="{{ route('login') }}">Login here</a>
    </p>
</body>
</html>
