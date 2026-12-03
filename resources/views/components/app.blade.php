<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>sepatu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>

<body>

    <nav class="navbar navbar-expand navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand">sepatu</span>
            <div class="navbar-nav">
                <a class="nav-link {{ request()->routeIs('sepatu.*') ? 'active' : '' }}"
                    href="{{ route('sepatu.index') }}">Sepatu</a>
                <a class="nav-link {{ request()->routeIs('toko.*') ? 'active' : '' }}"
                    href="{{ route('toko.index') }}">Toko</a>
                <a class="nav-link {{ request()->routeIs('karyawan.*') ? 'active' : '' }}"
                    href="{{ route('karyawan.index') }}">Karyawan</a>
            </div>
        </div>
    </nav>

    {{-- page title --}}

    <div class="bg-primary py-5 text-center text-white">
        <h1 class="fw-bold">{{ $title }}</h1>
    </div>

    {{-- main app --}}
    <div class="container my-5">
        {{ $slot }}
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
    
<script>
        if (document.querySelector('#example')) {
            new DataTable('#example');
        }
    </script>
</body>

</html>
