<?php

declare(strict_types=1);

require_once __DIR__ . '/prosedural.php';
require_once __DIR__ . '/Buku.php';

echo "\n=== VERSI OOP ===\n";

$koleksiBuku = [
    new Buku('Laskar Pelangi', 'Andrea Hirata', 2005),
    new Buku('Bumi Manusia', 'Pramoedya Ananta Toer', 1980),
    new Buku('Negeri 5 Menara', 'Ahmad Fuadi', 2009),
];

foreach ($koleksiBuku as $item) {
    echo $item->info() . " - Penulis: {$item->penulis}\n";
}
