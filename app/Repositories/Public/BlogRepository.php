<?php

namespace App\Repositories\Public;

use RuntimeException;

class BlogRepository
{
    /**
     * @var list<array<string, mixed>>|null
     */
    private ?array $posts = null;

    /**
     * @return list<array<string, mixed>>
     */
    public function all(): array
    {
        return $this->posts();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findBySlug(string $slug): ?array
    {
        foreach ($this->posts() as $post) {
            if ($post['slug'] === $slug) {
                return $post;
            }
        }

        return null;
    }

    /**
     * @return list<string>
     */
    public function slugs(): array
    {
        return array_map(
            fn (array $post): string => $post['slug'],
            $this->posts(),
        );
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function posts(): array
    {
        if ($this->posts !== null) {
            return $this->posts;
        }

        $posts = [];

        foreach ($this->postFiles() as $file) {
            $path = __DIR__.'/BlogPosts/'.$file;

            if (! is_file($path)) {
                throw new RuntimeException('Missing blog post file: '.$file);
            }

            /** @var array<string, mixed> $post */
            $post = require $path;
            $posts[] = $post;
        }

        $this->posts = $posts;

        return $this->posts;
    }

    /**
     * @return list<string>
     */
    private function postFiles(): array
    {
        return [
            'laravel-product-backends.php',
            'nestjs-services-and-jobs.php',
            'payments-and-integrations.php',
            'laravel-architecture-foundations.php',
            'travel-booking-software.php',
            'cab-booking-backend.php',
            'multi-tenant-saas.php',
            'financial-services-software.php',
            'hospital-real-estate-software.php',
            'ecommerce-vendor-marketplace.php',
            'crm-erp-admin-panels.php',
            'laravel-job-queue-scheduler.php',
        ];
    }
}
