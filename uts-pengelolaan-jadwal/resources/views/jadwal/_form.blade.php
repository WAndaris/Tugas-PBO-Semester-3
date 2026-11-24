@if ($errors->any())
    <div class="alert alert-gagal">
        <strong>Data belum valid:</strong>
        <ul>
            @foreach ($errors->all() as $pesan)
                <li>{{ $pesan }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="baris">
    <label for="kode">Kode</label>
    @if ($modeEdit)
        <input type="text" id="kode" value="{{ $jadwal['kode'] }}" readonly>
    @else
        <input type="text" id="kode" name="kode" value="{{ old('kode') }}" placeholder="contoh: JDW004">
    @endif
</div>

<div class="baris">
    <label for="nama">Mata Kuliah</label>
    <input type="text" id="nama" name="nama" value="{{ old('nama', $jadwal['nama'] ?? '') }}">
</div>

<div class="baris">
    <label for="kategori">Kategori</label>
    <select id="kategori" name="kategori">
        @foreach ($daftarKategori as $opsi)
            <option value="{{ $opsi }}" @selected(old('kategori', $jadwal['kategori'] ?? '') === $opsi)>{{ $opsi }}</option>
        @endforeach
    </select>
</div>

<div class="baris">
    <label for="dosen">Dosen</label>
    <input type="text" id="dosen" name="dosen" value="{{ old('dosen', $jadwal['dosen'] ?? '') }}">
</div>

<div class="baris">
    <label for="lokasi">Lokasi (Ruang)</label>
    <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi', $jadwal['lokasi'] ?? '') }}">
</div>

<div class="baris">
    <label for="waktu">Waktu</label>
    <input type="text" id="waktu" name="waktu" value="{{ old('waktu', $jadwal['waktu'] ?? '') }}" placeholder="contoh: Senin, 08:00-10:00">
</div>

<div class="baris">
    <label for="jumlah">Jumlah Peserta</label>
    <input type="number" id="jumlah" name="jumlah" min="1" value="{{ old('jumlah', $jadwal['jumlah'] ?? '') }}">
</div>

<div class="baris">
    <label for="kondisi">Kondisi</label>
    <select id="kondisi" name="kondisi">
        @foreach ($daftarKondisi as $opsi)
            <option value="{{ $opsi }}" @selected(old('kondisi', $jadwal['kondisi'] ?? '') === $opsi)>{{ $opsi }}</option>
        @endforeach
    </select>
</div>

<div>
    <button type="submit" class="tombol">{{ $teksTombol }}</button>
    <a href="{{ route('jadwal.index') }}" class="tombol tombol-abu">Batal</a>
</div>