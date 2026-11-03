<?php

use App\Comic\Access\ComicAccessServiceProvider;
use App\Providers\AppServiceProvider;
use App\Providers\CommunicationServiceProvider;

return [
    AppServiceProvider::class,
    ComicAccessServiceProvider::class,
    CommunicationServiceProvider::class,
];
