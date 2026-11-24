@extends('layouts.app')

@section('title', 'Daftar Jadwal')
@section('judul', 'Daftar Jadwal Perkuliahan')

@section('content')
    <p>
        <a href="{{ route('jadwal.create') }}" class="tombol">+ Tambah Jadwal</a>
    </p>

    @if (count($daftarJadwal) === 0)
        <p class="kosong">Belum ada data jadwal. Silakan tambah jadwal baru.</p>
    @else
        <table>
            <tr>
                <th>Kode</th>
                <th>Mata Kuliah</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th>Jumlah</th>
                <th>Kondisi</th>
                <th>Aksi</th>
            </tr>
            @foreach ($daftarJadwal as $jadwal)
                <tr>
                    <td>{{ $jadwal['kode'] }}</td>
                    <td>{{ $jadwal['nama'] }}</td>
                    <td>{{ $jadwal['kategori'] }}</td>
                    <td>{{ $jadwal['lokasi'] }}</td>
                    <td>{{ $jadwal['jumlah'] }}</td>
                    <td class="kondisi-{{ strtolower($jadwal['kondisi']) }}">{{ $jadwal['kondisi'] }}</td>
                    <td>
                        <a href="{{ route('jadwal.show', $jadwal['kode']) }}" class="tombol">Detail</a>
                        <a href="{{ route('jadwal.edit', $jadwal['kode']) }}" class="tombol">Edit</a>
                        <form action="{{ route('jadwal.destroy', $jadwal['kode']) }}" method="POST" class="form-hapus"
                              onsubmit="return confirm('Yakin ingin menghapus jadwal {{ $jadwal['kode'] }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="tombol tombol-bahaya">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    @endif
@endsection