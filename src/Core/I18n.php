<?php
declare(strict_types=1);

namespace App\Core;

final class I18n
{
    private string $lang;
    private array $messages = [];

    public function __construct(string $i18nDir, string $lang = 'ar')
    {
        $this->lang = in_array($lang, ['ar', 'en'], true) ? $lang : 'ar';
        $file = rtrim($i18nDir, '/\\') . DIRECTORY_SEPARATOR . $this->lang . '.json';
        if (is_file($file)) {
            $decoded = json_decode((string) file_get_contents($file), true);
            if (is_array($decoded)) {
                $this->messages = $decoded;
            }
        }
    }

    public function lang(): string
    {
        return $this->lang;
    }

    public function dir(): string
    {
        return $this->lang === 'ar' ? 'rtl' : 'ltr';
    }

    public function all(): array
    {
        return $this->messages;
    }

    public function t(string $key, array $vars = []): string
    {
        $parts = explode('.', $key);
        $cur = $this->messages;
        foreach ($parts as $p) {
            if (!is_array($cur) || !array_key_exists($p, $cur)) {
                return $key;
            }
            $cur = $cur[$p];
        }
        if (!is_scalar($cur)) {
            return $key;
        }
        $str = (string) $cur;
        foreach ($vars as $k => $v) {
            $str = str_replace('{' . $k . '}', (string) $v, $str);
        }
        return $str;
    }
}
