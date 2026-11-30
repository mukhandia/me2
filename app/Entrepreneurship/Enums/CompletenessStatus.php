<?php

namespace App\Entrepreneurship\Enums;

enum CompletenessStatus: string
{
    case Complete = 'complete';
    case Incomplete = 'incomplete';
    case FurtherInformationRequired = 'further_information_required';
}
