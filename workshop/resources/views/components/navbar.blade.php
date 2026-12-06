<nav>
    <a href="/">Home</a>

    @guest
        <a href="{{ route('register') }}">Register</a>
        <a href="{{ route('login') }}">Login</a>
    @endguest

    @auth
        <a href="{{ route('courses.index') }}">Courses</a>
        <a href="{{ route('students.index') }}">Students</a>

        <span>{{ auth()->user()->name }}</span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit">Log Out</button>
        </form>
    @endauth
</nav>