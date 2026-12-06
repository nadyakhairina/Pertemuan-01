<?php

declare(strict_types=1);

class Buku
{
    public function __construct(
        public string $judul,
        public string $penulis,
        public int $tahun
    ) {}

    public function info(): string
    {
        return "{$this->judul} ({$this->tahun})";
    }
}
