<?php

namespace Foutraz\GoCardlessBank\Dto;

final readonly class BankBalance
{
    public function __construct(
        public float $amount,
        public string $currency,
        public string $type,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        $balanceAmount = $data['balanceAmount'] ?? [];

        return new self(
            (float) ($balanceAmount['amount'] ?? 0),
            (string) ($balanceAmount['currency'] ?? ''),
            (string) ($data['balanceType'] ?? ''),
        );
    }
}
