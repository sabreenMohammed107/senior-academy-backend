<?php

namespace App\Support;

use App\Models\SiteContent;

/**
 * Site-wide About Us / Contact Us data attached to every public API
 * response (not just /api/v1/home), so the frontend always has what it
 * needs for shared UI (footer, contact widgets, etc.) without a second call.
 */
class GeneralApiData
{
    /** @return array{about: array, contact: array} */
    public static function array(): array
    {
        return [
            'about' => [
                'heading' => SiteContent::getValue('about_heading'),
                'subLogo' => SiteContent::getValue('about_sub_logo'),
                'body' => SiteContent::getValue('about_body'),
                'mission' => SiteContent::getValue('about_mission'),
            ],
            'contact' => [
                'subTitle' => SiteContent::getValue('contact_sub_title'),
                'email' => SiteContent::getValue('contact_email'),
                'phone' => SiteContent::getValue('contact_phone'),
                'address' => SiteContent::getValue('contact_address'),
                'social' => [
                    'facebook' => SiteContent::getValue('social_facebook'),
                    'twitter' => SiteContent::getValue('social_twitter'),
                    'linkedin' => SiteContent::getValue('social_linkedin'),
                ],
            ],
        ];
    }
}
