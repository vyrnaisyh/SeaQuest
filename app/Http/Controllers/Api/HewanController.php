<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Hewan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class HewanController extends Controller
{
    public function index()
    {
        return response()->json(['data' => Hewan::orderBy('urutan')->get()]);
    }

    public function show(string $slug)
    {
        return response()->json(Hewan::where('slug', $slug)->firstOrFail());
    }

    public function store(Request $request)
    {
        $this->cekKey($request);

        $data = $request->validate($this->rules(true) + [
            'slug' => 'required|alpha_dash|max:100|unique:hewans,slug',
        ]);
        $data['urutan'] = (int) Hewan::max('urutan') + 1;
        $data['gambar'] = '';

        return response()->json(Hewan::create($data), 201);
    }

    public function update(Request $request, string $slug)
    {
        $this->cekKey($request);

        $hewan = Hewan::where('slug', $slug)->firstOrFail();
        $hewan->update($request->validate($this->rules($request->isMethod('put'))));

        return response()->json($hewan);
    }

    public function destroy(Request $request, string $slug)
    {
        $this->cekKey($request);

        $hewan = Hewan::where('slug', $slug)->firstOrFail();
        if (str_starts_with($hewan->gambar, 'uploads/')) {
            File::delete(public_path($hewan->gambar));
        }
        $hewan->delete();

        return response()->json(['message' => "$slug dihapus"]);
    }

    public function gambar(Request $request, string $slug)
    {
        $this->cekKey($request);
        $request->validate(['gambar' => 'required|image|mimes:png,jpg,jpeg|max:2048']);

        $hewan = Hewan::where('slug', $slug)->firstOrFail();
        $lama = $hewan->gambar;

        $file = $request->file('gambar');
        $nama = $slug . '-' . time() . '.' . $file->extension();
        $file->move(public_path('uploads'), $nama);
        $hewan->update(['gambar' => 'uploads/' . $nama]);

        if (str_starts_with($lama, 'uploads/')) {
            File::delete(public_path($lama));
        }

        return response()->json($hewan);
    }

    private function rules(bool $wajib): array
    {
        $awal = $wajib ? 'required' : 'sometimes|required';
        $rules = [];
        foreach (['nama', 'nama_latin', 'tagline'] as $field) {
            $rules[$field] = "$awal|string|max:255";
        }
        foreach (['ciri_fisik', 'habitat', 'makanan', 'peran', 'fakta'] as $field) {
            $rules[$field] = "$awal|string|max:2000";
        }

        return $rules;
    }

    private function cekKey(Request $request): void
    {
        $key = (string) config('seaquest.api_key');

        abort_if(
            $key === '' || ! hash_equals($key, (string) $request->header('X-API-KEY')),
            401,
            'API key salah'
        );
    }
}