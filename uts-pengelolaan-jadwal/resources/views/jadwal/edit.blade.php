@extends('layouts.app')

@section('title', 'Edit Jadwal')
@section('judul', 'Edit Jadwal ' . $jadwal['kode'])

@section('content')
    <form action="{{ route('jadwal.update', $jadwal['kode']) }}" method="POST">
        @csrf
        @method('PUT')
        @include('jadwal._form', ['modeEdit' => true, 'teksTombol' => 'Perbarui'])
    </form>
@endsection