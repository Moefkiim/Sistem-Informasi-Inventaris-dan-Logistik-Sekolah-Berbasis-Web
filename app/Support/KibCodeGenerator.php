<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class KibCodeGenerator
{
    /**
     * Selesaikan nilai kode_barang dan nomor_register:
     * bila kosong, di-generate otomatis namun tetap menghormati input manual.
     *
     * @return array{kode_barang: string, nomor_register: string}
     */
    public static function resolveCodes(string $table, string $prefix, ?string $kodeBarang, ?string $nomorRegister): array
    {
        $resolvedKode = trim((string) $kodeBarang);
        if ($resolvedKode === '') {
            $resolvedKode = self::generateKodeBarang($table, $prefix);
        }

        $resolvedRegister = trim((string) $nomorRegister);
        if ($resolvedRegister === '') {
            $resolvedRegister = self::generateNomorRegister($table, $resolvedKode);
        }

        return [
            'kode_barang' => $resolvedKode,
            'nomor_register' => $resolvedRegister,
        ];
    }

    public static function generateKodeBarang(string $table, string $prefix): string
    {
        $pattern = '/^'.preg_quote($prefix, '/').'-(\d+)$/';
        $existing = DB::table($table)
            ->where('kode_barang', 'like', $prefix.'-%')
            ->pluck('kode_barang');

        $max = 0;
        foreach ($existing as $code) {
            if (preg_match($pattern, (string) $code, $matches)) {
                $max = max($max, (int) $matches[1]);
            }
        }

        return sprintf('%s-%04d', $prefix, $max + 1);
    }

    public static function generateNomorRegister(string $table, string $kodeBarang): string
    {
        $existing = DB::table($table)
            ->where('kode_barang', $kodeBarang)
            ->pluck('nomor_register');

        $max = 0;
        foreach ($existing as $register) {
            if (preg_match('/^(\d+)$/', trim((string) $register), $matches)) {
                $max = max($max, (int) $matches[1]);
            }
        }

        return sprintf('%04d', $max + 1);
    }
}
