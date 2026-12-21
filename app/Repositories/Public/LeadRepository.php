<?php

namespace App\Repositories\Public;

use App\Models\Lead;

class LeadRepository
{
    /**
     * @param  array{
     *     name: string,
     *     email: string,
     *     company: string|null,
     *     phone_country?: string|null,
     *     phone?: string|null,
     *     country: string,
     *     intent: string,
     *     industry: string|null,
     *     stack_preference: string|null,
     *     summary: string,
     *     status: string,
     *     source_url: string,
     *     conversation_id: string|null
     * }  $attributes
     */
    public function create(array $attributes): Lead
    {
        return Lead::query()->create($attributes);
    }
}
