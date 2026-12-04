<?php
declare(strict_types=1);

namespace App\Core;

final class View
{
    private string $viewsDir;
    private array $appConfig;
    private I18n $i18n;
    private array $branding;
    private array $themes;

    public function __construct(string $viewsDir, array $appConfig, I18n $i18n, array $branding = [], array $themes = [])
    {
        $this->viewsDir = rtrim($viewsDir, '/\\');
        $this->appConfig = $appConfig;
        $this->i18n = $i18n;
        $this->branding = $branding;
        $this->themes = $themes;
    }

    public function withBranding(array $branding): self
    {
        $clone = clone $this;
        $clone->branding = $branding;
        return $clone;
    }

    public function render(string $template, array $data = [], ?string $layout = null): string
    {
        $shared = $this->sharedHelpers();
        $vars = array_merge($shared, $data, ['view' => $this]);
        $content = $this->renderFile($this->viewsDir . '/' . ltrim($template, '/') . '.php', $vars);

        if ($layout !== null) {
            $layoutVars = array_merge($vars, ['content' => $content]);
            return $this->renderFile($this->viewsDir . '/layouts/' . $layout . '.php', $layoutVars);
        }
        return $content;
    }

    public function partial(string $template, array $data = []): string
    {
        $vars = array_merge($this->sharedHelpers(), $data, ['view' => $this]);
        return $this->renderFile($this->viewsDir . '/' . ltrim($template, '/') . '.php', $vars);
    }

    private function sharedHelpers(): array
    {
        $base = rtrim((string) ($this->appConfig['base_path'] ?? ''), '/');
        $i18n = $this->i18n;

        $e = static fn(mixed $v): string => htmlspecialchars((string) ($v ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $t = static fn(string $k, array $vars = []): string => $i18n->t($k, $vars);
        $url = static function (string $path = '/') use ($base): string {
            if ($path === '' || $path === '/') {
                return $base !== '' ? $base . '/' : '/';
            }
            if (preg_match('#^(https?:)?//#i', $path) === 1 || str_starts_with($path, '#') || str_starts_with($path, 'data:')) {
                return $path;
            }
            return $base . '/' . ltrim($path, '/');
        };
        $asset = static fn(string $rel): string => $url('/assets/' . ltrim($rel, '/'));
        $icon = static function (string $id, int $size = 18) use ($asset, $e): string {
            $href = $e($asset('icons/sprite.svg')) . '#' . $e($id);
            return '<svg class="svg-ico" width="' . $size . '" height="' . $size . '" aria-hidden="true"><use href="' . $href . '"></use></svg>';
        };
        $crest = static fn(string $mark = '12/DEC', string $year = '2026', int $size = 84): string => SvgCrestRenderer::ceremonialSeal($mark, $year, $size);

        return [
            'app'      => $this->appConfig,
            'lang'     => $i18n->lang(),
            'dir'      => $i18n->dir(),
            'branding' => $this->branding,
            'themes'   => $this->themes,
            'e'        => $e,
            't'        => $t,
            'url'      => $url,
            'asset'    => $asset,
            'icon'     => $icon,
            'crest'    => $crest,
        ];
    }

    private function renderFile(string $filePath, array $vars): string
    {
        if (!is_file($filePath)) {
            return '<!-- Missing template: ' . htmlspecialchars($filePath, ENT_QUOTES, 'UTF-8') . ' -->';
        }
        extract($vars, EXTR_SKIP);
        ob_start();
        include $filePath;
        return (string) ob_get_clean();
    }
}
