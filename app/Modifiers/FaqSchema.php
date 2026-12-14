<?php

namespace App\Modifiers;

use Statamic\Modifiers\Modifier;

/**
 * Turns an FAQ section's question/answer grid into FAQPage JSON-LD.
 *
 * Usage: <script type="application/ld+json">{{ items | faq_schema }}</script>
 */
class FaqSchema extends Modifier
{
    public function index($value, $params, $context)
    {
        $questions = collect($value)
            ->map(fn ($row) => [
                '@type' => 'Question',
                'name' => trim((string) ($row['question'] ?? '')),
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => trim((string) ($row['answer'] ?? ''))],
            ])
            ->filter(fn ($q) => $q['name'] !== '' && $q['acceptedAnswer']['text'] !== '')
            ->values()
            ->all();

        // json_encode escapes "/" by default, so an answer containing "</script>" can't end the tag early.
        return json_encode(
            ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $questions],
            JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
        );
    }
}
