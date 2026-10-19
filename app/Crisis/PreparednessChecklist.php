<?php

namespace App\Crisis;

final class PreparednessChecklist
{
    /**
     * @return list<array{label: string, details: string}>
     */
    public static function items(): array
    {
        return [
            [
                'label' => 'Spokesperson identified',
                'details' => 'Name the person who speaks for the church and a backup.',
            ],
            [
                'label' => 'Approval hierarchy confirmed',
                'details' => 'Confirm who must approve public statements before they go out.',
            ],
            [
                'label' => 'Emergency contacts current',
                'details' => 'Check phones and emails for leadership, safeguarding, and local authorities.',
            ],
            [
                'label' => 'Holding statement drafted',
                'details' => 'Keep a short statement that can be issued while facts are confirmed.',
            ],
            [
                'label' => 'Media response guidelines reviewed',
                'details' => 'Review how interviews, recordings, and journalist calls are handled.',
            ],
            [
                'label' => 'Social media response guidance reviewed',
                'details' => 'Review who may post, what is paused, and how comments are moderated.',
            ],
            [
                'label' => 'Alert channel tested',
                'details' => 'Confirm the channel used to alert staff, volunteers, and the crisis team.',
            ],
            [
                'label' => 'Safeguarding lead included',
                'details' => 'Make sure the safeguarding lead is on the crisis contact list.',
            ],
        ];
    }
}
