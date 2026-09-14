<x-layouts.dashboard
    title="News | ME2 Foundation"
    description="Publish foundation news and updates."
    role="Administrator"
    :user-name="$user->name"
    :groups="$groups"
>
    <div>
        <p class="eyebrow text-primary">Programmes</p>
        <h1 class="mt-3 font-display text-2xl leading-tight sm:text-3xl lg:text-4xl">News content</h1>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <x-dashboard.card title="Create post">
            <form method="POST" action="{{ route('portal.admin.news.store') }}" class="space-y-4">
                @csrf
                <x-ui.input id="news-title" name="title" label="Title" :value="old('title')" required />
                <x-ui.textarea id="news-body" name="body" label="Body" rows="6" :value="old('body')" required />
                <x-ui.select id="news-status" name="status" label="Status">
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                </x-ui.select>
                <button type="submit" class="min-h-11 w-full rounded-full bg-primary px-5 text-sm text-primary-foreground">Save post</button>
            </form>
        </x-dashboard.card>

        <x-dashboard.card title="Posts" class="xl:col-span-2">
            <ul class="space-y-5">
                @foreach ($posts as $post)
                    <li class="rounded-2xl border border-border p-5">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h3 class="font-display text-xl">{{ $post->title }}</h3>
                            <x-dashboard.pill :tone="$post->status === 'published' ? 'good' : 'neutral'">{{ ucfirst($post->status) }}</x-dashboard.pill>
                        </div>
                        <p class="mt-3 text-sm text-muted-foreground">{{ \Illuminate\Support\Str::limit($post->body, 160) }}</p>
                        <p class="mt-2 text-xs text-muted-foreground">By {{ $post->author?->name }} · {{ $post->created_at->format('d M Y') }}</p>
                    </li>
                @endforeach
            </ul>
            <div class="mt-6">{{ $posts->links() }}</div>
        </x-dashboard.card>
    </div>
</x-layouts.dashboard>
