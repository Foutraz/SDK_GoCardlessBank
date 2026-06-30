<?php

namespace Foutraz\GoCardlessBank\Actions;

use Foutraz\GoCardlessBank\Dto\BankBalance;
use Foutraz\GoCardlessBank\Dto\BankTransaction;
use Foutraz\GoCardlessBank\Exceptions\ActionFailed;
use Foutraz\GoCardlessBank\Exceptions\InvalidData;
use Foutraz\GoCardlessBank\Exceptions\ResourceNotFound;
use Foutraz\GoCardlessBank\Exceptions\TooManyRequestsException;
use Foutraz\GoCardlessBank\Exceptions\Unauthorized;
use Foutraz\GoCardlessBank\GoCardlessManager;
use GuzzleHttp\Exception\GuzzleException;

class ManagesAccounts extends GoCardlessManager
{
    /**
     * @return array<int, BankBalance>
     *
     * @throws ActionFailed
     * @throws GuzzleException
     * @throws InvalidData
     * @throws ResourceNotFound
     * @throws TooManyRequestsException
     * @throws Unauthorized
     */
    public function balances(string $accountId): array
    {
        $response = $this->get('api/v2/accounts/'.$accountId.'/balances/');

        return array_map(
            static fn (array $balance) => BankBalance::fromArray($balance),
            $response['balances'] ?? []
        );
    }

    /**
     * @return array<int, BankTransaction>
     *
     * @throws ActionFailed
     * @throws GuzzleException
     * @throws InvalidData
     * @throws ResourceNotFound
     * @throws TooManyRequestsException
     * @throws Unauthorized
     */
    public function transactions(string $accountId, ?string $from = null, ?string $to = null): array
    {
        $query = [];

        if ($from !== null) {
            $query['date_from'] = $from;
        }

        if ($to !== null) {
            $query['date_to'] = $to;
        }

        $response = $this->get('api/v2/accounts/'.$accountId.'/transactions/', $query);

        $booked = $response['transactions']['booked'] ?? [];

        return array_map(
            static fn (array $tx) => BankTransaction::fromArray($tx),
            $booked
        );
    }

    /**
     * @return array<string, mixed>
     *
     * @throws ActionFailed
     * @throws GuzzleException
     * @throws InvalidData
     * @throws ResourceNotFound
     * @throws TooManyRequestsException
     * @throws Unauthorized
     */
    public function details(string $accountId): array
    {
        $response = $this->get('api/v2/accounts/'.$accountId.'/details/');

        return $response['account'] ?? [];
    }
}
