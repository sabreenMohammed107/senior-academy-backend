<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCertificateRequest;
use App\Http\Requests\UpdateCertificateRequest;
use App\Models\Certificate;
use App\Services\Media\InstructorPhotoOptimizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CertificateController extends Controller
{
    public function __construct(private readonly InstructorPhotoOptimizer $photoOptimizer) {}

    public function index(): View
    {
        return view('admin.certificates.index', [
            'certificates' => Certificate::query()
                ->withCount('instructorReviews')
                ->latest()
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.certificates.form', [
            'certificate' => new Certificate(),
            'reviews' => [],
        ]);
    }

    public function store(StoreCertificateRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $reviews = $this->attachReviewPhotos($data['reviews'] ?? [], $request->file('reviews', []));
        unset($data['reviews']);

        $certificate = DB::transaction(function () use ($data, $reviews) {
            $certificate = Certificate::create($data);
            $certificate->instructorReviews()->createMany($reviews);

            return $certificate;
        });

        return redirect()
            ->route('admin.certificates.edit', $certificate)
            ->with('status', 'Certificate created successfully.');
    }

    public function edit(Certificate $certificate): View
    {
        return view('admin.certificates.form', [
            'certificate' => $certificate,
            'reviews' => $certificate->instructorReviews()->get(),
        ]);
    }

    public function update(UpdateCertificateRequest $request, Certificate $certificate): RedirectResponse
    {
        $data = $request->validated();
        $reviews = $this->attachReviewPhotos($data['reviews'] ?? [], $request->file('reviews', []));
        unset($data['reviews']);

        DB::transaction(function () use ($certificate, $data, $reviews) {
            $certificate->update($data);
            foreach ($certificate->instructorReviews as $review) {
                if ($review->photo_path) {
                    Storage::disk('public')->delete($review->photo_path);
                }
            }
            $certificate->instructorReviews()->delete();
            $certificate->instructorReviews()->createMany($reviews);
        });

        return redirect()
            ->route('admin.certificates.edit', $certificate)
            ->with('status', 'Certificate updated successfully.');
    }

    public function destroy(Certificate $certificate): RedirectResponse
    {
        foreach ($certificate->instructorReviews as $review) {
            if ($review->photo_path) {
                Storage::disk('public')->delete($review->photo_path);
            }
        }

        $certificate->delete();

        return redirect()->route('admin.certificates.index')->with('status', 'Certificate deleted successfully.');
    }

    /**
     * @param  array<int, array<string, mixed>>  $reviews
     * @param  array<int, array<string, UploadedFile|null>>  $photoFiles
     * @return array<int, array<string, mixed>>
     */
    private function attachReviewPhotos(array $reviews, array $photoFiles): array
    {
        foreach ($reviews as $index => &$review) {
            unset($review['photo']);

            $file = $photoFiles[$index]['photo'] ?? null;

            if ($file instanceof UploadedFile) {
                $review['photo_path'] = $this->photoOptimizer->optimize($file);
            }
        }

        return $reviews;
    }
}
