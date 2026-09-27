<?php

declare(strict_types=1);

class Transaction
{
    public function __construct(
        private string $id,
        private string $type,
        private float $amount
    ) {
    }

    public function process(float $balance): float
    {
        return match ($this->type) {
            'deposit' => $balance + $this->amount,

            'withdraw' => $balance >= $this->amount
                ? $balance - $this->amount
                : throw new RuntimeException('Saldo tidak mencukupi untuk melakukan penarikan.'),

            default => throw new InvalidArgumentException('Jenis transaksi tidak valid.')
        };
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }
}