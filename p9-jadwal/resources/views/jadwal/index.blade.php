@extends('layouts.app')
@section('title', 'Daftar Jadwal Perkuliahan')

@section('content')
@php
    $warna = ['disetujui' => 'success', 'diajukan' => 'warning', 'bentrok' => 'danger'];
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 mb-0">Daftar Jadwal Perkuliahan</h2>
    <a href="{{ route('jadwal.create') }}" class="btn btn-primary">+ Tambah Jadwal</a>
</div>

<form method="GET" action="{{ route('jadwal.index') }}" class="card card-body mb-3 shadow-sm">
    <div class="row g-2">
        <div class="col-md-4">
            <input type="text" name="search" value="{{ $search }}"
                   class="form-control" placeholder="Cari kode, mata kuliah, atau dosen...">
        </div>
        <div class="col-md-3">
            <select name="ruang_id" class="form-select">
                <option value="">-- Semua Ruang --</option>
                @foreach ($daftarRuang as $ruang)
                    <option value="{{ $ruang->id }}" @selected($ruangId == $ruang->id)>
                        {{ $ruang->nama }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="kondisi" class="form-select">
                <option value="">-- Semua Kondisi --</option>
                @foreach ($daftarKondisi as $opsi)
                    <option value="{{ $opsi }}" @selected($kondisi === $opsi)>
                        {{ ucfirst($opsi) }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-dark w-100">Cari</button>
            <a href="{{ route('jadwal.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Mata Kuliah</th>
                    <th>Kategori</th>
                    <th>Ruang</th>
                    <th>Waktu</th>
                    <th>Jumlah</th>
                    <th>Kondisi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarJadwal as $item)
                    <tr>
                        <td><code>{{ $item->kode }}</code></td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ ucfirst($item->kategori) }}</td>
                        <td>{{ $item->ruang->nama }}</td>
                        <td>{{ $item->waktu }}</td>
                        <td>{{ $item->jumlah }}</td>
                        <td>
                            <span class="badge bg-{{ $warna[$item->kondisi] ?? 'secondary' }}">
                                {{ ucfirst($item->kondisi) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('jadwal.show', $item->id) }}" class="btn btn-sm btn-info">Detail</a>
                            <a href="{{ route('jadwal.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('jadwal.destroy', $item->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus jadwal ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            Tidak ada data jadwal yang sesuai dengan kriteria pencarian.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $daftarJadwal->links() }}
</div>
@endsection
