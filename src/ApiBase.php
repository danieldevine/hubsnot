<?php

namespace Coderjerk\Hubsnot;

use Coderjerk\Hubsnot\Request;
use GuzzleHttp\Exception\GuzzleException;

class ApiBase
{

    /**
     * @param array  $credentials
     * @param string $http_method
     * @param mixed  $options
     *
     * @return object|null
     * @throws GuzzleException
     */
    private function go(array $credentials, string $http_method, mixed $options): object | null
    {
        $request = new Request($credentials);
        return $request->authorisedRequest($http_method, ...$options);
    }

    /**
     * @param array $credentials
     * @param       ...$options
     *
     * @return object|null
     * @throws GuzzleException
     */
    protected function get(array $credentials, ...$options): object | null
    {
        return $this->go($credentials, 'GET', $options);
    }

    /**
     * @param $credentials
     * @param ...$options
     *
     * @return object|null
     * @throws GuzzleException
     */
    protected function post($credentials, ...$options): object | null
    {
        return $this->go($credentials, 'POST', $options);
    }

    /**
     * @param $credentials
     * @param ...$options
     *
     * @return object|null
     * @throws GuzzleException
     */
    protected function put($credentials, ...$options): object | null
    {
        return $this->go($credentials, 'PUT', $options);
    }

    /**
     * @param $credentials
     * @param ...$options
     *
     * @return object|null
     * @throws GuzzleException
     */
    protected function delete($credentials, ...$options): object | null
    {
        return $this->go($credentials, 'DELETE', $options);
    }
}
