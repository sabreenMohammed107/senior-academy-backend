<?php

namespace App\Services\Media;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;

/**
 * Deliberately synchronous: a single square-crop + WebP re-encode of a
 * small profile photo is a few milliseconds of CPU time on GD, so queueing
 * it would only add latency (a round trip through the queue driver) for
 * no benefit. Contrast with the certificate PDF pipeline, which offloads
 * to a queue because that work is I/O-bound (an outbound network call to
 * Google Drive), not CPU-bound.
 */
class InstructorPhotoOptimizer
{
    private const WIDTH = 400;

    private const HEIGHT = 400;

    private const WEBP_QUALITY = 80;

    private ImageManager $manager;

    public function __construct()
    {
        $this->manager = new ImageManager(new Driver());
    }

    public function optimize(UploadedFile $file, string $disk = 'public'): string
    {
        $image = $this->manager->decodePath($file->getRealPath());

        $image->cover(self::WIDTH, self::HEIGHT);

        $encoded = $image->encode(new WebpEncoder(quality: self::WEBP_QUALITY));

        $path = 'instructor-reviews/'.Str::uuid()->toString().'.webp';

        Storage::disk($disk)->put($path, (string) $encoded);

        return $path;
    }
}
