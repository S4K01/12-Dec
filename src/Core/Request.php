<?php
declare(strict_types=1);

namespace App\Core;

final class Request
{
    private string $basePath;
    private array $query;
    private array $post;
    private array $cookies;
    private array $server;
    private array $files;
    private ?array $jsonBody = null;

    public function __construct(string $basePath = '', ?array $server = null, ?array $query = null, ?array $post = null)
    {
        $this->basePath = rtrim($basePath, '/');
        $this->query = $query ?? $_GET;
        $this->post = $post ?? $_POST;
        $this->cookies = $_COOKIE;
        $this->server = $server ?? $_SERVER;
        $this->files = $_FILES;
    }

    public function method(): string
    {
        return strtoupper((string) ($this->server['REQUEST_METHOD'] ?? 'GET'));
    }

    public function path(): string
    {
        $uri = (string) ($this->server['REQUEST_URI'] ?? '/');
        $path = (string) (parse_url($uri, PHP_URL_PATH) ?: '/');
        if ($this->basePath !== '' && str_starts_with($path, $this->basePath)) {
            $path = substr($path, strlen($this->basePath)) ?: '/';
        }
        $normalized = '/' . ltrim($path, '/');
        return $normalized !== '/' ? rtrim($normalized, '/') : '/';
    }

    public function query(string $key, mixed $default = null): mixed
    {
        return $this->query[$key] ?? $default;
    }

    public function cookie(string $key, mixed $default = null): mixed
    {
        return $this->cookies[$key] ?? $default;
    }

    public function header(string $name, string $default = ''): string
    {
        $key = 'HTTP_' . strtoupper(str_replace('-', '_', $name));
        return (string) ($this->server[$key] ?? $default);
    }

    public function userAgent(): string
    {
        return substr((string) ($this->server['HTTP_USER_AGENT'] ?? ''), 0, 255);
    }

    public function isJsonExpected(): bool
    {
        return str_starts_with($this->path(), '/api/')
            || str_contains(strtolower($this->header('Accept')), 'application/json')
            || str_contains(strtolower((string) ($this->server['CONTENT_TYPE'] ?? '')), 'application/json');
    }

    public function json(): array
    {
        if ($this->jsonBody !== null) {
            return $this->jsonBody;
        }
        $raw = (string) file_get_contents('php://input');
        $decoded = json_decode($raw, true);
        $this->jsonBody = is_array($decoded) ? $decoded : [];
        return $this->jsonBody;
    }

    public function input(string $key, mixed $default = null): mixed
    {
        $json = $this->json();
        if (array_key_exists($key, $json)) {
            return $json[$key];
        }
        if (array_key_exists($key, $this->post)) {
            return $this->post[$key];
        }
        return $this->query[$key] ?? $default;
    }

    public function allInput(): array
    {
        return array_merge($this->query, $this->post, $this->json());
    }

    public function file(string $key): ?array
    {
        return isset($this->files[$key]) && is_array($this->files[$key]) ? $this->files[$key] : null;
    }
}
