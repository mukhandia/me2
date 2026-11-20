<?php

namespace App\Entrepreneurship\Enums;

enum ApplicationStage: string
{
    case Submission = 'submission';
    case Completeness = 'completeness';
    case Assessment = 'assessment';
    case Recommendation = 'recommendation';
    case Decision = 'decision';
    case Edp = 'edp';
    case Notify = 'notify';
    case Monitor = 'monitor';

    /**
     * @return list<self>
     */
    public static function workflowOrder(): array
    {
        return [
            self::Submission,
            self::Completeness,
            self::Assessment,
            self::Recommendation,
            self::Decision,
            self::Edp,
            self::Notify,
            self::Monitor,
        ];
    }
}
