<?php

namespace App\Http\Requests;

use App\Models\Jadwal;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateJadwalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('kode')) {
            $this->merge([
                'kode' => strtoupper(trim((string) $this->input('kode'))),
            ]);
        }
    }

    public function rules(): array
    {
        // parameter route resource /jadwal/{jadwal}, bisa berupa object atau id
        $jadwal = $this->route('jadwal');
        $jadwalId = is_object($jadwal) ? $jadwal->id : $jadwal;

        return [
            'ruang_id' => ['required', 'integer', 'exists:ruang,id'],
            // ignore() supaya kode milik jadwal ini sendiri tidak dianggap duplikat
            'kode' => [
                'required',
                'string',
                'max:255',
                Rule::unique('jadwal', 'kode')->ignore($jadwalId),
            ],
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['required', Rule::in(Jadwal::KATEGORI)],
            'dosen' => ['nullable', 'string', 'max:255'],
            'waktu' => ['required', 'string', 'max:255'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'kondisi' => ['required', Rule::in(Jadwal::KONDISI)],
        ];
    }

    public function messages(): array
    {
        return [
            'ruang_id.required' => 'Ruang wajib dipilih.',
            'ruang_id.exists' => 'Ruang yang dipilih tidak ditemukan di database.',
            'kode.required' => 'Kode jadwal wajib diisi.',
            'kode.unique' => 'Kode jadwal sudah digunakan jadwal lain.',
            'nama.required' => 'Nama mata kuliah wajib diisi.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'kategori.in' => 'Kategori harus bernilai teori atau praktikum.',
            'waktu.required' => 'Waktu jadwal wajib diisi.',
            'jumlah.required' => 'Jumlah peserta wajib diisi.',
            'jumlah.integer' => 'Jumlah peserta harus berupa angka bulat.',
            'jumlah.min' => 'Jumlah peserta minimal 1.',
            'kondisi.required' => 'Kondisi jadwal wajib dipilih.',
            'kondisi.in' => 'Kondisi harus bernilai diajukan, disetujui, atau bentrok.',
        ];
    }
}
