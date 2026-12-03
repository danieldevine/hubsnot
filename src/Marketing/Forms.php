<?php

namespace Coderjerk\Hubsnot\Marketing;

use Coderjerk\Hubsnot\ApiBase;
use GuzzleHttp\Exception\GuzzleException;

class Forms extends ApiBase
{

    protected string $endpoint = 'forms';

    protected string $section = 'marketing';

    public array $credentials;


    public function __construct(array $credentials)
    {
        $this->credentials = $credentials;
    }

    /**
     * Retrieves 20 forms from HubSpot
     *
     * @param array|null $params
     *
     * @return object
     * @throws GuzzleException
     */
    public function getForms(?array $params = null): object
    {
        return $this->get(
            $this->credentials,
            $this->endpoint,
            $this->section,
            $params
        );
    }
}
