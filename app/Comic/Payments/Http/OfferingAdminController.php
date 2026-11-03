<?php

namespace App\Comic\Payments\Http;

use App\Comic\Access\ComicNavigation;
use App\Comic\Payments\Currency;
use App\Comic\Payments\Models\Offering;
use App\Comic\Payments\Models\PaymentSetting;
use App\Comic\Payments\OfferingKind;
use App\Http\Controllers\Controller;
use App\Models\Learning\Course;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class OfferingAdminController extends Controller
{
    public function index(Request $request): View
    {
        $user = $this->authenticatedUser();

        return view('comic.payments.admin.offerings', [
            'user' => $user,
            'groups' => ComicNavigation::groups($user, 'payments'),
            'offerings' => Offering::query()->with('course')->orderBy('sort_order')->orderBy('name')->get(),
            'currency' => Currency::current(),
        ]);
    }

    public function create(Request $request): View
    {
        $user = $this->authenticatedUser();

        return view('comic.payments.admin.form', [
            'user' => $user,
            'groups' => ComicNavigation::groups($user, 'payments'),
            'offering' => new Offering([
                'currency' => Currency::current(),
                'price_amount' => 0,
                'is_active' => true,
                'kind' => OfferingKind::AdvancedCourse,
            ]),
            'courses' => Course::query()->orderBy('title')->get(['id', 'title']),
            'kinds' => OfferingKind::cases(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $offering = new Offering($this->attributes($request));
        $offering->slug = $this->slug($offering->name);
        $offering->save();
        $this->syncCourse($offering);

        return redirect()->route('comic.payments.offerings.index')->with('status', __('Service saved.'));
    }

    public function edit(Request $request, Offering $offering): View
    {
        $user = $this->authenticatedUser();

        return view('comic.payments.admin.form', [
            'user' => $user,
            'groups' => ComicNavigation::groups($user, 'payments'),
            'offering' => $offering,
            'courses' => Course::query()->orderBy('title')->get(['id', 'title']),
            'kinds' => OfferingKind::cases(),
        ]);
    }

    public function update(Request $request, Offering $offering): RedirectResponse
    {
        $offering->fill($this->attributes($request));
        $offering->save();
        $this->syncCourse($offering);

        return redirect()->route('comic.payments.offerings.index')->with('status', __('Service saved.'));
    }

    public function currency(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'currency' => ['required', 'string', 'size:3', 'regex:/^[A-Za-z]{3}$/'],
        ]);

        $currency = strtoupper($data['currency']);
        $setting = PaymentSetting::query()->first();

        if ($setting === null) {
            PaymentSetting::query()->create(['currency' => $currency]);
        } else {
            $setting->update(['currency' => $currency]);
        }

        return back()->with('status', __('Currency saved.'));
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(Request $request): array
    {
        $data = $request->validate([
            'kind' => ['required', Rule::enum(OfferingKind::class)],
            'name' => ['required', 'string', 'max:180'],
            'summary' => ['nullable', 'string', 'max:2000'],
            'currency' => ['required', 'string', 'size:3'],
            'price_amount' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'seats' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'course_id' => ['nullable', 'integer', 'exists:learning_courses,id'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $amount = (int) ($data['price_amount'] ?? 0);
        $kind = OfferingKind::from($data['kind']);

        if ($kind->needsSeats() && empty($data['seats'])) {
            $data['seats'] = 1;
        }

        return [
            'kind' => $kind,
            'name' => $data['name'],
            'summary' => $data['summary'] ?? null,
            'currency' => strtoupper($data['currency']),
            'price_amount' => $amount,
            'price_set' => $kind->transactional() && $amount > 0,
            'seats' => $data['seats'] ?? null,
            'course_id' => $data['course_id'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];
    }

    private function syncCourse(Offering $offering): void
    {
        if ($offering->kind !== OfferingKind::AdvancedCourse || $offering->course_id === null) {
            return;
        }

        Course::query()->whereKey($offering->course_id)->update([
            'is_paid' => true,
            'price_amount' => $offering->price_set ? $offering->price_amount : 0,
            'price_currency' => $offering->currency,
        ]);
    }

    private function slug(string $name): string
    {
        $base = Str::slug($name) ?: 'service';
        $slug = $base;
        $suffix = 2;

        while (Offering::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
