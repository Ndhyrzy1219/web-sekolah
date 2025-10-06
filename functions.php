<?php
// functions.php
// File ini berisi fungsi-fungsi umum untuk website

// Jika nanti sudah terhubung ke database, bisa ganti fungsi ini dengan query.
function getStatistikSekolah() {
    return [
        'siswa' => 1500,
        'pendidik' => 120,
        'keahlian' => 5,
        'rombel' => 32
    ];
}

// Data grafik jumlah siswa per tahun
function getDataSiswaPerTahun() {
    return [
        'labels' => ['2022', '2023', '2024'],
        'data' => [1250, 1400, 1500]
    ];
}
?>
