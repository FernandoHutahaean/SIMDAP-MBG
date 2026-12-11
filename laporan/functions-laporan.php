<?php

if (!function_exists('tanggalIndonesia')) {
    function tanggalIndonesia($tanggal, $pakaiJam = false)
    {
        if (empty($tanggal)) {
            return '-';
        }

        $bulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        $timestamp = strtotime($tanggal);

        if (!$timestamp) {
            return '-';
        }

        $hari = date('d', $timestamp);
        $bulanAngka = (int) date('m', $timestamp);
        $tahun = date('Y', $timestamp);

        $hasil = $hari . ' ' . $bulan[$bulanAngka] . ' ' . $tahun;

        if ($pakaiJam) {
            $hasil .= ' ' . date('H:i', $timestamp) . ' WIB';
        }

        return $hasil;
    }
}
?>
