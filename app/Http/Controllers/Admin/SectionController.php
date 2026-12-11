<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateSectionRequest;
use App\Models\Section;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class SectionController extends Controller
{
    public function index(): View
    {
        return view('admin.sections.index', [
            'sections' => Section::query()->orderBy('key')->paginate(15),
        ]);
    }

    public function edit(Section $section): View
    {
        return view('admin.sections.form', compact('section'));
    }

    public function update(UpdateSectionRequest $request, Section $section): RedirectResponse
    {
        $validated = $request->validated();
        $image = $validated['image'] ?? null;
        $removeImage = (bool) ($validated['remove_image'] ?? false);
        unset($validated['image'], $validated['remove_image']);

        $oldImagePath = $section->image_path;

        if ($image instanceof UploadedFile) {
            $validated['image_path'] = $this->storeHeroImage($image);
        } elseif ($removeImage) {
            $validated['image_path'] = null;
        }

        $section->update($validated);

        if ($oldImagePath !== null && $section->image_path !== $oldImagePath) {
            $this->deleteHeroImage($oldImagePath, $section);
        }

        return redirect()->route('admin.sections.index')->with('status', 'Section updated.');
    }

    private function storeHeroImage(UploadedFile $image): string
    {
        $path = config('filesystems.disks.public.driver') === 'local'
            ? $image->storePublicly('hero', 'public')
            : $image->store('hero', 'public');

        if ($path === false) {
            throw new RuntimeException('Unable to store the homepage hero image.');
        }

        return $path;
    }

    private function deleteHeroImage(string $path, Section $section): void
    {
        if (! Storage::disk('public')->delete($path)) {
            Log::warning('Unable to remove a homepage hero image from public storage.', [
                'section_id' => $section->getKey(),
            ]);
        }
    }
}
