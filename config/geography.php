<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Communication project model
    |--------------------------------------------------------------------------
    |
    | Regional learning hubs are the anchor for communication projects. The
    | projects module owns that model and should set this value to the class
    | that stores hub_id. Hub::linkedCommunicationProjects() reads it.
    |
    */

    'communication_project_model' => env('GEOGRAPHY_PROJECT_MODEL'),

    /*
    |--------------------------------------------------------------------------
    | Permission names
    |--------------------------------------------------------------------------
    |
    | Access uses the application role and permission system. Admin already
    | allows every permission. Additional roles grant these names when they
    | should manage or view the structure.
    |
    */

    'permissions' => [
        'manage' => 'geography.manage',
        'view_hubs' => 'hubs.view',
        'manage_hubs' => 'hubs.manage',
    ],

];
