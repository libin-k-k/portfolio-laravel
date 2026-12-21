<?php

namespace App\Services\Public;

use App\Models\Lead;
use App\Repositories\Public\CountryRepository;
use App\Repositories\Public\LeadRepository;

class LeadService
{
    public function __construct(
        private LeadRepository $leads,
        private CountryRepository $countries,
    ) {}

    /**
     * @param  array{
     *     name: string,
     *     email: string,
     *     company?: string|null,
     *     phone_country: string,
     *     phone: string,
     *     intent: string,
     *     summary: string
     * }  $input
     */
    public function storeFromContact(array $input): Lead
    {
        $phoneCountry = strtoupper(trim($input['phone_country']));
        $country = $this->countries->find($phoneCountry);
        $intent = $input['intent'] === 'hiring' ? 'employment' : $input['intent'];

        $attributes = [
            'name' => trim($input['name']),
            'email' => trim($input['email']),
            'company' => $this->nullableText($input['company'] ?? null),
            'phone_country' => $phoneCountry,
            'phone' => trim($input['phone']),
            'country' => $country['name'] ?? $phoneCountry,
            'intent' => $intent,
            'industry' => null,
            'stack_preference' => null,
            'summary' => trim($input['summary']),
            'source_url' => '/contact',
            'conversation_id' => null,
        ];

        $attributes['status'] = $this->statusFor($attributes);

        return $this->leads->create($attributes);
    }

    /**
     * @param  array<string, string|null>  $attributes
     */
    private function statusFor(array $attributes): string
    {
        $required = ['name', 'email', 'country', 'phone', 'intent', 'summary', 'source_url'];

        foreach ($required as $field) {
            if (! is_string($attributes[$field] ?? null) || trim((string) $attributes[$field]) === '') {
                return 'new';
            }
        }

        if (! filter_var($attributes['email'], FILTER_VALIDATE_EMAIL)) {
            return 'new';
        }

        if (! in_array($attributes['intent'], ['employment', 'freelance'], true)) {
            return 'new';
        }

        if ($attributes['intent'] === 'freelance' && ($attributes['industry'] === null || $attributes['industry'] === '')) {
            return 'new';
        }

        return 'qualified';
    }

    private function nullableText(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim($value);

        return $value === '' ? null : $value;
    }
}
