<?php

namespace App\Services\Public;

use App\Repositories\Public\CountryRepository;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class VisitorCountryService
{
    private const FALLBACK_COUNTRY = 'IN';

    public function __construct(private CountryRepository $countries) {}

    public function countryCode(Request $request): string
    {
        foreach (['CF-IPCountry', 'CloudFront-Viewer-Country', 'X-Vercel-IP-Country', 'X-Country-Code'] as $header) {
            $code = strtoupper((string) $request->headers->get($header, ''));

            if ($this->countries->exists($code)) {
                return $code;
            }
        }

        $ip = (string) $request->ip();
        $isPublic = filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false;
        $lookupUrl = $isPublic ? 'https://ipwho.is/'.$ip : 'https://ipwho.is/';
        $cacheKey = 'visitor-country:'.($isPublic ? $ip : 'local');

        $cached = Cache::get($cacheKey);

        if (is_string($cached) && $this->countries->exists($cached)) {
            return $cached;
        }

        try {
            $response = Http::connectTimeout(1)
                ->timeout(2)
                ->acceptJson()
                ->get($lookupUrl, ['fields' => 'success,country_code']);
        } catch (ConnectionException|Throwable) {
            return self::FALLBACK_COUNTRY;
        }

        $code = strtoupper((string) $response->json('country_code', ''));

        if (! $response->successful() || $response->json('success') === false || ! $this->countries->exists($code)) {
            return self::FALLBACK_COUNTRY;
        }

        Cache::put($cacheKey, $code, now()->addDay());

        return $code;
    }
}
