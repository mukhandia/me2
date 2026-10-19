<?php

namespace App\Learning\Models;

/**
 * Dashboard-facing alias. Reports look for App\Learning\Models\Certificate
 * and read the certificates table, including church_id.
 */
class Certificate extends \App\Models\Learning\Certificate {}
