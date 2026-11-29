<?php

namespace App\Exceptions;

use RuntimeException;

class StokTidakCukupException extends RuntimeException
{
    /**
     * @param  array<int, string>  $daftarPesan
     */
    public function __construct(
        private readonly array $daftarPesan
    ) {
        parent::__construct(implode("\n", $daftarPesan));
    }

    /**
     * @return array<int, string>
     */
    public function daftarPesan(): array
    {
        return $this->daftarPesan;
    }
}
