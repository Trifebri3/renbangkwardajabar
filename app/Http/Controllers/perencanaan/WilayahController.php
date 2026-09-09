<?php

namespace App\Http\Controllers\perencanaan;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class WilayahController extends Controller
{
    /**
     * Get all Kabupaten / Kota in Jawa Barat (Kode 32).
     */
    public function getKabupaten(): JsonResponse
    {
        $path = base_path('dataalamat/data-indonesia/kabupaten/32.json');

        if (! file_exists($path)) {
            return response()->json([]);
        }

        $content = file_get_contents($path);
        $data = json_decode($content, true) ?: [];

        // Return sorted by name for clean user experience
        usort($data, fn ($a, $b) => strcmp($a['nama'] ?? '', $b['nama'] ?? ''));

        return response()->json($data);
    }

    /**
     * Get all Kecamatan in a given Kabupaten in Jawa Barat (Kode 32xx).
     */
    public function getKecamatan(string $kabupatenId): JsonResponse
    {
        // Enforce Jawa Barat scope only (starts with 32, total 4 digits)
        if (! preg_match('/^32\d{2}$/', $kabupatenId)) {
            return response()->json([]);
        }

        $path = base_path("dataalamat/data-indonesia/kecamatan/{$kabupatenId}.json");

        if (! file_exists($path)) {
            return response()->json([]);
        }

        $content = file_get_contents($path);
        $data = json_decode($content, true) ?: [];

        usort($data, fn ($a, $b) => strcmp($a['nama'] ?? '', $b['nama'] ?? ''));

        return response()->json($data);
    }

    /**
     * Get all Kelurahan / Desa in a given Kecamatan in Jawa Barat (Kode 32xxxx).
     */
    public function getKelurahan(string $kecamatanId): JsonResponse
    {
        // Enforce Jawa Barat scope only (starts with 32, total 6 digits)
        if (! preg_match('/^32\d{4}$/', $kecamatanId)) {
            return response()->json([]);
        }

        $path = base_path("dataalamat/data-indonesia/kelurahan/{$kecamatanId}.json");

        if (! file_exists($path)) {
            return response()->json([]);
        }

        $content = file_get_contents($path);
        $data = json_decode($content, true) ?: [];

        usort($data, fn ($a, $b) => strcmp($a['nama'] ?? '', $b['nama'] ?? ''));

        return response()->json($data);
    }
}
