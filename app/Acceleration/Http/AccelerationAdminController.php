<?php

namespace App\Acceleration\Http;

use App\Acceleration\AccelerationCategory;
use App\Acceleration\AccelerationTechnology;
use App\Comic\Access\ComicNavigation;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AccelerationAdminController extends Controller
{
    public function index(): View
    {
        $user = $this->authenticatedUser();

        return view('acceleration.manage', [
            'user' => $user,
            'groups' => ComicNavigation::groups($user, 'acceleration'),
            'categories' => AccelerationCategory::query()->with('technologies')->orderBy('position')->orderBy('name')->get(),
        ]);
    }

    public function storeCategory(SaveAccelerationCategoryRequest $request): RedirectResponse
    {
        AccelerationCategory::query()->create([
            'name' => $request->string('name')->toString(),
            'slug' => AccelerationCategory::uniqueSlug($request->string('name')->toString()),
            'summary' => $request->input('summary'),
            'position' => $request->integer('position'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('status', __('Technology category saved.'));
    }

    public function updateCategory(SaveAccelerationCategoryRequest $request, AccelerationCategory $category): RedirectResponse
    {
        $name = $request->string('name')->toString();

        $category->update([
            'name' => $name,
            'slug' => $category->name === $name ? $category->slug : AccelerationCategory::uniqueSlug($name, $category->id),
            'summary' => $request->input('summary'),
            'position' => $request->integer('position'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('status', __('Technology category updated.'));
    }

    public function storeTechnology(SaveAccelerationTechnologyRequest $request): RedirectResponse
    {
        $name = $request->string('name')->toString();

        AccelerationTechnology::query()->create([
            'acceleration_category_id' => $request->integer('acceleration_category_id'),
            'name' => $name,
            'slug' => AccelerationTechnology::uniqueSlug($name),
            'summary' => $request->input('summary'),
            'body' => $request->input('body'),
            'applications' => $request->applicationLines(),
            'position' => $request->integer('position'),
            'is_published' => $request->boolean('is_published'),
        ]);

        return back()->with('status', __('Technology guidance saved.'));
    }

    public function updateTechnology(SaveAccelerationTechnologyRequest $request, AccelerationTechnology $technology): RedirectResponse
    {
        $name = $request->string('name')->toString();

        $technology->update([
            'acceleration_category_id' => $request->integer('acceleration_category_id'),
            'name' => $name,
            'slug' => $technology->name === $name ? $technology->slug : AccelerationTechnology::uniqueSlug($name, $technology->id),
            'summary' => $request->input('summary'),
            'body' => $request->input('body'),
            'applications' => $request->applicationLines(),
            'position' => $request->integer('position'),
            'is_published' => $request->boolean('is_published'),
        ]);

        return back()->with('status', __('Technology guidance updated.'));
    }
}
