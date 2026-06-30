<?php

namespace Foutraz\GoCardlessBank;

use Foutraz\GoCardlessBank\Actions\ManagesAccounts;
use Foutraz\GoCardlessBank\Actions\ManagesAuthentication;
use Foutraz\GoCardlessBank\Actions\ManagesRequisitions;
use Foutraz\GoCardlessBank\Concerns\MakesHttpRequests;
use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;

class GoCardlessManager
{
    use MakesHttpRequests;

    public function __construct(
        public string $endpoint,
        public string $secretId,
        public string $secretKey,
        public string $redirectUri,
        public ?ClientInterface $client = null,
    ) {
        $this->client ??= new Client([
            'http_errors' => false,
            'base_uri' => rtrim($this->endpoint, '/').'/',
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ],
        ]);
    }

    public function setToken(string $token): static
    {
        $this->client = new Client([
            'http_errors' => false,
            'base_uri' => rtrim($this->endpoint, '/').'/',
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer '.$token,
            ],
        ]);

        return $this;
    }

    public function auth(): ManagesAuthentication
    {
        return new ManagesAuthentication($this->endpoint, $this->secretId, $this->secretKey, $this->redirectUri, $this->client);
    }

    public function requisitions(): ManagesRequisitions
    {
        return new ManagesRequisitions($this->endpoint, $this->secretId, $this->secretKey, $this->redirectUri, $this->client);
    }

    public function accounts(): ManagesAccounts
    {
        return new ManagesAccounts($this->endpoint, $this->secretId, $this->secretKey, $this->redirectUri, $this->client);
    }
}
