<?php

namespace App\Entrepreneurship\Content;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class EntrepreneurshipCopy
{
    /**
     * @return array<string, array{label: string, default: string}>
     */
    public static function blocks(): array
    {
        return [
            'headline' => [
                'label' => 'Headline',
                'default' => 'Entrepreneurship — Changing the Culture of Education from Job Seeking to Opportunity Creation.',
            ],
            'sub_copy' => [
                'label' => 'Supporting copy',
                'default' => 'ME2 equips young people with the skills, mindset, resources and support they need to transform ideas into sustainable enterprises and become creators of opportunities within their communities.',
            ],
            'why_explanation' => [
                'label' => 'Why entrepreneurship matters',
                'default' => 'The Pillar broadens the traditional employment-focused view of education.',
            ],
            'progression_note' => [
                'label' => 'Progression note',
                'default' => 'Participation in one stage does not automatically guarantee progression. Progression is based on readiness, demonstrated need, performance and potential.',
            ],
            'impact_central_question' => [
                'label' => 'Impact central question',
                'default' => 'Are young people becoming more capable of creating and sustaining opportunities for themselves and others?',
            ],
            'partner_positioning' => [
                'label' => 'Partner positioning',
                'default' => 'Present the people and organisations contributing to the entrepreneurship ecosystem.',
            ],
        ];
    }

    public static function text(string $key): string
    {
        $default = self::blocks()[$key]['default'] ?? '';

        if (! Schema::hasTable('entrepreneurship_content_blocks')) {
            return $default;
        }

        $body = DB::table('entrepreneurship_content_blocks')->where('block_key', $key)->value('body');

        return is_string($body) && trim($body) !== '' ? $body : $default;
    }
}
