@extends('layouts.app')
@section('title', 'Detail Jadwal')

@section('content')
@php
    $warna = ['disetujui' => 'success', 'diajukan' => 'warning', 'bentrok' => 'danger'];
@endphp

<div class="card shadow-sm">
    <div class="card-header fw-semibold">Detail Jadwal: {{ $jadwal->kode }}</div>
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Kode</dt>
            <dd class="col-sm-9">{{ $jadwal->kode }}</dd>

            <dt class="col-sm-3">Mata Kuliah</dt>
            <dd class="col-sm-9">{{ $jadwal->nama }}</dd>

            <dt class="col-sm-3">Kategori</dt>
            <dd class="col-sm-9">{{ ucfirst($jadwal->kategori) }}</dd>

            <dt class="col-sm-3">Ruang</dt>
            <dd class="col-sm-9">{{ $jadwal->ruang->nama }}</dd>

            <dt class="col-sm-3">Dosen</dt>
            <dd class="col-sm-9">{{ $jadwal->dosen ?? 'Belum ditentukan' }}</dd>

            <dt class="col-sm-3">Waktu</dt>
            <dd class="col-sm-9">{{ $jadwal->waktu }}</dd>

            <dt class="col-sm-3">Jumlah Peserta</dt>
            <dd class="col-sm-9">{{ $jadwal->jumlah }}</dd>

            <dt class="col-sm-3">Kondisi</dt>
            <dd class="col-sm-9">
                <span class="badge bg-{{ $warna[$jadwal->kondisi] ?? 'secondary' }}">{{ ucfirst($jadwal->kondisi) }}</span>
            </dd>
        </dl>

        @if ($jadwal->kondisi === 'bentrok')
            <div class="alert alert-danger mt-3 mb-0">
                Perhatian: jadwal ini bentrok dengan jadwal lain di ruang dan jam yang sama.
            </div>
        @endif
    </div>
</div>

<div class="mt-3 d-flex gap-2">
    <a href="{{ route('jadwal.edit', $jadwal->id) }}" class="btn btn-warning">Edit</a>
    <form action="{{ route('jadwal.destroy', $jadwal->id) }}" method="POST"
          onsubmit="return confirm('Hapus jadwal ini?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Hapus</button>
    </form>
    <a href="{{ route('jadwal.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection
