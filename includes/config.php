<?php
/**
 * Global configuration and Phase-safe URL routing helpers.
 * Zero database/SQL dependency; designed for static-to-PHP parity.
 */
if (!defined('DODLA_CONFIG_LOADED')) {
    define('DODLA_CONFIG_LOADED', true);
    define('DODLA_SITE_NAME', "Dodla's Tours & Travels");
    define('DODLA_WA_PHONE', '919848124759');
    define('DODLA_PHONE_PRIMARY', '+91 98481 24759');
    define('DODLA_PHONE_SECONDARY', '+91 94945 31001');
    define('DODLA_EMAIL', 'dodlahemanth@gmail.com');

    /**
     * Complete map of all 53 active PHP pages after old Destinations cleanup.
     */
    function dodla_url(string $slug, string $suffix = ''): string
    {
        static $phpPages = [
            // Phase 1
            'index'                      => true,
            'about'                      => true,
            'contact'                    => true,
            'enquiry'                    => true,
            'services'                   => true,
            // Phase 2 - Batch 1
            'our-heritage'               => true,
            'gallery'                    => true,
            'faq'                        => true,
            'privacy'                    => true,
            'termsconditions'            => true,
            'sitemap'                    => true,
            'fixeddeparture'             => true,
            'pilgrimage-tours'           => true,
            'holidaytours'               => true,
            'special-itineraries'        => true,
            'special-itinerary-details'  => true,
            // Phase 2 - Batch 2
            'packages'                   => true,
            'tour-packages'              => true,
            'domestic-tours'             => true,
            'international-tours'        => true,
            'amarnathkashmir'            => true,
            'chardham'                   => true,
            'kailash'                    => true,
            'nepalmukthinath'            => true,
            'north'                      => true,
            'south'                      => true,
            'srilankasankari'            => true,
            // Fixed Departure Details (11 pages)
            'fixeddeparturedetails05aa'  => true,
            'fixeddeparturedetails26ad'  => true,
            'fixeddeparturedetails3738'  => true,
            'fixeddeparturedetails3a49'  => true,
            'fixeddeparturedetails7da1'  => true,
            'fixeddeparturedetails8083'  => true,
            'fixeddeparturedetails81aa'  => true,
            'fixeddeparturedetails82bf'  => true,
            'fixeddeparturedetailsbb47'  => true,
            'fixeddeparturedetailscf94'  => true,
            'fixeddeparturedetailse6d1'  => true,
            // Holiday Tour Details (15 pages)
            'holidaytourdetails05aa'     => true,
            'holidaytourdetails202b'     => true,
            'holidaytourdetails26ad'     => true,
            'holidaytourdetails3738'     => true,
            'holidaytourdetails3a49'     => true,
            'holidaytourdetails3f28'     => true,
            'holidaytourdetails7da1'     => true,
            'holidaytourdetails8083'     => true,
            'holidaytourdetails81aa'     => true,
            'holidaytourdetails82bf'     => true,
            'holidaytourdetailsaf86'     => true,
            'holidaytourdetailsb3c5'     => true,
            'holidaytourdetailsbb47'     => true,
            'holidaytourdetailscf94'     => true,
            'holidaytourdetailse6d1'     => true,
        ];

        $ext = isset($phpPages[$slug]) ? '.php' : '.html';
        return $slug . $ext . $suffix;
    }
}
