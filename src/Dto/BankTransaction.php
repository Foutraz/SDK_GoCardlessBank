<?php

namespace Foutraz\GoCardlessBank\Dto;

use DateTimeImmutable;

final readonly class BankTransaction
{
    public function __construct(
        public string $externalId,
        public float $amount,
        public string $currency,
        public DateTimeImmutable $bookedAt,
        public string $description,
        public string $counterparty,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        $transactionAmount = $data['transactionAmount'] ?? [];
        $counterparty = (string) ($data['creditorName'] ?? $data['debtorName'] ?? '');

        return new self(
            (string) ($data['transactionId'] ?? ''),
            (float) ($transactionAmount['amount'] ?? 0),
            (string) ($transactionAmount['currency'] ?? ''),
            new DateTimeImmutable((string) ($data['bookingDate'] ?? 'now')),
            (string) ($data['remittanceInformationUnstructured'] ?? ''),
            $counterparty,
        );
    }
}
