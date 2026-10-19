<?php

namespace App\Geography\Http\Controllers;

use App\Geography\Authorization\StructureAccess;
use App\Geography\Http\Requests\StoreChurchPlacementRequest;
use App\Geography\Http\Requests\StoreCountryRequest;
use App\Geography\Http\Requests\StoreCountyRequest;
use App\Geography\Http\Requests\StoreDenominationRequest;
use App\Geography\Http\Requests\StoreRegionRequest;
use App\Geography\Models\ChurchPlacement;
use App\Geography\Models\Country;
use App\Geography\Models\County;
use App\Geography\Models\Denomination;
use App\Geography\Models\Region;
use App\Geography\Support\StructureNav;
use App\Http\Controllers\Controller;
use App\Models\Church;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GeographyController extends Controller
{
    public function index(StructureAccess $access): View
    {
        $user = $this->authenticatedUser();

        if (! $access->manage($user)) {
            abort(404);
        }

        return view('geography.index', [
            'user' => $user,
            'groups' => StructureNav::groups($user, 'geography'),
            'countries' => Country::query()->with(['regions', 'counties.region'])->orderBy('name')->get(),
            'denominations' => Denomination::query()->orderBy('name')->get(),
            'churches' => Church::query()->orderBy('name')->get(),
            'placements' => ChurchPlacement::query()
                ->with(['church', 'country', 'county', 'region', 'denomination'])
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function storeCountry(StoreCountryRequest $request): RedirectResponse
    {
        Country::query()->create([
            'name' => $request->string('name')->toString(),
            'iso_code' => $request->string('iso_code')->toString(),
            'is_active' => $this->active($request),
        ]);

        return back()->with('status', 'Country saved.');
    }

    public function storeRegion(StoreRegionRequest $request): RedirectResponse
    {
        Region::query()->create([
            'country_id' => $request->integer('country_id'),
            'name' => $request->string('name')->toString(),
            'code' => $request->input('code'),
            'is_active' => $this->active($request),
        ]);

        return back()->with('status', 'Region saved.');
    }

    public function storeCounty(StoreCountyRequest $request): RedirectResponse
    {
        County::query()->create([
            'country_id' => $request->integer('country_id'),
            'region_id' => $request->input('region_id'),
            'name' => $request->string('name')->toString(),
            'code' => $request->input('code'),
            'is_active' => $this->active($request),
        ]);

        return back()->with('status', 'County saved.');
    }

    public function storeDenomination(StoreDenominationRequest $request): RedirectResponse
    {
        Denomination::query()->create([
            'name' => $request->string('name')->toString(),
            'is_active' => $this->active($request),
        ]);

        return back()->with('status', 'Denomination saved.');
    }

    public function storePlacement(StoreChurchPlacementRequest $request): RedirectResponse
    {
        ChurchPlacement::query()->updateOrCreate(
            ['church_id' => $request->integer('church_id')],
            [
                'country_id' => $request->input('country_id'),
                'county_id' => $request->input('county_id'),
                'region_id' => $request->input('region_id'),
                'denomination_id' => $request->input('denomination_id'),
            ],
        );

        return back()->with('status', 'Church placement saved.');
    }

    private function active(Request $request): bool
    {
        return $request->exists('is_active') ? $request->boolean('is_active') : true;
    }
}
