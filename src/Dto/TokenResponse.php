<?php

namespace Foutraz\GoCardlessBank\Dto;

final readonly class TokenResponse
{
    public function __construct(
        public string $accessToken,
        public string $refreshToken,
        public int $expiresAt,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        $accessExpires = (int) ($data['access_expires'] ?? 86400);

        return new self(
            (string) ($data['access'] ?? ''),
            (string) ($data['refresh'] ?? ''),
            time() + $accessExpires,
        );
    }
}
