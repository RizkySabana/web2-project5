<label>Kategori</label>
<select name="kategori_id">
    <option value="">-- Pilih Kategori --</option>
    @foreach ($kategoris as $kategori)
        <option value="{{ $kategori->id }}" @selected(
            old('kategori_id', $item->kategori_id ?? '') ==
            $kategori->id
        )>
            {{ $kategori->nama }}
        </option>
    @endforeach
</select>
@error('kategori_id') <div class="alert-error">{{ $message }}</div> @enderror
<label>Kode Barang</label>
<input type="text" name="kode_barang" value="{{ old('kode_barang', $item->kode_barang ?? '') }}"
    placeholder="Contoh: LAB-LPT-001">
@error('kode_barang') <div class="alert-error">{{ $message }}</div> @enderror
<label>Nama Barang</label>
<input type="text" name="nama_barang" value="{{ old('nama_barang', $item->nama_barang ?? '') }}"
    placeholder="Contoh: Laptop ASUS A455">
@error('nama_barang') <div class="alert-error">{{ $message }}</div> @enderror
<label>Merek</label>
<input type="text" name="merek" value="{{ old('merek', $item->merek ?? '') }}" placeholder="Contoh: 
ASUS">
@error('merek') <div class="alert-error">{{ $message }}</div> @enderror
<label>Lokasi</label>
<input type="text" name="lokasi" value="{{ old('lokasi', $item->lokasi ?? '') }}" placeholder="Contoh:
Lab Komputer 1">
@error('lokasi') <div class="alert-error">{{ $message }}</div> @enderror
<label>Kondisi</label>
<select name="kondisi_id">
    <option value="">-- Pilih Kondisi --</option>
    @foreach ($kondisis as $k)
        <option value="{{ $k->id }}" @selected(old('kondisi_id', $item->kondisi_id ?? '') == $k->id)>
            {{ $k->nama }}
        </option>
    @endforeach
</select>
@error('kondisi_id') <div class="alert-error">{{ $message }}</div> @enderror
<label>Jumlah</label>
<input type="number" name="jumlah" min="1" value="{{ old('jumlah', $item->jumlah ?? 1) }}">
@error('jumlah') <div class="alert-error">{{ $message }}</div> @enderror
<label>Tanggal Pengadaan</label>
<input type="date" name="tanggal_pengadaan" value="{{ old('tanggal_pengadaan', $item->tanggal_pengadaan ?? '') }}">
@error('tanggal_pengadaan') <div class="alert-error">{{ $message }}</div> @enderror
<label>Keterangan</label>
<textarea name="keterangan" rows="4"
    placeholder="Catatan tambahan">{{ old('keterangan', $item->keterangan ?? '') }}</textarea>
@error('keterangan') <div class="alert-error">{{ $message }}</div> @enderror
<p style="margin-top: 18px;">
    <button class="btn btn-primary" type="submit">Simpan</button>
    <a class="btn btn-secondary" href="{{ route('inventaris.index') }}">Kembali</a>
</p>