@extends('layouts.app')
@section('title', 'Data Inventaris Laboratorium')
@section('content')
    <h1>Data Inventaris Laboratorium</h1>
    <p>Halaman ini menampilkan data inventaris dari database menggunakan Model Eloquent dan relasi
        kategori.</p>
    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif
    <form class="filter" method="GET" action="{{ route('inventaris.index') }}">
        <div>
            <label>Cari Data</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Kode, nama barang, 
        atau lokasi">
        </div>
        <div>
            <label>Kategori</label>
            <select name="kategori_id">
                <option value="">Semua</option>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" @selected(request('kategori_id') == $kategori->id)>
                        {{ $kategori->nama }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label>Kondisi</label>
            <select name="kondisi_id">
                <option value="">Semua</option>
                @foreach ($kondisis as $k)
                    <option value="{{ $k->id }}" @selected(request('kondisi_id') == $k->id)>
                        {{ $k->nama }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <button class="btn btn-primary" type="submit">Filter</button>
        </div>
    </form>
    <p><a class="btn btn-primary" href="{{ route('inventaris.create') }}">+ Tambah Barang</a></p>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th>Kondisi</th>
                <th>Jumlah</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($inventaris as $item)
                    <tr>
                        <td>{{ $item->kode_barang }}</td>
                        <td>{{ $item->nama_barang }}<br><small>{{ $item->merek ?? '-' }}</small></td>
                        <td>{{ $item->kategori->nama }}</td>
                        <td>{{ $item->lokasi }}</td>
                        <td>{{ $item->kondisi->nama }}</td>
                        <td>{{ $item->jumlah }}</td>
                        <td>
                            <div class="actions">
                                <a class="btn btn-secondary" href="{{ route(
                    'inventaris.show',
                    $item
                ) }}">Detail</a>
                                <a class="btn btn-warning" href="{{ route(
                    'inventaris.edit',
                    $item
                ) }}">Edit</a>
                                <form method="POST" action="{{ route('inventaris.destroy', $item) }}"
                                    onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
            @empty
                <tr>
                    <td colspan="7">Data inventaris belum tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div style="margin-top: 16px;">
        {{ $inventaris->links() }}
    </div>
@endsection