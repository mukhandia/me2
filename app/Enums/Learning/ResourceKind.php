<?php

namespace App\Enums\Learning;

enum ResourceKind: string
{
    case Pdf = 'pdf';
    case Link = 'link';
    case File = 'file';
}
