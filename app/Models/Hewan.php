<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hewan extends Model
{
    protected $table = 'hewans';

    protected $fillable = [
        'slug', 'urutan', 'nama', 'nama_latin', 'tagline', 'gambar',
        'ciri_fisik', 'habitat', 'makanan', 'peran', 'fakta',
    ];

    protected $hidden = ['created_at', 'updated_at'];

    protected $appends = ['gambar_url'];

    public function getGambarUrlAttribute(): string
    {
        if ($this->gambar === '') {
            return '';
        }

        $path = str_starts_with($this->gambar, 'uploads/') ? $this->gambar : 'images/' . $this->gambar;

        return rtrim(config('app.url'), '/') . '/' . $path;
    }
}