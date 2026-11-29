<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Panduan extends Model
{
    use HasFactory;

    public const KATEGORI = [
        'pengajuan_surat' => 'Pengajuan Surat',
        'pengaduan' => 'Pengaduan Warga',
        'kependudukan' => 'Kependudukan',
        'umum' => 'Informasi Umum',
    ];

    protected $table = 'panduans';

    protected $fillable = [
        'judul',
        'slug',
        'kategori',
        'ringkasan',
        'konten',
        'ikon_atau_gambar',
        'file_unduhan',
        'urutan',
        'is_aktif',
    ];

    protected function casts(): array
    {
        return [
            'is_aktif' => 'boolean',
            'urutan' => 'integer',
        ];
    }

    public function getLabelKategoriAttribute(): string
    {
        return self::KATEGORI[$this->kategori] ?? ucfirst(str_replace('_', ' ', (string) $this->kategori));
    }
}
