<label>Kode Kategori</label>
<input type="text" name="kode" value="{{ old('kode', $kategori->kode ?? '') }}" placeholder="Contoh: ELK">
@error('kode') <div class="alert-error">{{ $message }}</div> @enderror

<label>Nama Kategori</label>
<input type="text" name="nama" value="{{ old('nama', $kategori->nama ?? '') }}" placeholder="Contoh: Elektronik">
@error('nama') <div class="alert-error">{{ $message }}</div> @enderror

<p style="margin-top: 18px;">
    <button class="btn btn-primary" type="submit">Simpan</button>
    <a class="btn btn-secondary" href="{{ route('kategori.index') }}">Kembali</a>
</p>