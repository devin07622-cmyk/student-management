<header class="app-header">
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid app-nav">
            <a class="brand" href="{{ auth()->user()->role === 'teacher' ? route('scores.index') : (auth()->user()->role === 'student' ? route('student-results.index') : route('dashboard')) }}">
                <span class="brand-mark">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 2.5 7.7 12 12.4l7.7-3.8V14H21V7.7L12 3Zm-6 8.1v4.2c0 2.1 2.7 3.7 6 3.7s6-1.6 6-3.7v-4.2L12 14l-6-2.9Z"/></svg>
                </span>
                <span><strong>Educore</strong><small>Student Management</small></span>
            </a>
            <div class="app-nav-menu">
                <ul class="navbar-nav nav-pills app-nav-links">
                    @if (auth()->user()->role === 'teacher')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('scores.*') ? 'active' : '' }}" href="{{ route('scores.index') }}">Score Entry</a>
                        </li>
                    @elseif (auth()->user()->role === 'student')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('student-results.*') ? 'active' : '' }}" href="{{ route('student-results.index') }}">My Results</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}" href="{{ route('students.index') }}">Students</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}">Courses</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('enrollments.*') ? 'active' : '' }}" href="{{ route('enrollments.index') }}">Enrollments</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('teachers.*') ? 'active' : '' }}" href="{{ route('teachers.index') }}">Teachers</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('student-accounts.*') ? 'active' : '' }}" href="{{ route('student-accounts.index') }}">Student Accounts</a>
                        </li>
                    @endif
                </ul>
                <div class="nav-account">
                    <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                    <div class="account-copy">
                        <strong>{{ auth()->user()->name }}</strong>
                        <small>{{ ucfirst(auth()->user()->role) }}</small>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="logout-button" type="submit" title="Log out" aria-label="Log out">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17v2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h5v2H5v10h5Zm7.6-5.7-4-4-1.4 1.4 2 2H9v2h5.2l-2 2 1.4 1.4 4-4a1 1 0 0 0 0-1.8Z"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>
</header>