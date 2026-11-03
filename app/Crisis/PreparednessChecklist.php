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
                'label' => __('Spokesperson identified'),
                'details' => __('Name the person who speaks for the church and a backup.'),
            ],
            [
                'label' => __('Approval hierarchy confirmed'),
                'details' => __('Confirm who must approve public statements before they go out.'),
            ],
            [
                'label' => __('Emergency contacts current'),
                'details' => __('Check phones and emails for leadership, safeguarding, and local authorities.'),
            ],
            [
                'label' => __('Holding statement drafted'),
                'details' => __('Keep a short statement that can be issued while facts are confirmed.'),
            ],
            [
                'label' => __('Media response guidelines reviewed'),
                'details' => __('Review how interviews, recordings, and journalist calls are handled.'),
            ],
            [
                'label' => __('Social media response guidance reviewed'),
                'details' => __('Review who may post, what is paused, and how comments are moderated.'),
            ],
            [
                'label' => __('Alert channel tested'),
                'details' => __('Confirm the channel used to alert staff, volunteers, and the crisis team.'),
            ],
            [
                'label' => __('Safeguarding lead included'),
                'details' => __('Make sure the safeguarding lead is on the crisis contact list.'),
            ],
        ];
    }
}
