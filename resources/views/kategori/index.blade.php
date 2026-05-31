@extends('layouts.app')
@section('title', 'Data Kategori')
@section('content')
    <h1>Data Kategori</h1>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    <p><a class="btn btn-primary" href="{{ route('kategori.create') }}">+ Tambah Kategori</a></p>

    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Jumlah Barang</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kategoris as $kategori)
                <tr>
                    <td>{{ $kategori->kode }}</td>
                    <td>{{ $kategori->nama }}</td>
                    <td>{{ $kategori->inventaris()->count() }}</td>
                    <td>
                        <div class="actions">
                            <a class="btn btn-secondary" href="{{ route('kategori.show', $kategori) }}">Detail</a>
                            <a class="btn btn-warning" href="{{ route('kategori.edit', $kategori) }}">Edit</a>
                            <form method="POST" action="{{ route('kategori.destroy', $kategori) }}"
                                onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada data kategori.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 16px;">{{ $kategoris->links() }}</div>
@endsection