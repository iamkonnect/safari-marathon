<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRaceRequest;
use App\Http\Requests\UpdateRaceRequest;
use App\Models\Race;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RaceController extends Controller
{
    public function index(): View
    {
        return view('admin.races.index', [
            'races' => Race::query()->orderBy('sort')->orderBy('id')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.races.form', ['race' => new Race(['active' => true, 'sort' => 0])]);
    }

    public function store(StoreRaceRequest $request): RedirectResponse
    {
        Race::query()->create($request->validated());

        return redirect()->route('admin.races.index')->with('status', 'Race created.');
    }

    public function edit(Race $race): View
    {
        return view('admin.races.form', compact('race'));
    }

    public function update(UpdateRaceRequest $request, Race $race): RedirectResponse
    {
        $race->update($request->validated());

        return redirect()->route('admin.races.index')->with('status', 'Race updated.');
    }
}
