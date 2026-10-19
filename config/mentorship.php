<?php

return [

    'areas' => [
        'communication_strategy' => 'Communication strategy',
        'digital_media' => 'Digital media',
        'branding' => 'Branding',
        'website_development' => 'Website development',
        'social_media' => 'Social media',
        'content_production' => 'Content production',
        'ai' => 'AI',
        'crisis_communication' => 'Crisis communication',
        'public_relations' => 'Public relations',
        'training' => 'Training',
    ],

    'capacities' => [
        'mentor_consultant' => 'Mentor/Consultant',
        'trainer' => 'Trainer',
        'technical_expert' => 'Technical expert',
        'regional_coordinator' => 'Regional coordinator',
    ],

    'availability' => [
        'available' => 'Available',
        'limited' => 'Limited',
        'unavailable' => 'Unavailable',
    ],

    /*
    | Account roles used for the expert directory once they exist on the
    | application role enum. Authorization still uses that role system.
    | Until those roles are present, approved profiles remain searchable.
    */
    'support_roles' => [
        'mentor_consultant',
        'trainer',
        'regional_coordinator',
    ],

    'permissions' => [
        'view' => 'mentorship.view',
        'manage' => 'mentorship.manage',
        'engagements' => 'engagements.manage',
    ],

];
