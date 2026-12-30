<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PracticeSite;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class PracticeSiteController extends Controller
{
    /**
     * Validasi input form lahan praktik.
     *
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'study_program' => ['required', 'string', 'max:255'],
            'facility_type' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'quota' => ['required', 'integer', 'min:0', 'max:100000'],
            'period_short' => ['required', 'string', 'max:255'],
            'period_full' => ['required', 'string', 'max:255'],
            'mou_status' => ['required', 'string', 'max:255'],
            'ci_contact' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:2000'],
            'search_keywords' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Tampilkan form tambah lahan praktik.
     */
    public function create(): View
    {
        return view('admin.practice-sites.create', [
            'practiceSite' => new PracticeSite(['mou_status' => 'MoU Aktif']),
        ]);
    }

    /**
     * Simpan lahan praktik baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules(), $this->messages());

        try {
            PracticeSite::create($data);

            return redirect()
                ->route('admin.dashboard')
                ->with('status', 'Lahan praktik berhasil ditambahkan.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->withErrors(['name' => 'Gagal menyimpan data. Silakan coba lagi.']);
        }
    }

    /**
     * Tampilkan form edit lahan praktik.
     */
    public function edit(PracticeSite $practiceSite): View
    {
        return view('admin.practice-sites.edit', compact('practiceSite'));
    }

    /**
     * Perbarui data lahan praktik.
     */
    public function update(Request $request, PracticeSite $practiceSite): RedirectResponse
    {
        $data = $request->validate($this->rules(), $this->messages());

        try {
            $practiceSite->update($data);

            return redirect()
                ->route('admin.dashboard')
                ->with('status', 'Lahan praktik berhasil diperbarui.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->withErrors(['name' => 'Gagal memperbarui data. Silakan coba lagi.']);
        }
    }

    /**
     * Hapus data lahan praktik.
     */
    public function destroy(PracticeSite $practiceSite): RedirectResponse
    {
        try {
            $practiceSite->delete();

            return redirect()
                ->route('admin.dashboard')
                ->with('status', 'Lahan praktik berhasil dihapus.');
        } catch (Throwable $e) {
            report($e);

            return redirect()
                ->route('admin.dashboard')
                ->withErrors(['name' => 'Gagal menghapus data. Silakan coba lagi.']);
        }
    }

    /**
     * Pesan validasi berbahasa Indonesia.
     *
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'name.required' => 'Nama lahan praktik wajib diisi.',
            'study_program.required' => 'Program studi wajib diisi.',
            'facility_type.required' => 'Jenis fasilitas wajib diisi.',
            'city.required' => 'Kota/kabupaten wajib diisi.',
            'quota.required' => 'Kuota wajib diisi.',
            'quota.integer' => 'Kuota harus berupa angka.',
            'quota.min' => 'Kuota tidak boleh kurang dari 0.',
            'period_short.required' => 'Periode singkat wajib diisi.',
            'period_full.required' => 'Periode lengkap wajib diisi.',
            'mou_status.required' => 'Status MoU wajib diisi.',
            'ci_contact.required' => 'Kontak pembimbing lapangan wajib diisi.',
            'address.required' => 'Alamat wajib diisi.',
        ];
    }
}
