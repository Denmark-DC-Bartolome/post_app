<!DOCTYPE html>
<html>
<head>
    <title>Post App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">Post App</a>
            <div class="navbar-nav ms-auto">
                @auth
                    <a class="nav-link" href="{{ route('authors.index') }}">Authors</a>
                    <a class="nav-link" href="{{ route('books.index') }}">Books</a>
                    <a class="nav-link" href="{{ route('categories.index') }}">Categories</a>
                    @if(auth()->user()->isAdmin())
                    <a class="nav-link" href="{{ route('users.index') }}">Users</a>
                    @endif
                    <a class="nav-link" href="{{ route('profile') }}">{{ auth()->user()->name }}</a>
                    <form action="/logout" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-link nav-link">Logout</button>
                    </form>
                @else
                    <a class="nav-link" href="{{ route('login') }}">Login</a>
                    <a class="nav-link" href="{{ route('register') }}">Sign Up</a>
                @endauth
            </div>
        </div>
    </nav>

    @if($message = session('error'))
    <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
        {{ $message }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>