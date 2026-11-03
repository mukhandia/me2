<?php

namespace App\Search;

use App\Comic\Access\ComicPermission;
use App\Comic\Access\ComicScope;
use App\Enums\Events\ProgrammeEventStatus;
use App\Geography\Models\HubCalendarEntry;
use App\Geography\Models\HubEvent;
use App\Impact\CaseStudy;
use App\Mentorship\Models\ExpertProfile;
use App\Models\Church;
use App\Models\Learning\Course;
use App\Models\Learning\Trainer;
use App\Models\NewsPost;
use App\Models\ProgrammeEvent;
use App\Models\User;
use App\Resources\Models\LibraryResource;
use App\Toolkit\Models\ToolkitItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class GlobalSearch
{
    /**
     * @return array<string, string>
     */
    public static function types(): array
    {
        return [
            'all' => __('All'),
            'resources' => __('Resources'),
            'courses' => __('Courses'),
            'churches' => __('Churches'),
            'trainers' => __('Trainers'),
            'mentors' => __('Mentors'),
            'events' => __('Events'),
            'tools' => __('Communication tools'),
            'articles' => __('Articles'),
            'case_studies' => __('Case studies'),
        ];
    }

    /**
     * @return Collection<int, SearchHit>
     */
    public function search(string $term, string $type, ?User $user): Collection
    {
        $like = '%'.addcslashes($term, '%_\\').'%';
        $hits = collect();

        if ($this->wants($type, 'resources')) {
            $hits = $hits->concat($this->resources($like, $user));
        }

        if ($this->wants($type, 'courses')) {
            $hits = $hits->concat($this->courses($like, $user));
        }

        if ($this->wants($type, 'churches')) {
            $hits = $hits->concat($this->churches($like, $user));
        }

        if ($this->wants($type, 'trainers')) {
            $hits = $hits->concat($this->trainers($like));
        }

        if ($this->wants($type, 'mentors')) {
            $hits = $hits->concat($this->mentors($like));
        }

        if ($this->wants($type, 'events')) {
            $hits = $hits->concat($this->events($like, $user));
        }

        if ($this->wants($type, 'tools')) {
            $hits = $hits->concat($this->tools($like, $user));
        }

        if ($this->wants($type, 'articles')) {
            $hits = $hits->concat($this->articles($like));
        }

        if ($this->wants($type, 'case_studies')) {
            $hits = $hits->concat($this->caseStudies($like));
        }

        return $hits->values();
    }

    private function wants(string $selected, string $type): bool
    {
        return $selected === 'all' || $selected === $type;
    }

    /**
     * @return list<SearchHit>
     */
    private function resources(string $like, ?User $user): array
    {
        $query = LibraryResource::query()
            ->where(function ($inner) use ($like): void {
                $inner->where('title', 'like', $like)->orWhere('summary', 'like', $like);
            })
            ->orderBy('title')
            ->limit(15);

        if ($user instanceof User) {
            $query->visibleTo($user);
        } else {
            $query->where('is_published', true)->where('access_mode', 'open');
        }

        return $query->get()->map(fn (LibraryResource $resource) => new SearchHit(
            'resources',
            self::types()['resources'],
            $resource->title,
            (string) $resource->summary,
            $user instanceof User && $user->can(ComicPermission::RESOURCES_VIEW)
                ? route('resources.show', $resource)
                : null,
        ))->all();
    }

    /**
     * @return list<SearchHit>
     */
    private function courses(string $like, ?User $user): array
    {
        $query = Course::query()
            ->where(function ($inner) use ($like): void {
                $inner->where('title', 'like', $like)->orWhere('summary', 'like', $like);
            })
            ->orderBy('title')
            ->limit(15);

        if (! $user instanceof User || ! $user->can(ComicPermission::COURSES_MANAGE)) {
            $query->published();
        }

        return $query->get()->map(fn (Course $course) => new SearchHit(
            'courses',
            self::types()['courses'],
            $course->title,
            (string) $course->summary,
            route('learning.courses.show', $course),
        ))->all();
    }

    /**
     * @return list<SearchHit>
     */
    private function churches(string $like, ?User $user): array
    {
        if (! $user instanceof User || ! $user->can(ComicPermission::CHURCHES_VIEW)) {
            return [];
        }

        return app(ComicScope::class)->churches($user)
            ->where(function ($inner) use ($like): void {
                $inner->where('name', 'like', $like)
                    ->orWhere('town', 'like', $like)
                    ->orWhere('region', 'like', $like)
                    ->orWhere('denomination', 'like', $like);
            })
            ->orderBy('name')
            ->limit(15)
            ->get(['id', 'name', 'town', 'county', 'region', 'denomination'])
            ->map(fn (Church $church) => new SearchHit(
                'churches',
                self::types()['churches'],
                $church->name,
                collect([$church->town, $church->county, $church->region, $church->denomination])->filter()->implode(' · '),
                route('comic.churches.index'),
            ))
            ->all();
    }

    /**
     * @return list<SearchHit>
     */
    private function trainers(string $like): array
    {
        return Trainer::query()
            ->where('is_active', true)
            ->where(function ($inner) use ($like): void {
                $inner->where('name', 'like', $like)->orWhere('specialty', 'like', $like);
            })
            ->orderBy('name')
            ->limit(15)
            ->get(['id', 'name', 'specialty'])
            ->map(fn (Trainer $trainer) => new SearchHit(
                'trainers',
                self::types()['trainers'],
                $trainer->name,
                (string) $trainer->specialty,
                null,
            ))
            ->all();
    }

    /**
     * @return list<SearchHit>
     */
    private function mentors(string $like): array
    {
        return ExpertProfile::query()
            ->approvedSupport()
            ->with(['user:id,name', 'region:id,name', 'expertises'])
            ->where(function ($inner) use ($like): void {
                $inner->where('bio', 'like', $like)
                    ->orWhereHas('user', fn ($users) => $users->where('name', 'like', $like))
                    ->orWhereHas('expertises', fn ($areas) => $areas->where('area', 'like', $like));
            })
            ->orderBy('id')
            ->limit(15)
            ->get()
            ->map(function (ExpertProfile $profile): SearchHit {
                $areas = $profile->expertises->map(fn ($expertise) => $expertise->label())->implode(', ');

                return new SearchHit(
                    'mentors',
                    self::types()['mentors'],
                    (string) ($profile->user?->name ?? __('Mentor')),
                    collect([$profile->region?->name, $areas])->filter()->implode(' · '),
                    null,
                );
            })
            ->all();
    }

    private function canSeeDraftEvents(?User $user): bool
    {
        return $user instanceof User && (
            $user->can(ComicPermission::PROGRAMMES_MANAGE)
            || $user->can(ComicPermission::HUBS_MANAGE)
            || $user->can(ComicPermission::TRAINING_MANAGE)
        );
    }

    /**
     * @return list<SearchHit>
     */
    private function events(string $like, ?User $user): array
    {
        $hits = [];

        $linkedHubEventIds = ProgrammeEvent::query()->whereNotNull('hub_event_id')->pluck('hub_event_id');
        $linkedCalendarIds = ProgrammeEvent::query()->whereNotNull('hub_calendar_entry_id')->pluck('hub_calendar_entry_id');

        $events = HubEvent::query()
            ->with('hub:id,name,slug')
            ->when($linkedHubEventIds->isNotEmpty(), fn ($query) => $query->whereNotIn('id', $linkedHubEventIds))
            ->where('title', 'like', $like)
            ->orderBy('starts_at')
            ->limit(15)
            ->get();

        foreach ($events as $event) {
            $hits[] = new SearchHit(
                'events',
                self::types()['events'],
                $event->title,
                collect([$event->hub?->name, $event->location, $event->starts_at?->toFormattedDateString()])->filter()->implode(' · '),
                route('events.hub-event', $event),
            );
        }

        $entries = HubCalendarEntry::query()
            ->with('hub:id,name,slug')
            ->when($linkedCalendarIds->isNotEmpty(), fn ($query) => $query->whereNotIn('id', $linkedCalendarIds))
            ->where('title', 'like', $like)
            ->orderBy('starts_at')
            ->limit(15)
            ->get();

        foreach ($entries as $entry) {
            $hits[] = new SearchHit(
                'events',
                self::types()['events'],
                $entry->title,
                collect([$entry->hub?->name, $entry->location, $entry->starts_at?->toFormattedDateString()])->filter()->implode(' · '),
                route('events.hub-calendar', $entry),
            );
        }

        $programme = ProgrammeEvent::query()
            ->with('hub:id,name,slug')
            ->where(function ($inner) use ($like): void {
                $inner->where('title', 'like', $like)->orWhere('summary', 'like', $like);
            })
            ->orderBy('starts_at')
            ->limit(15);

        if (! $this->canSeeDraftEvents($user)) {
            $programme->published();
        } else {
            $programme->where('status', '!=', ProgrammeEventStatus::Cancelled);
        }

        foreach ($programme->get() as $event) {
            $hits[] = new SearchHit(
                'events',
                self::types()['events'],
                $event->title,
                collect([$event->hub?->name, $event->location, $event->starts_at?->toFormattedDateString()])->filter()->implode(' · '),
                $event->status === ProgrammeEventStatus::Published ? route('events.show', $event) : null,
            );
        }

        if (Schema::hasTable('events') && Schema::hasColumn('events', 'title')) {
            $rows = DB::table('events')->where('title', 'like', $like)->orderBy('id')->limit(15);

            if (Schema::hasColumn('events', 'is_public')) {
                $rows->where('is_public', true);
            } elseif (Schema::hasColumn('events', 'status')) {
                $rows->where('status', 'published');
            }

            foreach ($rows->get() as $row) {
                $hits[] = new SearchHit(
                    'events',
                    self::types()['events'],
                    (string) $row->title,
                    isset($row->location) ? (string) $row->location : '',
                    null,
                );
            }
        }

        foreach ([
            'App\\Models\\Event',
            'App\\Calendar\\Models\\CalendarEvent',
            'App\\Events\\Models\\Event',
        ] as $class) {
            if (! class_exists($class) || ! is_subclass_of($class, Model::class)) {
                continue;
            }

            /** @var Model $model */
            $model = new $class;

            if (! Schema::hasColumn($model->getTable(), 'title')) {
                continue;
            }

            $query = $class::query()->where('title', 'like', $like)->orderBy('id')->limit(15);

            if (Schema::hasColumn($model->getTable(), 'is_public')) {
                $query->where('is_public', true);
            }

            foreach ($query->get() as $record) {
                $hits[] = new SearchHit(
                    'events',
                    self::types()['events'],
                    (string) $record->getAttribute('title'),
                    (string) ($record->getAttribute('location') ?? ''),
                    null,
                );
            }
        }

        return $hits;
    }

    /**
     * @return list<SearchHit>
     */
    private function tools(string $like, ?User $user): array
    {
        $query = ToolkitItem::query()
            ->where(function ($inner) use ($like): void {
                $inner->where('name', 'like', $like)->orWhere('description', 'like', $like);
            })
            ->orderBy('name')
            ->limit(15);

        if (! $user instanceof User || ! $user->can(ComicPermission::TOOLKIT_MANAGE)) {
            $query->where('is_active', true);
        }

        return $query->get()->map(fn (ToolkitItem $item) => new SearchHit(
            'tools',
            self::types()['tools'],
            $item->name,
            (string) $item->description,
            $user instanceof User && $user->can(ComicPermission::TOOLKIT_VIEW)
                ? route('toolkit.show', $item)
                : null,
        ))->all();
    }

    /**
     * @return list<SearchHit>
     */
    private function articles(string $like): array
    {
        if (! Schema::hasTable('news_posts')) {
            return [];
        }

        return NewsPost::query()
            ->where('status', 'published')
            ->where(function ($inner) use ($like): void {
                $inner->where('title', 'like', $like)->orWhere('body', 'like', $like);
            })
            ->orderByDesc('published_at')
            ->limit(15)
            ->get()
            ->map(fn (NewsPost $post) => new SearchHit(
                'articles',
                self::types()['articles'],
                $post->title,
                str($post->body)->limit(160)->toString(),
                route('news'),
            ))
            ->all();
    }

    /**
     * @return list<SearchHit>
     */
    private function caseStudies(string $like): array
    {
        return CaseStudy::query()
            ->publiclyVisible()
            ->where(function ($inner) use ($like): void {
                $inner->where('title', 'like', $like)
                    ->orWhere('church_profile', 'like', $like)
                    ->orWhere('results', 'like', $like);
            })
            ->orderByDesc('published_at')
            ->limit(15)
            ->get()
            ->map(fn (CaseStudy $study) => new SearchHit(
                'case_studies',
                self::types()['case_studies'],
                $study->title,
                str($study->results)->limit(160)->toString(),
                route('comic.case-studies.show', $study),
            ))
            ->all();
    }
}
