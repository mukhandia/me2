<?php

namespace App\Comic\Payments;

use App\Comic\Payments\Models\AccessGrant;
use App\Comic\Payments\Models\Offering;
use App\Models\Learning\Course;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

class PaidCourseGate
{
    public function redirectIfLocked(User $user, Course $course): ?RedirectResponse
    {
        if (! $course->is_paid) {
            return null;
        }

        $granted = AccessGrant::query()
            ->where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->exists();

        if ($granted) {
            return null;
        }

        $offering = Offering::query()
            ->where('course_id', $course->id)
            ->whereIn('kind', [OfferingKind::AdvancedCourse->value, OfferingKind::Certification->value])
            ->where('is_active', true)
            ->orderBy('id')
            ->first();

        if ($offering === null || ! $offering->purchasable()) {
            return back()->with('status', __('This course is a paid service. The price has not been set yet.'));
        }

        return redirect()
            ->route('comic.checkout.show', $offering)
            ->with('status', __('This course is optional paid training. The free assessment and core resources stay available.'));
    }
}
