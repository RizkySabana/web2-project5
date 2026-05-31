@extends('layouts.app')
@section('title', 'Tambah Kategori')
@section('content')
    <h1>Tambah Kategori</h1>
    <form method="POST" action="{{ route('kategori.store') }}">
        @csrf
        @include('kategori._form')
    </form>
@endsection