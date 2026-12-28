<?php

namespace App\Modifiers;

use Statamic\Fields\Value;
use Statamic\Modifiers\Modifier;

/**
 * Numbers repeated section ids on a page: feature_block, feature_block-2, feature_block-3.
 * The first stays unnumbered because site.css and links target it.
 *
 * Usage, inside the {{ sections }} loop: {{ (anchor ?? type) | unique_id }}
 */
class UniqueId extends Modifier
{
    public function index($value, $params, $context)
    {
        $sections = $this->raw($context['sections'] ?? []);
        $occurrence = 1;

        foreach (collect($sections)->values()->take((int) ($context['index'] ?? 0)) as $section) {
            $id = $this->raw($section['anchor'] ?? null) ?? $this->raw($section['type'] ?? null);

            if ((string) $id === (string) $value) {
                $occurrence++;
            }
        }

        return $occurrence > 1 ? "{$value}-{$occurrence}" : $value;
    }

    private function raw($value)
    {
        return $value instanceof Value ? $value->value() : $value;
    }
}
