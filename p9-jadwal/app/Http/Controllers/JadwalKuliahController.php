<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJadwalRequest;
use App\Http\Requests\UpdateJadwalRequest;
use App\Models\Jadwal;
use App\Models\Ruang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JadwalKuliahController extends Controller
{
    // GET /jadwal -> daftar + search + filter + pagination
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $ruangId = $request->query('ruang_id');
        $kondisi = $request->query('kondisi');

        $daftarJadwal = Jadwal::query()
            ->with('ruang')
            ->when($search !== '', function ($query) use ($search) {
                // OR dibungkus closure supaya filter lain tidak ikut terabaikan
                $query->where(function ($sub) use ($search) {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhere('kode', 'like', "%{$search}%")
                        ->orWhere('dosen', 'like', "%{$search}%");
                });
            })
            ->when($ruangId, function ($query) use ($ruangId) {
                $query->where('ruang_id', $ruangId);
            })
            ->when($kondisi, function ($query) use ($kondisi) {
                $query->where('kondisi', $kondisi);
            })
            ->latest()
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $daftarRuang = Ruang::orderBy('nama')->get();
        $daftarKondisi = Jadwal::KONDISI;

        return view('jadwal.index', compact(
            'daftarJadwal',
            'daftarRuang',
            'daftarKondisi',
            'search',
            'ruangId',
            'kondisi'
        ));
    }

    // GET /jadwal/create
    public function create(): View
    {
        return view('jadwal.create', $this->opsiForm());
    }

    // POST /jadwal
    public function store(StoreJadwalRequest $request): RedirectResponse
    {
        Jadwal::create($request->validated());

        return redirect()
            ->route('jadwal.index')
            ->with('success', 'Data jadwal berhasil ditambahkan.');
    }

    // GET /jadwal/{jadwal}
    public function show(string $id): View
    {
        $jadwal = Jadwal::with('ruang')->findOrFail($id);

        return view('jadwal.show', compact('jadwal'));
    }

    // GET /jadwal/{jadwal}/edit
    public function edit(string $id): View
    {
        $jadwal = Jadwal::findOrFail($id);

        return view('jadwal.edit', array_merge(['jadwal' => $jadwal], $this->opsiForm()));
    }

    // PUT/PATCH /jadwal/{jadwal}
    public function update(UpdateJadwalRequest $request, string $id): RedirectResponse
    {
        $jadwal = Jadwal::findOrFail($id);
        $jadwal->update($request->validated());

        return redirect()
            ->route('jadwal.index')
            ->with('success', 'Data jadwal berhasil diperbarui.');
    }

    // DELETE /jadwal/{jadwal}
    public function destroy(string $id): RedirectResponse
    {
        $jadwal = Jadwal::findOrFail($id);
        $jadwal->delete();

        return redirect()
            ->route('jadwal.index')
            ->with('success', 'Data jadwal berhasil dihapus.');
    }

    // data pilihan untuk dropdown di form tambah dan edit
    private function opsiForm(): array
    {
        return [
            'daftarRuang' => Ruang::orderBy('nama')->get(),
            'daftarKategori' => Jadwal::KATEGORI,
            'daftarKondisi' => Jadwal::KONDISI,
        ];
    }
}
