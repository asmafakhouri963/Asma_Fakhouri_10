<?php

namespace Modules\Core\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Core\Models\Media;
use Throwable;

/**
 * Stores uploaded files for any model that uses the HasMedia trait.
 * Files always get a random name (hashName()); the client name is never used.
 */
class MediaService
{
    /**
     * Replaces the single file of a collection (e.g. the cover image).
     */
    public function replace(Model $owner, string $collection, UploadedFile $file, string $disk): Media
    {
        $path = $file->store('', $disk);

        try {
            $old = $owner->media()->where('collection', $collection)->get();

            $media = $owner->media()->create([
                'collection' => $collection,
                'disk' => $disk,
                'path' => $path,
                'mime_type' => (string) $file->getMimeType(),
                'size' => (int) $file->getSize(),
            ]);
        } catch (Throwable $e) {
            Storage::disk($disk)->delete($path);

            throw $e;
        }

        foreach ($old as $previous) {
            Storage::disk($previous->disk)->delete($previous->path);
            $previous->delete();
        }

        return $media;
    }
}
