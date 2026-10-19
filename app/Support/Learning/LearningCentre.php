<?php

namespace App\Support\Learning;

use App\Comic\Access\ComicPermission;

/**
 * Branding for the CoMiC Learning Centre.
 *
 * Access uses the platform CoMiC permissions in docs/ROLES.md. This centre
 * does not define its own roles.
 *
 * - courses.manage or training.manage — create, edit, and archive courses
 * - courses.manage, training.manage, or participants.manage — attendance and grading
 * - training.access — register and study
 *
 * A trainer linked on learning_trainers.user_id may mark attendance for that
 * course as well. ME2 administrators pass every named permission.
 */
final class LearningCentre
{
    public const PROGRAMME = 'CoMiC Learning Centre';

    public const BRAND = 'CoMiC / ME2 Foundation';

    public const COURSES_MANAGE = ComicPermission::COURSES_MANAGE;

    public const TRAINING_MANAGE = ComicPermission::TRAINING_MANAGE;

    public const TRAINING_ACCESS = ComicPermission::TRAINING_ACCESS;

    public const PARTICIPANTS_MANAGE = ComicPermission::PARTICIPANTS_MANAGE;
}
