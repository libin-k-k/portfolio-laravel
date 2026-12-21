<?php

namespace App\Repositories\Public;

use RuntimeException;

class TutorialRepository
{
    /**
     * @var list<array<string, mixed>>|null
     */
    private ?array $tutorials = null;

    /**
     * @return list<array<string, mixed>>
     */
    public function all(): array
    {
        return $this->tutorials();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findByPath(string $path): ?array
    {
        foreach ($this->tutorials() as $tutorial) {
            if ($tutorial['path'] === $path) {
                return $tutorial;
            }
        }

        return null;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findBySlug(string $slug): ?array
    {
        foreach ($this->tutorials() as $tutorial) {
            if ($tutorial['slug'] === $slug) {
                return $tutorial;
            }
        }

        return null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function tutorials(): array
    {
        if ($this->tutorials !== null) {
            return $this->tutorials;
        }

        $tutorials = [];

        foreach ($this->tutorialFiles() as $file) {
            $path = __DIR__.'/Tutorials/'.$file;

            if (! is_file($path)) {
                throw new RuntimeException('Missing tutorial file: '.$file);
            }

            /** @var array<string, mixed> $tutorial */
            $tutorial = require $path;
            $tutorials[] = $tutorial;
        }

        $this->tutorials = $tutorials;

        return $this->tutorials;
    }

    /**
     * @return list<string>
     */
    private function tutorialFiles(): array
    {
        return [
            'permission.php',
            'modular.php',
            'api-starter.php',
            'oneauth.php',
            'razorpay-laravel.php',
            'twilio-otp-laravel.php',
            'mysql-query-optimization.php',
        ];
    }
}
