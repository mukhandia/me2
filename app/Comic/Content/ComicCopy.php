<?php

namespace App\Comic\Content;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ComicCopy
{
    /**
     * @return array<string, array{label: string, default: string}>
     */
    public static function blocks(): array
    {
        return [
            'hero_identity' => [
                'label' => 'Hero identity',
                'default' => 'CoMiC equips churches to move from to a structured fragmented communication, clear, and credible Gospel witness.',
            ],
            'introduction' => [
                'label' => 'Introduction',
                'default' => 'CoMiC (Communications Mission for Churches) is a structured church-strengthening initiative designed to improve how churches in Kenya communicate the Gospel and their ministry in a rapidly changing media and digital environment.',
            ],
            'disconnect' => [
                'label' => 'Communication disconnect',
                'default' => 'It responds to a growing disconnect between strong theological conviction and weak communication systems. While churches remain active in ministry, many lack clarity, structure, skills, and tools required for consistent and effective communication.',
            ],
            'conviction' => [
                'label' => 'Conviction',
                'default' => 'CoMiC is built on the conviction that clear communication strengthens ministry impact and enables the Church’s witness to be more faithfully heard and understood.',
            ],
            'vision' => [
                'label' => 'Vision',
                'default' => 'A Church in Kenya that communicates the Gospel and its ministry with clarity, credibility, and contemporary relevance across all platforms and generations.',
            ],
            'mission' => [
                'label' => 'Mission',
                'default' => 'To strengthen church communication through theological grounding, literacy development, systems building, leadership capacity, and the responsible integration of emerging technologies.',
            ],
            'core_problem' => [
                'label' => 'Core problem',
                'default' => 'Many churches face a communication deficit characterized by:',
            ],
            'impact' => [
                'label' => 'Impact',
                'default' => 'This results in reduced clarity of message, weakened internal alignment, and diminished public witness.',
            ],
            'outcomes' => [
                'label' => 'Expected outcomes',
                'default' => 'Clear communication systems, improved public witness, stronger internal alignment, increased digital engagement, professionalized communication workforce, and ethical adoption of emerging technologies.',
            ],
        ];
    }

    public static function text(string $key): string
    {
        $default = self::blocks()[$key]['default'] ?? '';

        if (! Schema::hasTable('comic_content_blocks')) {
            return $default;
        }

        $body = DB::table('comic_content_blocks')->where('block_key', $key)->value('body');

        return is_string($body) && trim($body) !== '' ? $body : $default;
    }
}
