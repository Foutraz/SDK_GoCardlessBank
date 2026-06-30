<?php

namespace Foutraz\GoCardlessBank\Dto;

final readonly class Requisition
{
    /** @param array<int, string> $accounts */
    public function __construct(
        public string $id,
        public string $link,
        public string $status,
        public array $accounts,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            (string) ($data['id'] ?? ''),
            (string) ($data['link'] ?? ''),
            (string) ($data['status'] ?? ''),
            (array) ($data['accounts'] ?? []),
        );
    }
}
