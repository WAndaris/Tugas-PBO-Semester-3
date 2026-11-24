@extends('layouts.app')

@section('title', 'Detail Jadwal')
@section('judul', 'Detail Jadwal ' . $jadwal['kode'])

@section('content')
    <table>
        <tr>
            <th>Kode</th>
            <td>{{ $jadwal['kode'] }}</td>
        </tr>
        <tr>
            <th>Mata Kuliah</th>
            <td>{{ $jadwal['nama'] }}</td>
        </tr>
        <tr>
            <th>Kategori</th>
            <td>{{ $jadwal['kategori'] }}</td>
        </tr>
        <tr>
            <th>Dosen</th>
            <td>{{ $jadwal['dosen'] }}</td>
        </tr>
        <tr>
            <th>Lokasi</th>
            <td>{{ $jadwal['lokasi'] }}</td>
        </tr>
        <tr>
            <th>Waktu</th>
            <td>{{ $jadwal['waktu'] }}</td>
        </tr>
        <tr>
            <th>Jumlah Peserta</th>
            <td>{{ $jadwal['jumlah'] }}</td>
        </tr>
        <tr>
            <th>Kondisi</th>
            <td class="kondisi-{{ strtolower($jadwal['kondisi']) }}">{{ $jadwal['kondisi'] }}</td>
        </tr>
    </table>

    @if ($jadwal['kondisi'] === 'Bentrok')
        <div class="alert alert-gagal" style="margin-top: 14px;">
            Perhatian: jadwal ini bentrok dengan jadwal lain di ruang dan jam yang sama.
        </div>
    @endif

    <div style="margin-top: 16px;">
        <a href="{{ route('jadwal.edit', $jadwal['kode']) }}" class="tombol">Edit</a>
        <form action="{{ route('jadwal.destroy', $jadwal['kode']) }}" method="POST" class="form-hapus"
              onsubmit="return confirm('Yakin ingin menghapus jadwal {{ $jadwal['kode'] }}?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="tombol tombol-bahaya">Hapus</button>
        </form>
        <a href="{{ route('jadwal.index') }}" class="tombol tombol-abu">Kembali</a>
    </div>
@endsection