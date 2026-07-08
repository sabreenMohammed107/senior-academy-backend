<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class SiteContentController extends Controller
{
    /** @var array<string, list<string>> */
    private const SECTION_KEYS = [
        'about' => ['about_heading', 'about_sub_logo', 'about_body', 'about_mission'],
        'contact' => ['contact_sub_title', 'contact_email', 'contact_phone', 'contact_address', 'social_facebook', 'social_twitter', 'social_linkedin'],
    ];

    public function edit(string $section): View
    {
        $keys = self::SECTION_KEYS[$section] ?? abort(Response::HTTP_NOT_FOUND);

        $values = SiteContent::query()->whereIn('key', $keys)->pluck('value', 'key');

        return view('admin.site-content.form', [
            'section' => $section,
            'keys' => $keys,
            'values' => $values,
        ]);
    }

    public function update(Request $request, string $section): RedirectResponse
    {
        $keys = self::SECTION_KEYS[$section] ?? abort(Response::HTTP_NOT_FOUND);

        $data = $request->validate(
            collect($keys)->mapWithKeys(fn (string $key) => [$key => ['nullable', 'string']])->all()
        );

        foreach ($keys as $key) {
            SiteContent::setValue($key, $data[$key] ?? null);
        }

        return redirect()
            ->route('admin.site-content.edit', $section)
            ->with('status', ucfirst($section).' content updated successfully.');
    }
}
