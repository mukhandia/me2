<?php

namespace App\Support\Learning;

/**
 * Branding and permission names for the CoMiC Learning Centre.
 *
 * Role-based access is owned by the platform role system (see docs/ROLES.md
 * once it lands). This centre does not define its own roles. It checks:
 *
 * - learning.manage — create, edit, archive courses; manage trainers and grading
 * - learning.train — mark attendance and grade work for a course
 * - learning.participate — register and study
 *
 * Administrators already pass every check through the wildcard permission.
 * Until learning.participate is granted on at least one role, any signed-in
 * account may enrol.
 */
final class LearningCentre
{
    public const PROGRAMME = 'CoMiC Learning Centre';

    public const BRAND = 'CoMiC / ME2 Foundation';

    public const MANAGE = 'learning.manage';

    public const TRAIN = 'learning.train';

    public const PARTICIPATE = 'learning.participate';
}
