
<nav class="navbar">
    <a class="navbar-brand" href="/">Training Institute</a>

    <div class="navbar-links">
        @auth
            <a class="{{ request()->routeIs('students.*') ? 'active' : '' }}"
               href="{{ route('students.index') }}">Students</a>

            <a class="{{ request()->routeIs('courses.*') ? 'active' : '' }}"
               href="{{ route('courses.index') }}">Courses</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @endauth

        @guest
            <a href="{{ route('register') }}">Register</a>
            <a href="{{ route('login') }}">Login</a>
        @endguest
    </div>
</nav>
