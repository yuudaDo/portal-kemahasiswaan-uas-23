<?php

namespace App\Http\Controllers;

use App\Models\UkmProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Mengelola halaman publik /modul-ukm dan CRUD admin /admin/modul untuk UkmProgram.
 */
class UkmProgramController extends Controller
{
    public function publicIndex(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));

        $query = UkmProgram::query();

        if ($search !== '') {
            $pattern = '%' . mb_strtolower($search, 'UTF-8') . '%';
            $query->where(function ($sub) use ($pattern): void {
                $sub->whereRaw('LOWER(nama_ukm) LIKE ?', [$pattern])
                    ->orWhereRaw('LOWER(kategori) LIKE ?', [$pattern])
                    ->orWhereRaw('LOWER(jadwal_latihan) LIKE ?', [$pattern])
                    ->orWhereRaw('LOWER(lokasi_latihan) LIKE ?', [$pattern])
                    ->orWhereRaw('LOWER(program_unggulan) LIKE ?', [$pattern])
                    ->orWhereRaw('LOWER(COALESCE(prestasi_terbaik, \'\')) LIKE ?', [$pattern]);
            });
        }

        if (in_array($status, ['Buka', 'Tutup'], true)) {
            $query->where('status_rekrutmen', $status);
        }

        $programs = $query->orderBy('nama_ukm')->get();

        return view('modul.public', [
            'programs' => $programs,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function index(Request $request): View
    {
        $programs = UkmProgram::query()
            ->orderByDesc('id')
            ->get();

        return view('admin.modul.index', [
            'programs' => $programs,
            'totalCount' => $programs->count(),
            'openCount' => $programs->where('status_rekrutmen', 'Buka')->count(),
            'closedCount' => $programs->where('status_rekrutmen', 'Tutup')->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.modul.form', [
            'program' => new UkmProgram(['status_rekrutmen' => 'Buka']),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProgram($request);

        UkmProgram::create($validated);

        return redirect()
            ->route('admin.modul.index')
            ->with('success', 'Data program UKM berhasil ditambahkan.');
    }

    public function edit(UkmProgram $modul): View
    {
        return view('admin.modul.form', [
            'program' => $modul,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, UkmProgram $modul): RedirectResponse
    {
        $validated = $this->validateProgram($request);

        $modul->update($validated);

        return redirect()
            ->route('admin.modul.index')
            ->with('success', 'Data program UKM berhasil diperbarui.');
    }

    public function destroy(UkmProgram $modul): RedirectResponse
    {
        $nama = $modul->nama_ukm;
        $modul->delete();

        return redirect()
            ->route('admin.modul.index')
            ->with('success', "Data program \"{$nama}\" berhasil dihapus.");
    }

    /**
     * Validasi input form Create dan Update agar aturan konsisten.
     *
     * @return array<string, mixed>
     */
    private function validateProgram(Request $request): array
    {
        return $request->validate([
            'nama_ukm' => ['required', 'string', 'max:120'],
            'kategori' => ['required', 'string', 'max:60'],
            'jadwal_latihan' => ['required', 'string', 'max:120'],
            'lokasi_latihan' => ['required', 'string', 'max:150'],
            'program_unggulan' => ['required', 'string', 'max:180'],
            'prestasi_terbaik' => ['nullable', 'string'],
            'status_rekrutmen' => ['required', 'in:Buka,Tutup'],
            'kontak_pic' => ['nullable', 'string', 'max:80'],
        ], [
            'nama_ukm.required' => 'Nama UKM wajib diisi.',
            'nama_ukm.max' => 'Nama UKM maksimal 120 karakter.',
            'kategori.required' => 'Kategori UKM wajib diisi.',
            'kategori.max' => 'Kategori maksimal 60 karakter.',
            'jadwal_latihan.required' => 'Jadwal latihan wajib diisi.',
            'jadwal_latihan.max' => 'Jadwal latihan maksimal 120 karakter.',
            'lokasi_latihan.required' => 'Lokasi latihan wajib diisi.',
            'lokasi_latihan.max' => 'Lokasi latihan maksimal 150 karakter.',
            'program_unggulan.required' => 'Program unggulan wajib diisi.',
            'program_unggulan.max' => 'Program unggulan maksimal 180 karakter.',
            'status_rekrutmen.required' => 'Status rekrutmen wajib dipilih.',
            'status_rekrutmen.in' => 'Status rekrutmen harus Buka atau Tutup.',
            'kontak_pic.max' => 'Kontak PIC maksimal 80 karakter.',
        ]);
    }
}
