<?php

namespace App\Repositories\Public;

use RuntimeException;

class ArchitectureRepository
{
    /**
     * @var list<array<string, mixed>>|null
     */
    private ?array $architectures = null;

    /**
     * @return list<array<string, mixed>>
     */
    public function all(): array
    {
        return $this->architectures();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findBySlug(string $slug): ?array
    {
        foreach ($this->architectures() as $architecture) {
            if ($architecture['slug'] === $slug) {
                return $architecture;
            }
        }

        return null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function architectures(): array
    {
        if ($this->architectures !== null) {
            return $this->architectures;
        }

        $architectures = [];

        foreach ($this->architectureFiles() as $file) {
            $path = __DIR__.'/Architectures/'.$file;

            if (! is_file($path)) {
                throw new RuntimeException('Missing architecture file: '.$file);
            }

            /** @var array<string, mixed> $architecture */
            $architecture = require $path;
            $architectures[] = $architecture;
        }

        $this->architectures = $architectures;

        return $this->architectures;
    }

    /**
     * @return list<string>
     */
    private function architectureFiles(): array
    {
        return [
            'mvc.php',
            'service-layer.php',
            'repository-pattern.php',
            'clean-architecture.php',
            'hexagonal-architecture.php',
            'domain-driven-design.php',
            'modular-monolith.php',
            'microservices.php',
        ];
    }
}
