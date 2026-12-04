<?php
declare(strict_types=1);

namespace App\Core;

final class Response
{
    private int $status;
    private string $body;
    private array $headers;
    private array $cookies = [];

    public function __construct(string $body = '', int $status = 200, array $headers = [])
    {
        $this->body = $body;
        $this->status = $status;
        $this->headers = $headers;
    }

    public static function html(string $html, int $status = 200, bool $noStore = false): self
    {
        $headers = ['Content-Type' => 'text/html; charset=UTF-8'];
        if ($noStore) {
            $headers['Cache-Control'] = 'no-store, no-cache, must-revalidate, max-age=0';
        }
        return new self($html, $status, $headers);
    }

    public static function json(array $payload, int $status = 200): self
    {
        return new self(
            (string) json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            $status,
            [
                'Content-Type'  => 'application/json; charset=UTF-8',
                'Cache-Control' => 'no-store, no-cache, must-revalidate',
            ]
        );
    }

    public static function download(string $content, string $filename, string $contentType = 'application/json; charset=UTF-8'): self
    {
        $safeName = preg_replace('/[^a-zA-Z0-9._\-]/', '_', $filename) ?: 'export.json';
        return new self($content, 200, [
            'Content-Type'        => $contentType,
            'Content-Disposition' => 'attachment; filename="' . $safeName . '"',
            'Cache-Control'       => 'no-store',
        ]);
    }

    public static function redirect(string $location, int $status = 302): self
    {
        return new self('', $status, ['Location' => $location]);
    }

    public function withHeader(string $name, string $value): self
    {
        $clone = clone $this;
        $clone->headers[$name] = $value;
        return $clone;
    }

    public function withCookie(string $name, string $value, int $expires = 0, string $path = '/'): self
    {
        $clone = clone $this;
        $clone->cookies[] = [
            'name'    => $name,
            'value'   => $value,
            'expires' => $expires,
            'path'    => $path,
        ];
        return $clone;
    }

    public function getStatus(): int
    {
        return $this->status;
    }

    public function getBody(): string
    {
        return $this->body;
    }

    public function send(): void
    {
        if (!headers_sent()) {
            http_response_code($this->status);
            foreach ($this->headers as $k => $v) {
                header($k . ': ' . $v);
            }
            foreach ($this->cookies as $c) {
                setcookie($c['name'], $c['value'], [
                    'expires'  => $c['expires'],
                    'path'     => $c['path'],
                    'httponly' => false,
                    'samesite' => 'Lax',
                ]);
            }
        }
        echo $this->body;
    }
}
