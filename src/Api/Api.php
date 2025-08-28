<?php


namespace Dnd\Api;

class Api
{
    const string PREFIX = '/api/v1';

    protected array $methods = [
        'POST' => [],
        'GET' => []
    ];

    protected array $endpoints = [];

    public function __construct()
    {
    }

    public function init(): void
    {
        $this->endpoints = [
            Equipment::ENDPOINT => new Equipment()
        ];
    }


    public function getApiCallData(array $server): array
    {
        if (!str_starts_with($server['REQUEST_URI'], static::PREFIX)) {
            return [];
        }

        $endpoint = substr($server['REQUEST_URI'], strlen(static::PREFIX) + 1);
        $endpoint = substr($endpoint, 0, strpos($endpoint, '/'));

        if (empty($this->endpoints[$endpoint])) {
            return [];
        }

        return [
            'method' => $server['REQUEST_METHOD'],
            'endpoint' => $this->endpoints[$endpoint],
            'args' => $_REQUEST
        ];
    }

    public function call(string $method, string $endpoint, array $args)
    {
        try {
            if (!array_key_exists($method, $this->methods)) {
                $this->do404();
            }

            if (!in_array($endpoint, $this->methods[$method])) {
                $this->do404();
            }

            if (!is_callable($this?->$endpoint ?? null)) {
                $this->do404();
            }

            return ($this->$endpoint)(...$args);
        } catch (\Dnd\Core\PublicException $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => 'something went wrong'
            ];
        }
    }

    public function doSuccess(array $args): array
    {
        return [
            'result' => 'ok'
        ] + $args ? ['data' => $args] : [];
    }

    public function do404(): array
    {
        throw new \RuntimeException('not found', 404);
    }
}