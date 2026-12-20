@extends('layouts.app')
@section('title', 'Daftar Ruang')

@section('content')
<h2 class="h4 mb-3">Daftar Ruang</h2>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama Ruang</th>
                    <th>Keterangan</th>
                    <th>Jumlah Jadwal</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarRuang as $ruang)
                    <tr>
                        <td>{{ $ruang->nama }}</td>
                        <td>{{ $ruang->keterangan ?? '-' }}</td>
                        <td>{{ $ruang->jadwal_count }}</td>
                        <td class="text-end">
                            <form action="{{ route('ruang.destroy', $ruang->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus ruang ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">Belum ada data ruang.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
