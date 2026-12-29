<?php
$pelajar = [
    ['nama' => 'Ali', 'markah' => 70],
    ['nama' => 'Mei', 'markah' => 85],
    ['nama' => 'Devi', 'markah' => 91],
];

$jumlah = 0;

foreach ($pelajar as $p) {
    $jumlah += $p['markah'];
}

$purata = $jumlah / count($pelajar);

echo "Purata markah: " . number_format($purata, 2);