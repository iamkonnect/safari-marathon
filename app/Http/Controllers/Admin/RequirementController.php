<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRequirementRequest;
use App\Http\Requests\UpdateRequirementRequest;
use App\Models\MarathonRequirement;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RequirementController extends Controller
{
    public function index(): View
    {
        return view('admin.requirements.index', [
            'requirements' => MarathonRequirement::query()
                ->orderBy('sort')
                ->orderBy('id')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.requirements.form', [
            'requirement' => new MarathonRequirement(['category' => 'runner', 'active' => true, 'sort' => 0]),
        ]);
    }

    public function store(StoreRequirementRequest $request): RedirectResponse
    {
        MarathonRequirement::query()->create($request->validated());

        return redirect()->route('admin.requirements.index')->with('status', 'Requirement created.');
    }

    public function edit(MarathonRequirement $requirement): View
    {
        return view('admin.requirements.form', compact('requirement'));
    }

    public function update(UpdateRequirementRequest $request, MarathonRequirement $requirement): RedirectResponse
    {
        $requirement->update($request->validated());

        return redirect()->route('admin.requirements.index')->with('status', 'Requirement updated.');
    }

    public function destroy(MarathonRequirement $requirement): RedirectResponse
    {
        $requirement->delete();

        return redirect()->route('admin.requirements.index')->with('status', 'Requirement deleted.');
    }
}
