@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali input Anda:</strong>
        <ul class="mb-0 mt-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mb-3">
    <label for="ruang_id" class="form-label">Ruang</label>
    <select id="ruang_id" name="ruang_id"
            class="form-select @error('ruang_id') is-invalid @enderror">
        <option value="">-- Pilih Ruang --</option>
        @foreach ($daftarRuang as $ruang)
            <option value="{{ $ruang->id }}"
                @selected(old('ruang_id', $jadwal->ruang_id ?? '') == $ruang->id)>
                {{ $ruang->nama }}
            </option>
        @endforeach
    </select>
    @error('ruang_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="kode" class="form-label">Kode Jadwal</label>
    <input type="text" id="kode" name="kode"
           value="{{ old('kode', $jadwal->kode ?? '') }}"
           class="form-control @error('kode') is-invalid @enderror"
           placeholder="Contoh: JDW-016">
    @error('kode')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="nama" class="form-label">Mata Kuliah</label>
    <input type="text" id="nama" name="nama"
           value="{{ old('nama', $jadwal->nama ?? '') }}"
           class="form-control @error('nama') is-invalid @enderror">
    @error('nama')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="kategori" class="form-label">Kategori</label>
    <select id="kategori" name="kategori"
            class="form-select @error('kategori') is-invalid @enderror">
        @foreach ($daftarKategori as $opsi)
            <option value="{{ $opsi }}"
                @selected(old('kategori', $jadwal->kategori ?? 'teori') === $opsi)>
                {{ ucfirst($opsi) }}
            </option>
        @endforeach
    </select>
    @error('kategori')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="dosen" class="form-label">Dosen (Opsional)</label>
    <input type="text" id="dosen" name="dosen"
           value="{{ old('dosen', $jadwal->dosen ?? '') }}"
           class="form-control @error('dosen') is-invalid @enderror">
    @error('dosen')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="waktu" class="form-label">Waktu</label>
    <input type="text" id="waktu" name="waktu"
           value="{{ old('waktu', $jadwal->waktu ?? '') }}"
           class="form-control @error('waktu') is-invalid @enderror"
           placeholder="Contoh: Senin, 08:00-10:00">
    @error('waktu')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="jumlah" class="form-label">Jumlah Peserta</label>
    <input type="number" id="jumlah" name="jumlah" min="1"
           value="{{ old('jumlah', $jadwal->jumlah ?? '') }}"
           class="form-control @error('jumlah') is-invalid @enderror">
    @error('jumlah')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="kondisi" class="form-label">Kondisi</label>
    <select id="kondisi" name="kondisi"
            class="form-select @error('kondisi') is-invalid @enderror">
        @foreach ($daftarKondisi as $opsi)
            <option value="{{ $opsi }}"
                @selected(old('kondisi', $jadwal->kondisi ?? 'diajukan') === $opsi)>
                {{ ucfirst($opsi) }}
            </option>
        @endforeach
    </select>
    @error('kondisi')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
