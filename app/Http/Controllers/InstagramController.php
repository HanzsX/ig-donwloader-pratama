<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Controller;

class InstagramController extends Controller
{
    public function index()
    {
        return view('instagram');
    }

    public function download(Request $request)
    {
        $request->validate([
            'url' => 'required|url'
        ]);

        $api = "https://api.yupra.my.id/api/downloader/Instagram?url=" . urlencode($request->url);

        $response = Http::get($api);

        if (!$response->successful()) {
            return back()->with('error', 'Gagal mengambil data dari API.');
        }

        $data = $response->json();

        if (!isset($data['result']['medias'])) {
            return back()->with('error', 'Media tidak ditemukan.');
        }

        return view('instagram', [
            'medias' => $data['result']['medias'],
            'source' => $data['result']['source'],
        ]);
    }
}
