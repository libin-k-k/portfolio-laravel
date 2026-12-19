<?php

namespace App\Helpers\Public;

class SeoHelper
{
    public function origin(): string
    {
        return rtrim((string) config('portfolio.origin'), '/');
    }

    public function canonical(string $path): string
    {
        $path = '/'.ltrim($path, '/');

        if ($path === '/') {
            return $this->origin();
        }

        return $this->origin().$path;
    }

    public function trimText(string $value): string
    {
        $collapsed = preg_replace('/\s+/u', ' ', trim($value));

        return $collapsed ?? trim($value);
    }
}
