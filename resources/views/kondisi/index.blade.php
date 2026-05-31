@extends('layouts.app')
@section('title', 'Data Kondisi')
@section('content')
    <h1>Data Kondisi Barang</h1>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    <p><a class="btn btn-primary" href="{{ route('kondisi.create') }}">+ Tambah Kondisi</a></p>

    <table>
        <thead>
            <tr>
                <th>Nama Kondisi</th>
                <th>Jumlah Barang</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kondisis as $kondisi)
                <tr>
                    <td>{{ $kondisi->nama }}</td>
                    <td>{{ $kondisi->inventaris()->count() }}</td>
                    <td>
                        <div class="actions">
                            <a class="btn btn-warning" href="{{ route('kondisi.edit', $kondisi) }}">Edit</a>
                            <form method="POST" action="{{ route('kondisi.destroy', $kondisi) }}"
                                onsubmit="return confirm('Hapus kondisi ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3">Belum ada data kondisi.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 16px;">{{ $kondisis->links() }}</div>
@endsection