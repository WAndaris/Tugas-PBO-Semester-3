@extends('layouts.app')
@section('title', 'Edit Jadwal')

@section('content')
<div class="card shadow-sm">
    <div class="card-header fw-semibold">Edit Jadwal: {{ $jadwal->kode }}</div>
    <div class="card-body">
        <form method="POST" action="{{ route('jadwal.update', $jadwal->id) }}">
            @csrf
            @method('PUT')
            @include('jadwal._form')
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('jadwal.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
