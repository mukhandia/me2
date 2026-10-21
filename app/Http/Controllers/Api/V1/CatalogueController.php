<?php

namespace App\Http\Controllers\Api\V1;

use App\Comic\Access\ComicPermission;
use App\Comic\Access\ComicScope;
use App\Enums\ComicAssessmentStatus;
use App\Enums\Learning\CourseStatus;
use App\Geography\Models\HubEvent;
use App\Http\Controllers\Controller;
use App\Models\Church;
use App\Models\ComicAssessment;
use App\Models\Learning\Course;
use App\Models\User;
use App\Resources\Access\LibraryAccess;
use App\Resources\Models\LibraryResource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class CatalogueController extends Controller
{
    public function churches(Request $request, ComicScope $scope): JsonResponse
    {
        $user = $this->requireUser($request);
        $this->authorizeAny($user, [ComicPermission::CHURCHES_VIEW, ComicPermission::CHURCH_PROFILE_MANAGE]);

        $churches = $scope->churches($user)->orderBy('name')->get()->map(fn (Church $church): array => [
            'id' => $church->id,
            'name' => $church->name,
            'denomination' => $church->denomination,
            'country' => $church->country,
            'region' => $church->region,
            'town' => $church->town,
            'location' => $church->location,
            'status' => $church->status,
        ]);

        return response()->json(['data' => $churches]);
    }

    public function assessments(Request $request, ComicScope $scope): JsonResponse
    {
        $user = $this->requireUser($request);
        $this->authorizeAny($user, [ComicPermission::ASSESSMENTS_VIEW]);

        if (! Schema::hasTable('comic_assessments')) {
            return response()->json(['data' => []]);
        }

        $rows = $this->scopedAssessments($user, $scope)
            ->get()
            ->map(fn (ComicAssessment $assessment): array => [
                'id' => $assessment->id,
                'church_id' => $assessment->church_id,
                'status' => $assessment->status->value,
                'overall_score' => $assessment->overall_score,
                'completed_at' => $assessment->completed_at?->toIso8601String(),
            ]);

        return response()->json(['data' => $rows]);
    }

    public function reports(Request $request, ComicScope $scope): JsonResponse
    {
        $user = $this->requireUser($request);
        $this->authorizeAny($user, [ComicPermission::ASSESSMENTS_VIEW, ComicPermission::REPORTS_VIEW]);

        if (! Schema::hasTable('comic_assessments')) {
            return response()->json(['data' => []]);
        }

        $rows = $this->scopedAssessments($user, $scope)
            ->where('status', ComicAssessmentStatus::Completed->value)
            ->get()
            ->map(fn (ComicAssessment $assessment): array => [
                'id' => $assessment->id,
                'church_id' => $assessment->church_id,
                'overall_score' => $assessment->overall_score,
                'report' => $assessment->report,
            ]);

        return response()->json(['data' => $rows]);
    }

    public function courses(Request $request, ComicScope $scope): JsonResponse
    {
        $user = $this->requireUser($request);
        $this->authorizeAny($user, [ComicPermission::COURSES_VIEW, ComicPermission::TRAINING_VIEW]);

        if (! Schema::hasTable('learning_courses')) {
            return response()->json(['data' => []]);
        }

        $query = Course::query()
            ->where('status', CourseStatus::Published->value)
            ->whereNull('archived_at')
            ->orderBy('title');

        if (! $scope->seesAll($user)) {
            $churchIds = $scope->churchIds($user);
            $query->where(function (Builder $courses) use ($churchIds): void {
                $courses->whereNull('church_id');

                if ($churchIds !== []) {
                    $courses->orWhereIn('church_id', $churchIds);
                }
            });
        }

        $rows = $query->get()->map(fn (Course $course): array => [
            'id' => $course->id,
            'title' => $course->title,
            'slug' => $course->slug,
            'summary' => $course->summary,
            'church_id' => $course->church_id,
            'published_at' => $course->published_at?->toIso8601String(),
        ]);

        return response()->json(['data' => $rows]);
    }

    public function resources(Request $request, LibraryAccess $access): JsonResponse
    {
        $user = $this->requireUser($request);
        $this->authorizeAny($user, [ComicPermission::RESOURCES_VIEW, ComicPermission::RESOURCES_MANAGE]);

        if (! Schema::hasTable('library_resources')) {
            return response()->json(['data' => []]);
        }

        $rows = LibraryResource::query()
            ->where('is_published', true)
            ->orderBy('title')
            ->get()
            ->filter(fn (LibraryResource $resource): bool => $access->view($user, $resource))
            ->map(fn (LibraryResource $resource): array => [
                'id' => $resource->id,
                'title' => $resource->title,
                'slug' => $resource->slug,
                'summary' => $resource->summary,
                'type' => $resource->type,
            ])
            ->values();

        return response()->json(['data' => $rows]);
    }

    public function events(Request $request, ComicScope $scope): JsonResponse
    {
        $user = $this->requireUser($request);
        $this->authorizeAny($user, [ComicPermission::HUBS_VIEW]);

        if (! Schema::hasTable('hub_events')) {
            return response()->json(['data' => []]);
        }

        $query = HubEvent::query()->orderBy('starts_at');

        if (! $scope->seesAll($user)) {
            $hubIds = $scope->hubIds($user);
            $query->whereIn('hub_id', $hubIds === [] ? [0] : $hubIds);
        }

        $rows = $query->get()->map(fn (HubEvent $event): array => [
            'id' => $event->id,
            'hub_id' => $event->hub_id,
            'title' => $event->title,
            'starts_at' => $event->starts_at?->toIso8601String(),
            'ends_at' => $event->ends_at?->toIso8601String(),
            'location' => $event->location,
        ]);

        return response()->json(['data' => $rows]);
    }

    private function requireUser(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 401);

        return $user;
    }

    /**
     * @param  list<string>  $permissions
     */
    private function authorizeAny(User $user, array $permissions): void
    {
        foreach ($permissions as $permission) {
            if ($user->can($permission)) {
                return;
            }
        }

        abort(403);
    }

    /**
     * @return Builder<ComicAssessment>
     */
    private function scopedAssessments(User $user, ComicScope $scope): Builder
    {
        $query = ComicAssessment::query()->latest('id');

        if (! $scope->seesAll($user)) {
            $scope->apply($query, $user);
        }

        return $query;
    }
}
