<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Panduan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PanduanAdminController extends Controller
{
    public const KATEGORI = Panduan::KATEGORI;

    public function index(Request $request)
    {
        $kataKunci = trim((string) $request->query('q', ''));

        $panduans = Panduan::query()
            ->when($kataKunci !== '', function ($q) use ($kataKunci) {
                $q->where(function ($sub) use ($kataKunci) {
                    $sub->where('judul', 'like', "%{$kataKunci}%")
                        ->orWhere('ringkasan', 'like', "%{$kataKunci}%");
                });
            })
            ->orderBy('urutan')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        $sedangDiubah = $request->filled('ubah') ? Panduan::findOrFail($request->query('ubah')) : null;
        $urutanBerikut = ((int) Panduan::max('urutan')) + 1;

        return view('admin.panduan.index', [
            'panduans' => $panduans,
            'sedangDiubah' => $sedangDiubah,
            'kataKunci' => $kataKunci,
            'urutanBerikut' => $urutanBerikut,
            'daftarKategori' => self::KATEGORI,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        $data['slug'] = $this->slugUnik($data['judul']);
        $data['is_aktif'] = $request->boolean('is_aktif');

        if ($request->hasFile('file_unduhan')) {
            $data['file_unduhan'] = $request->file('file_unduhan')->store('panduan', 'public');
        }

        Panduan::create($data);

        return redirect()
            ->route('admin.panduan.index')
            ->with('sukses', 'Panduan layanan berhasil ditambahkan.');
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $panduan = Panduan::findOrFail($id);
        $data = $this->validasi($request);

        if ($panduan->judul !== $data['judul']) {
            $data['slug'] = $this->slugUnik($data['judul'], $panduan->id);
        }

        $data['is_aktif'] = $request->boolean('is_aktif');

        if ($request->hasFile('file_unduhan')) {
            if ($panduan->file_unduhan) {
                Storage::disk('public')->delete($panduan->file_unduhan);
            }
            $data['file_unduhan'] = $request->file('file_unduhan')->store('panduan', 'public');
        } elseif ($request->boolean('hapus_file')) {
            if ($panduan->file_unduhan) {
                Storage::disk('public')->delete($panduan->file_unduhan);
            }
            $data['file_unduhan'] = null;
        }

        $panduan->update($data);

        return redirect()
            ->route('admin.panduan.index')
            ->with('sukses', 'Perubahan panduan layanan berhasil disimpan.');
    }

    public function destroy($id): RedirectResponse
    {
        $panduan = Panduan::findOrFail($id);

        if ($panduan->file_unduhan) {
            Storage::disk('public')->delete($panduan->file_unduhan);
        }

        $panduan->delete();

        return redirect()
            ->route('admin.panduan.index')
            ->with('sukses', 'Panduan layanan berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', Rule::in(array_keys(self::KATEGORI))],
            'urutan' => ['required', 'integer', 'min:0', 'max:999'],
            'ringkasan' => ['nullable', 'string', 'max:500'],
            'konten' => ['required', 'string'],
            'file_unduhan' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
        ], [
            'required' => ':attribute wajib diisi.',
            'max.string' => ':attribute maksimal :max karakter.',
            'max.file' => 'Ukuran :attribute maksimal 5 MB.',
            'integer' => ':attribute harus berupa angka bulat.',
            'in' => ':attribute yang dipilih tidak valid.',
            'mimes' => ':attribute harus berformat PDF, DOC, DOCX, JPG, JPEG, atau PNG.',
        ], [
            'judul' => 'Judul panduan',
            'kategori' => 'Kategori',
            'urutan' => 'Urutan tampil',
            'ringkasan' => 'Ringkasan',
            'konten' => 'Isi panduan',
            'file_unduhan' => 'Lampiran unduhan',
        ]);

        unset($data['file_unduhan']);

        return $data;
    }

    private function slugUnik(string $judul, ?int $abaikanId = null): string
    {
        $dasar = Str::slug(Str::limit($judul, 120, '')) ?: 'panduan';
        $slug = $dasar;
        $urutan = 2;

        while (Panduan::where('slug', $slug)
            ->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId))
            ->exists()) {
            $slug = $dasar.'-'.$urutan++;
        }

        return $slug;
    }
}
