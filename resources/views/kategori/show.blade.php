@extends('layouts.app')
@section('title', 'Detail Kategori')
@section('content')
    <h1>Detail Kategori</h1>
    <table>
        <tr>
            <th>Kode</th>
            <td>{{ $kategori->kode }}</td>
        </tr>
        <tr>
            <th>Nama</th>
            <td>{{ $kategori->nama }}</td>
        </tr>
        <tr>
            <th>Jumlah Barang</th>
            <td>{{ $kategori->inventaris()->count() }} item</td>
        </tr>
    </table>
    <p>
        <a class="btn btn-warning" href="{{ route('kategori.edit', $kategori) }}">Edit</a>
        <a class="btn btn-secondary" href="{{ route('kategori.index') }}">Kembali</a>
    </p>
@endsection