<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Digital Printing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>

<div class="sidebar">
    <div class="logo"><i class="bi bi-printer"></i> Digital Printing</div>

    <a href="{{ url('/dashboard') }}" class="{{ request()->is('dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="{{ url('/vendor') }}" class="{{ request()->is('vendor*') ? 'active' : '' }}"><i class="bi bi-truck"></i> Vendor</a>
    <a href="{{ url('/produk') }}" class="{{ request()->is('produk*') ? 'active' : '' }}"><i class="bi bi-box-seam"></i> Produk</a>
    <a href="{{ url('/barang-masuk') }}" class="{{ request()->is('barang-masuk*') ? 'active' : '' }}"><i class="bi bi-box-arrow-in-down"></i> Barang Masuk</a>
    <a href="{{ url('/barang-keluar') }}" class="{{ request()->is('barang-keluar*') ? 'active' : '' }}"><i class="bi bi-box-arrow-up"></i> Barang Keluar</a>
    <a href="{{ url('/laporan') }}" class="{{ request()->is('laporan*') ? 'active' : '' }}"><i class="bi bi-file-earmark-text"></i> Laporan</a>
    @if (Auth::user()->role == 'admin')
    <a href="{{ url('/user') }}" class="{{ request()->is('user*') ? 'active' : '' }}"><i class="bi bi-people"></i> User</a>
    @endif

    <form action="{{ url('/logout') }}" method="POST" class="px-3 mt-4">
        @csrf
        <button type="submit" class="btn btn-danger btn-sm w-100"><i class="bi bi-box-arrow-left"></i> Logout</button>
    </form>
</div>

<div class="konten">
    <div class="topbar">
        <span><i class="bi bi-person-circle"></i> {{ Auth::user()->username }} ({{ Auth::user()->role }})</span>
    </div>

    <div class="p-4">
        <div class="kotak">
            <h4 class="mb-0">@yield('title')</h4>
            <hr>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            @endif

            @yield('content')
        </div>

        <footer class="text-center mt-4">Copyright &copy; {{ date('Y') }} Digital Printing</footer>
    </div>
</div>

<script src="{{ url('/js/loading.js') }}"></script>
</body>
</html>
