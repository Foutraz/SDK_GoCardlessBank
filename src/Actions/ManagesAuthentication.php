<?php

namespace Foutraz\GoCardlessBank\Actions;

use Foutraz\GoCardlessBank\Dto\TokenResponse;
use Foutraz\GoCardlessBank\Exceptions\ActionFailed;
use Foutraz\GoCardlessBank\Exceptions\InvalidData;
use Foutraz\GoCardlessBank\Exceptions\ResourceNotFound;
use Foutraz\GoCardlessBank\Exceptions\TooManyRequestsException;
use Foutraz\GoCardlessBank\Exceptions\Unauthorized;
use Foutraz\GoCardlessBank\GoCardlessManager;
use GuzzleHttp\Exception\GuzzleException;

class ManagesAuthentication extends GoCardlessManager
{
    /**
     * @throws ActionFailed
     * @throws GuzzleException
     * @throws InvalidData
     * @throws ResourceNotFound
     * @throws TooManyRequestsException
     * @throws Unauthorized
     */
    public function newToken(): TokenResponse
    {
        return TokenResponse::fromArray($this->post('api/v2/token/new/', [
            'secret_id' => $this->secretId,
            'secret_key' => $this->secretKey,
        ]));
    }

    /**
     * @throws ActionFailed
     * @throws GuzzleException
     * @throws InvalidData
     * @throws ResourceNotFound
     * @throws TooManyRequestsException
     * @throws Unauthorized
     */
    public function refreshToken(string $refresh): TokenResponse
    {
        return TokenResponse::fromArray($this->post('api/v2/token/refresh/', [
            'refresh' => $refresh,
        ]));
    }
}
