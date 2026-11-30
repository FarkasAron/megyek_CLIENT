<?php

namespace App\Services;

use App\Exceptions\ApiUnauthenticatedException;
use App\Exceptions\ApiUnavailableException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

/**
 * Vékony kliens a megyek_REST_API-hoz. A Sanctum tokent a sessionből veszi.
 * Hálózati hibára ApiUnavailableException, 401-re (token mellett)
 * ApiUnauthenticatedException a kivétel; minden más státuszt a hívó kezel.
 */
class MegyekApi
{
    public const TOKEN_KEY = 'api_token';

    public function get(string $path, array $query = []): Response
    {
        return $this->send('get', $path, $query);
    }

    public function post(string $path, array $data = []): Response
    {
        return $this->send('post', $path, $data);
    }

    public function put(string $path, array $data = []): Response
    {
        return $this->send('put', $path, $data);
    }

    public function delete(string $path): Response
    {
        return $this->send('delete', $path);
    }

    private function send(string $method, string $path, array $data = []): Response
    {
        $token = session(self::TOKEN_KEY);

        try {
            $response = $this->client($token)->{$method}($path, $data);
        } catch (ConnectionException $e) {
            throw new ApiUnavailableException('Az API nem érhető el.', 0, $e);
        }

        if ($response->status() === 401 && $token) {
            session()->forget([self::TOKEN_KEY, 'api_user']);

            throw new ApiUnauthenticatedException('A munkamenet lejárt.');
        }

        return $response;
    }

    private function client(?string $token): PendingRequest
    {
        $client = Http::api()->timeout(10);

        return $token ? $client->withToken($token) : $client;
    }
}
