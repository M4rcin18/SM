<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Player;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PlayerPhotoController extends Controller
{
    public function __construct(
        private readonly ImageUploadService $uploadService
    ) {}

    public function update(Request $request, Player $player): RedirectResponse
    {
        $this->authorize('update', $player);

        $request->validate([
            'photo' => [
                'required',
                'file',
                'image',
                'mimes:jpeg,png,webp',
                'max:2048',
                'dimensions:max_width=2000,max_height=2000',
            ],
        ]);

        try {
            // Delete old photo if it exists
            $this->uploadService->delete($player->photo_path);

            // Store new photo with a random filename
            $path = $this->uploadService->store($request->file('photo'), 'players');

            $player->update(['photo_path' => $path]);

            return back()->with('success', 'Zdjęcie zaktualizowane.');
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['photo' => $e->getMessage()]);
        }
    }

    public function destroy(Player $player): RedirectResponse
    {
        $this->authorize('update', $player);

        $this->uploadService->delete($player->photo_path);
        $player->update(['photo_path' => null]);

        return back()->with('success', 'Zdjęcie usunięte.');
    }
}
