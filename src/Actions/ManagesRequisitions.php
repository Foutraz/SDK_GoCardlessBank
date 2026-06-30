<?php

namespace Foutraz\GoCardlessBank\Actions;

use Foutraz\GoCardlessBank\Dto\Requisition;
use Foutraz\GoCardlessBank\Exceptions\ActionFailed;
use Foutraz\GoCardlessBank\Exceptions\InvalidData;
use Foutraz\GoCardlessBank\Exceptions\ResourceNotFound;
use Foutraz\GoCardlessBank\Exceptions\TooManyRequestsException;
use Foutraz\GoCardlessBank\Exceptions\Unauthorized;
use Foutraz\GoCardlessBank\GoCardlessManager;
use GuzzleHttp\Exception\GuzzleException;

class ManagesRequisitions extends GoCardlessManager
{
    /**
     * @param  array<string, mixed>  $opts
     * @return array<string, mixed>
     *
     * @throws ActionFailed
     * @throws GuzzleException
     * @throws InvalidData
     * @throws ResourceNotFound
     * @throws TooManyRequestsException
     * @throws Unauthorized
     */
    public function createAgreement(array $opts = []): array
    {
        return $this->post('api/v2/agreements/enduser/', $opts);
    }

    /**
     * @throws ActionFailed
     * @throws GuzzleException
     * @throws InvalidData
     * @throws ResourceNotFound
     * @throws TooManyRequestsException
     * @throws Unauthorized
     */
    public function createRequisition(string $institutionId, string $redirect, ?string $agreementId = null): Requisition
    {
        $payload = [
            'institution_id' => $institutionId,
            'redirect' => $redirect,
        ];

        if ($agreementId !== null) {
            $payload['agreement'] = $agreementId;
        }

        return Requisition::fromArray($this->post('api/v2/requisitions/', $payload));
    }

    /**
     * @throws ActionFailed
     * @throws GuzzleException
     * @throws InvalidData
     * @throws ResourceNotFound
     * @throws TooManyRequestsException
     * @throws Unauthorized
     */
    public function getRequisition(string $id): Requisition
    {
        return Requisition::fromArray($this->request('GET', 'api/v2/requisitions/'.$id.'/'));
    }
}
