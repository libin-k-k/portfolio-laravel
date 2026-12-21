<?php

namespace App\Repositories\Public;

use RuntimeException;

class LandingPageRepository
{
    /**
     * @var array<string, array<string, mixed>>|null
     */
    private ?array $pages = null;

    /**
     * @return array<string, array<string, mixed>>
     */
    public function all(): array
    {
        if ($this->pages !== null) {
            return $this->pages;
        }

        $pages = [];

        foreach ($this->files() as $key => $file) {
            $path = __DIR__.'/LandingPages/'.$file;

            if (! is_file($path)) {
                throw new RuntimeException('Missing landing page file: '.$file);
            }

            /** @var array<string, mixed> $page */
            $page = require $path;
            $pages[$key] = $page;
        }

        $this->pages = $pages;

        return $this->pages;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function find(string $key): ?array
    {
        return $this->all()[$key] ?? null;
    }

    /**
     * @return list<string>
     */
    public function paths(): array
    {
        return array_values(array_map(
            fn (array $page): string => $page['path'],
            $this->all(),
        ));
    }

    /**
     * @return array<string, string>
     */
    private function files(): array
    {
        return [
            'about' => 'about.php',
            'senior-backend-engineer' => 'senior-backend-engineer.php',
            'senior-full-stack-engineer' => 'senior-full-stack-engineer.php',
            'services' => 'services.php',
            'laravel' => 'laravel.php',
            'nestjs' => 'nestjs.php',
            'full-stack' => 'full-stack.php',
            'flutter' => 'flutter.php',
            'industries' => 'industries.php',
            'travel-booking' => 'travel-booking.php',
            'cab-booking' => 'cab-booking.php',
            'hospital-management' => 'hospital-management.php',
            'hospital-real-estate' => 'hospital-real-estate.php',
            'ecommerce' => 'ecommerce.php',
            'crm-erp' => 'crm-erp.php',
            'mysql-saas-architecture' => 'mysql-saas-architecture.php',
            'work' => 'work.php',
            'faq' => 'faq.php',
            'freelance-developer-kanyakumari' => 'freelance-developer-kanyakumari.php',
            'freelance-developer-thiruvananthapuram' => 'freelance-developer-thiruvananthapuram.php',
            'freelance-developer-kochi' => 'freelance-developer-kochi.php',
        ];
    }
}
