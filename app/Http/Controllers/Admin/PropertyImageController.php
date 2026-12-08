<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PropertyImageController extends Controller
{
    private const MAX_PHOTOS = 10;

    private const MAX_SIDE = 1600;

    public function store(Request $request, Property $property): RedirectResponse
    {
        $request->validate([
            'photos' => ['required', 'array', 'max:'.self::MAX_PHOTOS],
            'photos.*' => ['file', 'mimes:jpg,jpeg,png', 'max:5120', 'dimensions:max_width=4608,max_height=4608'],
        ]);

        $files = $request->file('photos');

        if ($property->images()->whereNotNull('path')->count() + count($files) > self::MAX_PHOTOS) {
            throw ValidationException::withMessages(['photos' => 'A property may have at most '.self::MAX_PHOTOS.' photos.']);
        }

        $order = (int) $property->images()->max('sort_order');

        foreach ($files as $file) {
            $path = $property->photoDirectory().'/'.Str::random(40).'.jpg';
            Storage::disk('local')->put($path, $this->reencode($file));
            $property->images()->create(['path' => $path, 'sort_order' => ++$order]);
        }

        return back()->with('success', 'Photos added.');
    }

    public function show(Property $property, PropertyImage $image): StreamedResponse
    {
        abort_unless($image->path && Storage::disk('local')->exists($image->path), 404);

        return Storage::disk('local')->response($image->path, 'photo.jpg', ['Content-Type' => 'image/jpeg']);
    }

    public function destroy(Property $property, PropertyImage $image): RedirectResponse
    {
        if ($image->path) {
            Storage::disk('local')->delete($image->path);
        }

        $image->delete();

        return back()->with('success', 'Photo removed.');
    }

    /**
     * Re-encoding drops metadata (such as GPS position) and anything hidden in the file.
     */
    private function reencode(UploadedFile $file): string
    {
        $source = @imagecreatefromstring((string) $file->get());

        if ($source === false) {
            throw ValidationException::withMessages(['photos' => 'That file is not a readable image.']);
        }

        $width = imagesx($source);
        $height = imagesy($source);
        $scale = min(1, self::MAX_SIDE / max($width, $height));
        $targetWidth = max(1, (int) round($width * $scale));
        $targetHeight = max(1, (int) round($height * $scale));

        $target = imagecreatetruecolor($targetWidth, $targetHeight);
        imagefill($target, 0, 0, imagecolorallocate($target, 255, 255, 255));
        imagecopyresampled($target, $source, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);

        ob_start();
        imagejpeg($target, null, 85);

        return (string) ob_get_clean();
    }
}
