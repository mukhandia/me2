<?php

$checklist = fn (string $key, string $label, array $options) => [
    'key' => $key,
    'label' => $label,
    'type' => 'checklist',
    'options' => array_map(fn (string $optionKey, string $optionLabel) => [
        'key' => $optionKey,
        'label' => $optionLabel,
    ], array_keys($options), array_values($options)),
];

$text = fn (string $key, string $label, string $type = 'textarea') => [
    'key' => $key,
    'label' => $label,
    'type' => $type,
];

return [

    'permissions' => [
        'view' => 'toolkit.view',
        'manage' => 'toolkit.manage',
    ],

    'items' => [
        [
            'name' => 'Communication strategy template',
            'delivery' => 'interactive',
            'fields' => [
                $text('vision', 'Communication vision'),
                $text('audiences', 'Priority audiences'),
                $text('goals', 'Goals for the next year'),
                $checklist('channels', 'Channels', [
                    'sunday' => 'Sunday announcements',
                    'whatsapp' => 'WhatsApp',
                    'website' => 'Website',
                    'social' => 'Social media',
                ]),
            ],
        ],
        [
            'name' => 'Social media calendar',
            'delivery' => 'interactive',
            'fields' => [
                $text('month', 'Month', 'text'),
                $text('themes', 'Weekly themes'),
                $checklist('platforms', 'Platforms', [
                    'facebook' => 'Facebook',
                    'instagram' => 'Instagram',
                    'youtube' => 'YouTube',
                    'whatsapp' => 'WhatsApp',
                ]),
            ],
        ],
        [
            'name' => 'Content calendar',
            'delivery' => 'interactive',
            'fields' => [
                $text('season', 'Season or series', 'text'),
                $text('slots', 'Content slots'),
            ],
        ],
        [
            'name' => 'Church media policy',
            'delivery' => 'download',
            'fields' => [
                $text('purpose', 'Policy purpose'),
                $text('consent', 'Consent rules'),
            ],
        ],
        [
            'name' => 'Crisis communication template',
            'delivery' => 'download',
            'fields' => [
                $text('situation', 'Situation'),
                $text('holding', 'Holding statement'),
                $text('spokesperson', 'Spokesperson', 'text'),
            ],
        ],
        [
            'name' => 'Press release template',
            'delivery' => 'download',
            'fields' => [
                $text('headline', 'Headline', 'text'),
                $text('body', 'Release body'),
            ],
        ],
        [
            'name' => 'Event communication checklist',
            'delivery' => 'interactive',
            'fields' => [
                $text('event_name', 'Event name', 'text'),
                $checklist('checks', 'Checklist', [
                    'audience' => 'Audience defined',
                    'channels' => 'Channels chosen',
                    'timeline' => 'Timeline agreed',
                    'owners' => 'Owners named',
                ]),
            ],
        ],
        [
            'name' => 'Social media guidelines',
            'delivery' => 'download',
            'fields' => [
                $text('voice', 'Voice and tone'),
            ],
        ],
        [
            'name' => 'Photography guidelines',
            'delivery' => 'download',
            'fields' => [
                $text('consent', 'Photography consent'),
            ],
        ],
        [
            'name' => 'Video production checklist',
            'delivery' => 'interactive',
            'fields' => [
                $checklist('checks', 'Checklist', [
                    'brief' => 'Brief agreed',
                    'location' => 'Location confirmed',
                    'consent' => 'Consent collected',
                    'edit' => 'Edit reviewed',
                ]),
            ],
        ],
        [
            'name' => 'Branding checklist',
            'delivery' => 'interactive',
            'fields' => [
                $checklist('checks', 'Checklist', [
                    'logo' => 'Logo usage checked',
                    'colours' => 'Colours checked',
                    'type' => 'Type checked',
                ]),
            ],
        ],
        [
            'name' => 'Website checklist',
            'delivery' => 'interactive',
            'fields' => [
                $checklist('checks', 'Checklist', [
                    'service' => 'Service times current',
                    'contact' => 'Contact details current',
                    'giving' => 'Giving link works',
                ]),
            ],
        ],
        [
            'name' => 'AI usage guidelines',
            'delivery' => 'download',
            'fields' => [
                $text('uses', 'Approved uses'),
                $text('limits', 'Limits and review'),
            ],
        ],
        [
            'name' => 'Communication team job descriptions',
            'delivery' => 'download',
            'fields' => [
                $text('roles', 'Roles and duties'),
            ],
        ],
        [
            'name' => 'Content approval workflow',
            'delivery' => 'interactive',
            'fields' => [
                $text('owner', 'Content owner', 'text'),
                $checklist('steps', 'Approval steps', [
                    'draft' => 'Draft prepared',
                    'review' => 'Leader reviewed',
                    'approve' => 'Approved to publish',
                    'archive' => 'Archived after use',
                ]),
            ],
        ],
    ],

];
