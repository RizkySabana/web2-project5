@extends('layouts.app')
@section('title', 'Tambah Kondisi')
@section('content')
    <h1>Tambah Kondisi</h1>
    <form method="POST" action="{{ route('kondisi.store') }}">
        @csrf
        @include('kondisi._form')
    </form>
@endsection