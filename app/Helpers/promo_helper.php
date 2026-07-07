<?php

if (!function_exists('hitung_biaya_jasa')) {
    /**
     * Aturan 1: Biaya Jasa (Service Fee)
     * Total Harga <= 10.000.000 -> Tarif 1%
     * Total Harga > 10.000.000 -> Tarif 2%
     */
    function hitung_biaya_jasa($total_harga) {
        if ($total_harga <= 10000000) {
            return $total_harga * 0.01;
        } else {
            return $total_harga * 0.02;
        }
    }
}

if (!function_exists('hitung_diskon_voucher')) {
    /**
     * Aturan 2: Voucher Promo Berdasarkan Kode
     * PROMO2025  -> Diskon 10%
     * PROMO2026  -> Diskon 15%
     * AKHIRTAHUN -> Diskon 25%
     */
    function hitung_diskon_voucher($total_harga, $voucher_code) {
        $code = strtoupper(trim($voucher_code));
        
        switch ($code) {
            case 'PROMO2025':
                return $total_harga * 0.10;
            case 'PROMO2026':
                return $total_harga * 0.15;
            case 'AKHIRTAHUN':
                return $total_harga * 0.25;
            default:
                return 0; // Kode salah atau kosong, diskon Rp 0
        }
    }
}

if (!function_exists('hitung_free_mouse')) {
    /**
     * Aturan 3: Free Mouse (Hadiah Langsung)
     * Jika Total Harga >= 15.000.000 -> Dapat potongan senilai mouse Rp 150.000
     */
    function hitung_free_mouse($total_harga) {
        if ($total_harga >= 15000000) {
            return 150000;
        }
        return 0;
    }
}