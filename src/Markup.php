<?php declare(strict_types=1);

namespace Plandalf\Checkout;

final class Markup
{
    public const HOST = 'admin.plandalf.dev';
    public const HOST_ERROR = 'Enter a valid Plandalf host such as admin.plandalf.dev, without a protocol, port or path.';

    public static function validHost(mixed $host): bool
    {
        return is_string($host) && strlen($host) <= 253
            && preg_match('/\A(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+plandalf\.dev\z/i', $host) === 1;
    }

    public static function slug(mixed $value): string
    {
        $value = is_string($value) ? trim($value) : '';
        if (filter_var($value, FILTER_VALIDATE_URL) && preg_match('~^https?://~i', $value)) {
            $path = rtrim((string) parse_url($value, PHP_URL_PATH), '/');
            $value = substr($path, strrpos($path, '/') + 1);
        }

        return preg_match('/\A[a-zA-Z0-9_-]+\z/', $value) ? $value : '';
    }

    /**
     * @return array<string,string>
     */
    public static function fields(mixed $config, mixed $defaultMode): array
    {
        $values = [];
        foreach (is_array($config) ? $config : [] as $key => $field) {
            if (is_array($field) && ($field['source'] ?? '') === 'static' && is_string($field['value'] ?? null)) {
                $values[$key] = trim($field['value']);
            }
        }
        $slug = self::slug($values['slug'] ?? '');
        if ($slug === '') {
            return [];
        }
        $frame = $values['frame'] ?? '';
        $mode = $values['mode'] ?? '';
        $align = $values['align'] ?? '';

        return [
            'slug' => $slug,
            'label' => ($values['label'] ?? '') ?: 'Buy now',
            'mode' => in_array($mode, ['test', 'live'], true) ? $mode : ($defaultMode === 'test' ? 'test' : 'live'),
            'open' => in_array($frame, ['modal', 'slideout', 'bottom', 'fullscreen'], true) ? $frame : 'modal',
            'show' => in_array($frame, ['inline', 'bar', 'banner'], true) ? $frame : 'inline',
            'align' => in_array($align, ['start', 'center', 'end'], true) ? $align : 'center',
            'timer' => self::slug($values['timer'] ?? ''),
            'size' => $values['size'] ?? '',
        ];
    }
}
