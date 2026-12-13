<?php

namespace App\Modifiers;

use Statamic\Modifiers\Modifier;

/**
 * Tags sign-up links with ?ref={page}.{spot} (e.g. "pricing.final-cta") so the app
 * can record which button a sign-up came from. Any other link passes through unchanged.
 *
 * Links saved in content with the old projecthq.app host are pointed at config('app.product_url').
 *
 * Usage: {{ cta_url | signup_ref('final-cta') }} or {{ url | signup_ref('hero', count) }} for "hero-2".
 */
class SignupRef extends Modifier
{
    private const LEGACY_HOSTS = ['projecthq.app'];

    public function index($value, $params, $context)
    {
        $base = config('app.product_url');
        $parts = parse_url((string) $value);
        $appHosts = [parse_url($base, PHP_URL_HOST), ...self::LEGACY_HOSTS];

        if (! in_array($parts['host'] ?? null, $appHosts, true) || rtrim($parts['path'] ?? '', '/') !== '/register') {
            return $value;
        }

        parse_str($parts['query'] ?? '', $query);
        $page = (string) ($context['slug'] ?? '') ?: 'site';
        $query['ref'] = $page.'.'.implode('-', $params);

        return $base.$parts['path'].'?'.http_build_query($query)
            .(isset($parts['fragment']) ? '#'.$parts['fragment'] : '');
    }
}
