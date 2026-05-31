@extends('layouts.app')
@section('title', 'Edit Kondisi')
@section('content')
    <h1>Edit Kondisi</h1>
    <form method="POST" action="{{ route('kondisi.update', $kondisi) }}">
        @csrf
        @method('PUT')
        @include('kondisi._form')
    </form>
@endsection