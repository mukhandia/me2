<x-layouts.dashboard
    title="Sponsorship application | ME2 Foundation"
    description="Submit a sponsorship support application for staff review."
    role="Beneficiary"
    :user-name="$user->name"
    :groups="$groups"
>
    <x-ui.page-header
        title="Sponsorship application"
        description="Tell us about the learner and their needs. Staff will review before any approval."
    />

    @if (session('status'))
        <x-ui.alert variant="info">{{ session('status') }}</x-ui.alert>
    @endif

    @if ($errors->any())
        <x-ui.alert variant="danger">
            <ul class="list-disc space-y-1 pl-4 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-ui.alert>
    @endif

    @if ($child)
        <x-dashboard.card title="Current case status">
            <dl class="grid gap-3 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-muted-foreground">Learner</dt>
                    <dd class="font-medium">{{ $child->full_name }}</dd>
                </div>
                <div>
                    <dt class="text-muted-foreground">Status</dt>
                    <dd class="font-medium capitalize">{{ str_replace('_', ' ', $child->status) }}</dd>
                </div>
            </dl>
        </x-dashboard.card>
    @endif

    @if ($canApply)
        <x-dashboard.card title="Submit application">
            <form
                method="POST"
                action="{{ route('portal.beneficiary.applications.store') }}"
                enctype="multipart/form-data"
                class="grid gap-4"
            >
                @csrf
                @unless ($child)
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="text-sm text-muted-foreground" for="first_name">First name</label>
                            <input id="first_name" name="first_name" value="{{ old('first_name') }}" class="mt-1 min-h-11 w-full rounded-xl border border-border px-4 text-sm" placeholder="Learner first name">
                        </div>
                        <div>
                            <label class="text-sm text-muted-foreground" for="last_name">Last name</label>
                            <input id="last_name" name="last_name" value="{{ old('last_name') }}" class="mt-1 min-h-11 w-full rounded-xl border border-border px-4 text-sm" placeholder="Learner last name">
                        </div>
                    </div>
                    <div>
                        <label class="text-sm text-muted-foreground" for="guardian_name">Guardian name</label>
                        <input id="guardian_name" name="guardian_name" value="{{ old('guardian_name', $user->name) }}" class="mt-1 min-h-11 w-full rounded-xl border border-border px-4 text-sm">
                    </div>
                @endunless
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="text-sm text-muted-foreground" for="school">School</label>
                        <input id="school" name="school" value="{{ old('school', $child?->school) }}" class="mt-1 min-h-11 w-full rounded-xl border border-border px-4 text-sm">
                    </div>
                    <div>
                        <label class="text-sm text-muted-foreground" for="grade">Grade</label>
                        <input id="grade" name="grade" value="{{ old('grade', $child?->grade) }}" class="mt-1 min-h-11 w-full rounded-xl border border-border px-4 text-sm">
                    </div>
                </div>
                <div>
                    <label class="text-sm text-muted-foreground" for="narrative">Supporting narrative</label>
                    <textarea id="narrative" name="narrative" rows="4" required class="mt-1 w-full rounded-xl border border-border px-4 py-3 text-sm" placeholder="Share the learner story and why sponsorship support is needed.">{{ old('narrative') }}</textarea>
                </div>
                <div>
                    <label class="text-sm text-muted-foreground" for="needs">Needs</label>
                    <textarea id="needs" name="needs" rows="3" required class="mt-1 w-full rounded-xl border border-border px-4 py-3 text-sm" placeholder="School fees, uniforms, learning materials, welfare support, etc.">{{ old('needs') }}</textarea>
                </div>
                <div>
                    <label class="text-sm text-muted-foreground" for="document">Supporting document (optional)</label>
                    <input id="document" type="file" name="document" class="mt-1 block w-full max-w-full text-sm">
                </div>
                <button type="submit" class="min-h-11 w-full rounded-full bg-primary px-5 text-sm text-primary-foreground sm:w-auto">
                    Submit for staff review
                </button>
            </form>
        </x-dashboard.card>
    @else
        <x-dashboard.card title="Application closed">
            <p class="text-sm text-muted-foreground">
                This case is already in the sponsorship programme. Contact your case worker for support changes.
            </p>
        </x-dashboard.card>
    @endif
</x-layouts.dashboard>
