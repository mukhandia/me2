@php($input = 'mt-2 min-h-12 w-full rounded-xl border border-border bg-surface px-4')

<x-layouts.site title="Trainers | CoMiC Learning Centre" description="Trainer management for the CoMiC Learning Centre.">
    <x-site.section>
        @include('learning.partials.subnav')
        @include('learning.partials.alerts')
        <h1 class="text-3xl font-semibold">Trainers</h1>

        <form method="POST" action="{{ route('learning.admin.trainers.store') }}" class="mt-8 grid max-w-xl gap-4">
            @csrf
            <div>
                <label for="name" class="text-sm font-medium">Name</label>
                <input id="name" name="name" required class="{{ $input }}">
            </div>
            <div>
                <label for="email" class="text-sm font-medium">Email</label>
                <input id="email" name="email" type="email" class="{{ $input }}">
            </div>
            <div>
                <label for="specialty" class="text-sm font-medium">Specialty</label>
                <input id="specialty" name="specialty" class="{{ $input }}">
            </div>
            <div>
                <label for="bio" class="text-sm font-medium">Bio</label>
                <textarea id="bio" name="bio" rows="3" class="{{ $input }} py-3"></textarea>
            </div>
            <div>
                <label for="user_id" class="text-sm font-medium">User id (optional, for the Trainer role)</label>
                <input id="user_id" name="user_id" type="number" min="1" class="{{ $input }}">
            </div>
            <label class="text-sm"><input type="checkbox" name="is_active" value="1" checked> Active</label>
            <div><x-site.action-button>Add trainer</x-site.action-button></div>
        </form>

        <div class="mt-12 grid gap-6">
            @foreach ($trainers as $trainer)
                <x-site.panel>
                    <form method="POST" action="{{ route('learning.admin.trainers.update', $trainer) }}" class="grid gap-3">
                        @csrf
                        @method('PUT')
                        <input name="name" required value="{{ $trainer->name }}" class="{{ $input }}">
                        <input name="email" type="email" value="{{ $trainer->email }}" class="{{ $input }}">
                        <input name="specialty" value="{{ $trainer->specialty }}" class="{{ $input }}">
                        <textarea name="bio" rows="2" class="{{ $input }} py-3">{{ $trainer->bio }}</textarea>
                        <input name="user_id" type="number" min="1" value="{{ $trainer->user_id }}" placeholder="User id" class="{{ $input }}">
                        <label class="text-sm"><input type="checkbox" name="is_active" value="1" @checked($trainer->is_active)> Active</label>
                        <p class="text-sm text-muted-foreground">{{ $trainer->courses_count }} courses</p>
                        <div><x-site.action-button variant="outline">Update trainer</x-site.action-button></div>
                    </form>
                </x-site.panel>
            @endforeach
        </div>
    </x-site.section>
</x-layouts.site>
