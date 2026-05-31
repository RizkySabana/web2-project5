<label>Nama Kondisi</label>
<input type="text" name="nama" value="{{ old('nama', $kondisi->nama ?? '') }}" placeholder="Contoh: Baik Sekali">
@error('nama') <div class="alert-error">{{ $message }}</div> @enderror

<p style="margin-top: 18px;">
    <button class="btn btn-primary" type="submit">Simpan</button>
    <a class="btn btn-secondary" href="{{ route('kondisi.index') }}">Kembali</a>
</p>