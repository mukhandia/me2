<?php

namespace App\Learning\Models;

/**
 * Dashboard-facing alias. Reports look for App\Learning\Models\Enrollment
 * and read learning_enrollments.church_id plus progress_percent.
 */
class Enrollment extends \App\Models\Learning\Enrollment {}
