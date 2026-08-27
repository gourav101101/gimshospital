<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminGalleryController extends Controller
{
    /**
     * Display listing of gallery images.
     */
    public function index(Request $request)
    {
        $query = Gallery::ordered();

        if ($request->filled('search')) {
            $query->where('caption', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $images = $query->paginate(12);

        return view('admin.gallery.index', compact('images'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('admin.gallery.form', ['image' => new Gallery]);
    }

    /**
     * Store a new gallery image.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'caption'    => 'nullable|string|max:255',
            'image'      => 'required|image|mimes:jpg,jpeg,png,webp|max:10240',
            'is_active'  => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['is_active']  = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        // Handle image upload with compression
        if ($request->hasFile('image')) {
            $validated['image'] = $this->handleImageUpload($request->file('image'));
        }

        Gallery::create($validated);

        return redirect()->route('admin.gallery.index')->with('success', 'Image added to gallery!');
    }

    /**
     * Show edit form.
     */
    public function edit(Gallery $gallery)
    {
        return view('admin.gallery.form', ['image' => $gallery]);
    }

    /**
     * Update gallery image.
     */
    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'caption'    => 'nullable|string|max:255',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'is_active'  => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['is_active']  = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        // Handle image upload with compression
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($gallery->image) {
                $oldPath = $this->webUploadPath($gallery->image);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }
            $validated['image'] = $this->handleImageUpload($request->file('image'));
        }

        $gallery->update($validated);

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery image updated!');
    }

    /**
     * Delete gallery image.
     */
    public function destroy(Gallery $gallery)
    {
        // Delete the file from disk
        if ($gallery->image) {
            $path = $this->webUploadPath($gallery->image);
            if (File::exists($path)) {
                File::delete($path);
            }
        }

        $gallery->delete();

        return redirect()->route('admin.gallery.index')->with('success', 'Image removed from gallery!');
    }

    /**
     * Handle image upload with compression to 300-400 KB.
     */
    private function handleImageUpload($file): string
    {
        $uploadDirectory = $this->webUploadPath('uploads/gallery');
        File::ensureDirectoryExists($uploadDirectory);

        $filename = $file->hashName();

        // If GD is available, compress the image
        if (extension_loaded('gd')) {
            $compressedData = $this->compressImage($file);

            if ($compressedData !== null) {
                // Save the compressed version as JPEG
                $filename = pathinfo($filename, PATHINFO_FILENAME) . '.jpg';
                File::put($uploadDirectory . DIRECTORY_SEPARATOR . $filename, $compressedData);

                return 'uploads/gallery/' . $filename;
            }
        }

        // Fallback: save original if GD not available or compression failed
        $file->move($uploadDirectory, $filename);

        return 'uploads/gallery/' . $filename;
    }

    /**
     * Compress an image to approximately 300-400 KB using GD.
     *
     * Strategy: re-encode as JPEG with progressively lower quality
     * until the file fits within the target range.
     */
    private function compressImage($file): ?string
    {
        $targetMaxBytes = 400 * 1024; // 400 KB
        $targetMinBytes = 200 * 1024; // 200 KB (lower bound to avoid over-compression)

        $mime = $file->getMimeType();
        $path = $file->getPathname();

        // Load image based on type
        $source = match ($mime) {
            'image/jpeg'   => @imagecreatefromjpeg($path),
            'image/png'    => @imagecreatefrompng($path),
            'image/webp'   => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false,
            default        => false,
        };

        if (! $source) {
            return null;
        }

        // Get original file size
        $originalSize = $file->getSize();

        // If already under target, encode at quality 85 and return
        if ($originalSize <= $targetMaxBytes) {
            ob_start();
            imagejpeg($source, null, 85);
            $data = ob_get_clean();
            imagedestroy($source);

            return $data;
        }

        // Binary search for the right quality level
        $bestData    = null;
        $qualityLow  = 10;
        $qualityHigh = 90;

        while ($qualityLow <= $qualityHigh) {
            $quality = intdiv($qualityLow + $qualityHigh, 2);

            ob_start();
            imagejpeg($source, null, $quality);
            $data = ob_get_clean();
            $size = strlen($data);

            if ($size <= $targetMaxBytes) {
                $bestData = $data;
                // Try a higher quality to see if we can still be within the range
                $qualityLow = $quality + 1;
            } else {
                $qualityHigh = $quality - 1;
            }
        }

        imagedestroy($source);

        // If we found a suitable quality, return it
        if ($bestData !== null) {
            return $bestData;
        }

        // If even quality 10 is too large, resize the image down
        $source = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($path),
            'image/png'  => @imagecreatefrompng($path),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false,
            default      => false,
        };

        if (! $source) {
            return null;
        }

        $origW = imagesx($source);
        $origH = imagesy($source);

        // Scale down by 50% and try again
        $newW = intdiv($origW, 2);
        $newH = intdiv($origH, 2);

        $resized = imagecreatetruecolor($newW, $newH);
        imagecopyresampled($resized, $source, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
        imagedestroy($source);

        ob_start();
        imagejpeg($resized, null, 75);
        $data = ob_get_clean();
        imagedestroy($resized);

        return $data;
    }

    private function webUploadPath(string $relativePath): string
    {
        return rtrim(config('filesystems.web_root'), DIRECTORY_SEPARATOR)
            . DIRECTORY_SEPARATOR . ltrim($relativePath, DIRECTORY_SEPARATOR);
    }
}
