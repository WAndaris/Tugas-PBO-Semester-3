<?php

namespace App\Http\Controllers;

use App\Models\Ruang;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RuangController extends Controller
{
    // GET /ruang
    public function index(): View
    {
        $daftarRuang = Ruang::withCount('jadwal')->orderBy('nama')->get();

        return view('ruang.index', compact('daftarRuang'));
    }

    // DELETE /ruang/{ruang}
    public function destroy(string $id): RedirectResponse
    {
        $ruang = Ruang::findOrFail($id);

        try {
            $ruang->delete();

            return redirect()
                ->route('ruang.index')
                ->with('success', 'Ruang berhasil dihapus.');
        } catch (QueryException $e) {
            // detail teknis tetap masuk storage/logs/laravel.log, pengguna cuma lihat pesan ramah
            report($e);

            return redirect()
                ->route('ruang.index')
                ->with('error', 'Ruang tidak dapat dihapus karena masih digunakan oleh data jadwal.');
        }
    }
}
