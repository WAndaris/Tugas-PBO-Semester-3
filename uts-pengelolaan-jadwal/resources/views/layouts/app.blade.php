<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Jadwal') | Pengelolaan Jadwal BAAK</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 0 auto; padding: 20px 16px; color: #222; background: #f6f7fb; }
        header { background: #1F3864; color: #fff; padding: 14px 18px; border-radius: 6px 6px 0 0; }
        header h1 { margin: 0 0 8px; font-size: 22px; }
        nav a { color: #fff; margin-right: 16px; text-decoration: none; padding-bottom: 2px; }
        nav a.aktif { border-bottom: 2px solid #fff; font-weight: bold; }
        main { background: #fff; padding: 18px; border: 1px solid #dde1ea; }
        main h2 { margin-top: 0; color: #1F3864; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; vertical-align: top; }
        th { background: #e8edf7; }
        .tombol { display: inline-block; background: #1F3864; color: #fff; padding: 6px 12px; margin-right: 4px; border: 0; border-radius: 4px; text-decoration: none; cursor: pointer; font-size: 14px; }
        .tombol-bahaya { background: #c00000; }
        .tombol-abu { background: #6b7280; }
        .form-hapus { display: inline; }
        .alert { padding: 10px 14px; border-radius: 4px; margin-bottom: 14px; }
        .alert ul { margin: 6px 0 0; padding-left: 20px; }
        .alert-sukses { background: #e3f4e8; color: #1a7f37; border: 1px solid #b7dfc3; }
        .alert-gagal { background: #fde8e8; color: #c00000; border: 1px solid #f3bcbc; }
        .kosong { color: #666; font-style: italic; }
        .kondisi-disetujui { color: #1a7f37; font-weight: bold; }
        .kondisi-bentrok { color: #c00000; font-weight: bold; }
        .kondisi-diajukan { color: #b36b00; font-weight: bold; }
        .baris { margin-bottom: 12px; }
        .baris label { display: block; font-weight: bold; margin-bottom: 4px; }
        .baris input, .baris select { width: 100%; padding: 8px; border: 1px solid #bbb; border-radius: 4px; font-size: 14px; }
        footer { margin-top: 14px; font-size: 13px; color: #666; text-align: center; }
    </style>
</head>
<body>
    <header>
        <h1>Pengelolaan Jadwal BAAK</h1>
        <nav>
            <a href="{{ route('jadwal.index') }}" class="{{ request()->routeIs('jadwal.index') ? 'aktif' : '' }}">Daftar Jadwal</a>
            <a href="{{ route('jadwal.create') }}" class="{{ request()->routeIs('jadwal.create') ? 'aktif' : '' }}">Tambah Jadwal</a>
        </nav>
    </header>

    <main>
        <h2>@yield('judul')</h2>

        @if (session('sukses'))
            <div class="alert alert-sukses">{{ session('sukses') }}</div>
        @endif

        @if (session('gagal'))
            <div class="alert alert-gagal">{{ session('gagal') }}</div>
        @endif

        @yield('content')
    </main>

    <footer>Latihan UTS Praktik PBO &middot; Pengelolaan Jadwal BAAK</footer>
</body>
</html>