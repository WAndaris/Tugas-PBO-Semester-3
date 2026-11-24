<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class JadwalKuliahController extends Controller
{
    private const KATEGORI = ['Teori', 'Praktikum'];
    private const KONDISI = ['Disetujui', 'Diajukan', 'Bentrok'];

    // GET /jadwal -> daftar jadwal (data diambil dari session)
    public function index(): View
    {
        $daftarJadwal = $this->semuaJadwal();

        return view('jadwal.index', compact('daftarJadwal'));
    }

    // GET /jadwal/create -> form tambah jadwal
    public function create(): View
    {
        return view('jadwal.create', $this->opsiForm());
    }

    // POST /jadwal -> simpan jadwal baru ke session
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request, true);
        $kode = strtoupper($data['kode']);
        $semuaJadwal = $this->semuaJadwal();

        if (isset($semuaJadwal[$kode])) {
            return redirect()->route('jadwal.create')
                ->withInput()
                ->with('gagal', "Kode {$kode} sudah dipakai, gunakan kode lain.");
        }

        $semuaJadwal[$kode] = $this->bentukData($data, $kode);
        session(['jadwal' => $semuaJadwal]);

        return redirect()->route('jadwal.index')
            ->with('sukses', "Jadwal {$kode} berhasil ditambahkan.");
    }

    // GET /jadwal/{kode} -> detail satu jadwal
    public function show(string $kode): View|RedirectResponse
    {
        $jadwal = $this->cariJadwal($kode);

        if ($jadwal === null) {
            return $this->tidakDitemukan($kode);
        }

        return view('jadwal.show', compact('jadwal'));
    }

    // GET /jadwal/{kode}/edit -> form edit dengan data lama
    public function edit(string $kode): View|RedirectResponse
    {
        $jadwal = $this->cariJadwal($kode);

        if ($jadwal === null) {
            return $this->tidakDitemukan($kode);
        }

        return view('jadwal.edit', array_merge(['jadwal' => $jadwal], $this->opsiForm()));
    }

    // PUT/PATCH /jadwal/{kode} -> perbarui jadwal di session
    public function update(Request $request, string $kode): RedirectResponse
    {
        $semuaJadwal = $this->semuaJadwal();

        if (!isset($semuaJadwal[$kode])) {
            return $this->tidakDitemukan($kode);
        }

        $data = $this->validasi($request);

        $semuaJadwal[$kode] = $this->bentukData($data, $kode);
        session(['jadwal' => $semuaJadwal]);

        return redirect()->route('jadwal.index')
            ->with('sukses', "Jadwal {$kode} berhasil diperbarui.");
    }

    // DELETE /jadwal/{kode} -> hapus jadwal dari session
    public function destroy(string $kode): RedirectResponse
    {
        $semuaJadwal = $this->semuaJadwal();

        if (!isset($semuaJadwal[$kode])) {
            return $this->tidakDitemukan($kode);
        }

        unset($semuaJadwal[$kode]);
        session(['jadwal' => $semuaJadwal]);

        return redirect()->route('jadwal.index')
            ->with('sukses', "Jadwal {$kode} berhasil dihapus.");
    }

    // ---------------------------------------------------------------
    // Method bantu (private)
    // ---------------------------------------------------------------

    // Ambil semua jadwal dari session. Kalau session masih kosong, isi data awal dulu.
    private function semuaJadwal(): array
    {
        if (!session()->has('jadwal')) {
            session(['jadwal' => $this->dataAwal()]);
        }

        return session('jadwal');
    }

    private function cariJadwal(string $kode): ?array
    {
        return $this->semuaJadwal()[$kode] ?? null;
    }

    // Respons kalau kode yang diminta tidak ada: balik ke daftar + pesan
    private function tidakDitemukan(string $kode): RedirectResponse
    {
        return redirect()->route('jadwal.index')
            ->with('gagal', "Jadwal dengan kode {$kode} tidak ditemukan.");
    }

    // Bentuk satu data jadwal dari hasil validasi
    private function bentukData(array $data, string $kode): array
    {
        return [
            'kode' => $kode,
            'nama' => trim($data['nama']),
            'kategori' => $data['kategori'],
            'lokasi' => trim($data['lokasi']),
            'jumlah' => (int) $data['jumlah'],
            'kondisi' => $data['kondisi'],
            'dosen' => trim($data['dosen']),
            'waktu' => trim($data['waktu']),
        ];
    }

    // Pilihan dropdown untuk form tambah dan edit
    private function opsiForm(): array
    {
        return [
            'daftarKategori' => self::KATEGORI,
            'daftarKondisi' => self::KONDISI,
        ];
    }

    private function validasi(Request $request, bool $denganKode = false): array
    {
        $aturan = [
            'nama' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'in:' . implode(',', self::KATEGORI)],
            'lokasi' => ['required', 'string', 'max:50'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'kondisi' => ['required', 'in:' . implode(',', self::KONDISI)],
            'dosen' => ['required', 'string', 'max:100'],
            'waktu' => ['required', 'string', 'max:50'],
        ];

        // kode hanya diisi saat tambah, saat edit kode tidak boleh berubah
        if ($denganKode) {
            $aturan['kode'] = ['required', 'string', 'max:20', 'regex:/^[A-Za-z0-9-]+$/'];
        }

        return $request->validate($aturan, $this->pesanValidasi(), $this->namaAtribut());
    }

    private function pesanValidasi(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'integer' => ':attribute harus berupa angka bulat.',
            'min' => ':attribute minimal :min.',
            'max' => ':attribute terlalu panjang (maksimal :max).',
            'in' => ':attribute tidak valid.',
            'regex' => ':attribute hanya boleh berisi huruf, angka, dan tanda minus.',
        ];
    }

    private function namaAtribut(): array
    {
        return [
            'kode' => 'Kode',
            'nama' => 'Mata kuliah',
            'kategori' => 'Kategori',
            'lokasi' => 'Lokasi',
            'jumlah' => 'Jumlah peserta',
            'kondisi' => 'Kondisi',
            'dosen' => 'Dosen',
            'waktu' => 'Waktu',
        ];
    }

    // Data contoh yang dimasukkan ke session saat halaman pertama kali dibuka
    private function dataAwal(): array
    {
        return [
            'JDW001' => [
                'kode' => 'JDW001',
                'nama' => 'Pemrograman Berorientasi Objek',
                'kategori' => 'Praktikum',
                'lokasi' => 'Lab Komputer 1',
                'jumlah' => 30,
                'kondisi' => 'Disetujui',
                'dosen' => 'Hilman Lesmana',
                'waktu' => 'Senin, 08:00-10:00',
            ],
            'JDW002' => [
                'kode' => 'JDW002',
                'nama' => 'Basis Data',
                'kategori' => 'Teori',
                'lokasi' => 'Ruang Kelas 201',
                'jumlah' => 40,
                'kondisi' => 'Disetujui',
                'dosen' => 'Petrus Sokibi',
                'waktu' => 'Senin, 10:00-12:00',
            ],
            'JDW003' => [
                'kode' => 'JDW003',
                'nama' => 'Administrasi Jaringan Komputer',
                'kategori' => 'Praktikum',
                'lokasi' => 'Lab Komputer 1',
                'jumlah' => 25,
                'kondisi' => 'Bentrok',
                'dosen' => 'Unang Solihin',
                'waktu' => 'Senin, 08:00-10:00',
            ],
        ];
    }
}