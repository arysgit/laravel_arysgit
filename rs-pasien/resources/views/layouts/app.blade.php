<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'App')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-success mb-3">
        <div class="container">
            <a class="navbar-brand" href="{{ route('hospitals.index') }}">RS-Pasien</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div id="navMain" class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('hospitals.index') }}">Rumah Sakit</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('patients.index') }}">Pasien</a></li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">@csrf
                            <button class="btn btn-sm btn-light">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>


    <div class="container">
        @if(session('ok'))<div class="alert alert-success">{{ session('ok') }}</div>@endif
        @yield('content')
    </div>

    <script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    function ajaxDelete(button, onDone) {
        if (!confirm('Yakin hapus data ini?')) return;
        const url = $(button).data('url');
        $.ajax({
            url,
            type: 'DELETE'
        }).done(function() {
            onDone && onDone();
        });
    }
    </script>

    @stack('scripts') {{-- optional per-page scripts --}}
</body>
</html>