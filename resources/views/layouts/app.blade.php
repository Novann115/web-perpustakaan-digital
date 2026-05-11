<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Perpustakaan</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="brand" style="display: flex; flex-direction: column; align-items: center; gap: 0; padding: 0.5rem 0 1rem 0;">
            <!-- Menampilkan logo gambar. Jika logo.png tidak ditemukan, akan fallback ke icon -->
            <img src="{{ asset('images/logo.png') }}" alt="Logo" style="width: 180px; height: auto; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.15); margin-bottom: -15px;" onerror="this.style.display='none'; document.getElementById('sidebar-fallback-icon').style.display='inline-block';">
            <i id="sidebar-fallback-icon" class="fas fa-book-open" style="font-size: 3rem; display: none;"></i> 
            <span style="font-size: 1.5rem; font-weight: 800; letter-spacing: 1px; margin-top: -5px;">INTELEAF</span>
        </div>
        <nav>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <a href="{{ route('kategori.index') }}" class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                <i class="fas fa-tags"></i> Kategori Buku
            </a>
            <a href="{{ route('buku.index') }}" class="nav-link {{ request()->routeIs('buku.*') ? 'active' : '' }}">
                <i class="fas fa-book"></i> Daftar Buku
            </a>
            <a href="{{ route('siswa.index') }}" class="nav-link {{ request()->routeIs('siswa.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Data Siswa
            </a>
            <a href="{{ route('peminjaman.index') }}" class="nav-link {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
                <i class="fas fa-hand-holding-heart"></i> Peminjaman
            </a>
            
            <form action="{{ route('logout') }}" method="POST" style="margin-top: 2rem;">
                @csrf
                <button type="submit" class="nav-link" style="background:transparent; border:none; width:100%; text-align:left; cursor:pointer; color: rgba(255,255,255,0.8);">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar" style="position: relative;">
            <div style="width: 40px;"></div> <!-- Spacer kiri -->
            <form action="{{ route('search.index') }}" method="GET" class="search-bar" style="position: absolute; left: 50%; transform: translateX(-50%); margin: 0; display: flex; width: 100%; max-width: 450px; background: white; border-radius: 8px; padding: 0.5rem 1rem; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.03); gap: 0.5rem;">
                <i class="fas fa-search" style="color: var(--text-muted);"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari buku atau siswa..." style="border: none; outline: none; width: 100%; font-family: 'Inter', sans-serif; font-size: 0.9rem;">
            </form>
            <div class="user-profile" style="display: flex; align-items: center; gap: 1rem;">
                <span style="font-weight: 600; color: var(--primary-dark);">{{ Auth::user()->name }}</span>
                <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--primary); display: flex; align-items: center; justify-content: center; color: white;">
                    <i class="fas fa-user"></i>
                </div>
            </div>
        </div>

        <!-- Flash Messages -->
        <div class="content-container">
            @if (session('success'))
                <div style="background: #d1fae5; color: #059669; padding: 1rem; border-radius: 10px; margin-bottom: 1rem;">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div style="background: #fee2e2; color: #b91c1c; padding: 1rem; border-radius: 10px; margin-bottom: 1rem;">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(form) {
            Swal.fire({
                title: 'Yakin hapus data?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                iconColor: '#10b981',
                showCancelButton: true,
                confirmButtonColor: '#059669', // Emerald
                cancelButtonColor: '#ef4444', // Red
                confirmButtonText: 'Yakin',
                cancelButtonText: 'Batal',
                background: '#f0fdf4', // Light green background
                color: '#022c22', // Dark green text
                backdrop: `rgba(2, 44, 34, 0.4)`
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            })
        }
    </script>
</body>
</html>