<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePartnerRequest;
use App\Http\Requests\UpdatePartnerRequest;
use App\Models\Partner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class PartnerController extends Controller
{
    public function index(): View
    {
        return view('admin.race-day.partners.index', [
            'partners' => Partner::query()->orderBy('sort')->orderBy('name')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.race-day.partners.form', ['partner' => new Partner(['active' => true, 'sort' => 0])]);
    }

    public function store(StorePartnerRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $logo = $validated['logo'] ?? null;
        unset($validated['logo'], $validated['remove_logo']);

        if ($logo instanceof UploadedFile) {
            $validated['logo_path'] = $this->storeLogo($logo);
        }

        Partner::query()->create($validated);

        return redirect()->route('admin.race-day.partners.index')->with('status', 'Partner created.');
    }

    public function edit(Partner $partner): View
    {
        return view('admin.race-day.partners.form', compact('partner'));
    }

    public function update(UpdatePartnerRequest $request, Partner $partner): RedirectResponse
    {
        $validated = $request->validated();
        $logo = $validated['logo'] ?? null;
        $removeLogo = (bool) ($validated['remove_logo'] ?? false);
        unset($validated['logo'], $validated['remove_logo']);

        $oldLogoPath = $partner->logo_path;

        if ($logo instanceof UploadedFile) {
            $validated['logo_path'] = $this->storeLogo($logo);
        } elseif ($removeLogo) {
            $validated['logo_path'] = null;
        }

        $partner->update($validated);

        if ($oldLogoPath !== null && $partner->logo_path !== $oldLogoPath) {
            $this->deleteLogo($oldLogoPath, $partner);
        }

        return redirect()->route('admin.race-day.partners.index')->with('status', 'Partner updated.');
    }

    public function destroy(Partner $partner): RedirectResponse
    {
        $logoPath = $partner->logo_path;
        $partner->delete();

        $this->deleteLogo($logoPath, $partner);

        return redirect()->route('admin.race-day.partners.index')->with('status', 'Partner deleted.');
    }

    private function storeLogo(UploadedFile $logo): string
    {
        $path = config('filesystems.disks.public.driver') === 'local'
            ? $logo->storePublicly('partners', 'public')
            : $logo->store('partners', 'public');

        if ($path === false) {
            throw new RuntimeException('Unable to store the partner logo.');
        }

        return $path;
    }

    private function deleteLogo(?string $path, Partner $partner): void
    {
        if ($path !== null && ! Storage::disk('public')->delete($path)) {
            Log::warning('Unable to remove a partner logo from public storage.', [
                'partner_id' => $partner->getKey(),
            ]);
        }
    }
}
