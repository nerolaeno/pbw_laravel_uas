<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    protected $fillable = [
        'judul',
        'kategori',
        'informasi',
        'gambar',
        'gambar_lainnya',
        'author',
        'tanggal_terbit',
    ];

    protected $casts = [
        'gambar_lainnya' => 'array',
    ];

    public function getSemuaGambarAttribute(): array
    {
        $images = [];

        if ($this->gambar) {
            $images[] = $this->gambar;
        }

        foreach ($this->gambar_lainnya ?? [] as $image) {
            if ($image && !in_array($image, $images, true)) {
                $images[] = $image;
            }
        }

        return $images;
    }
}
