@extends('layouts.app')

@section('title', 'Tambah Jadwal')
@section('judul', 'Tambah Jadwal Baru')

@section('content')
    <form action="{{ route('jadwal.store') }}" method="POST">
        @csrf
        @include('jadwal._form', ['jadwal' => null, 'modeEdit' => false, 'teksTombol' => 'Simpan'])
    </form>
@endsection