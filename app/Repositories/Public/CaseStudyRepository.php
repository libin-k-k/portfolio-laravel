<?php

namespace App\Repositories\Public;

use RuntimeException;

class CaseStudyRepository
{
    /**
     * @var list<array<string, mixed>>|null
     */
    private ?array $caseStudies = null;

    /**
     * @return list<array<string, mixed>>
     */
    public function all(): array
    {
        return $this->caseStudies();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findBySlug(string $slug): ?array
    {
        foreach ($this->caseStudies() as $caseStudy) {
            if ($caseStudy['slug'] === $slug) {
                return $caseStudy;
            }
        }

        return null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function caseStudies(): array
    {
        if ($this->caseStudies !== null) {
            return $this->caseStudies;
        }

        $caseStudies = [];

        foreach ($this->caseStudyFiles() as $file) {
            $path = __DIR__.'/CaseStudies/'.$file;

            if (! is_file($path)) {
                throw new RuntimeException('Missing case study file: '.$file);
            }

            /** @var array<string, mixed> $caseStudy */
            $caseStudy = require $path;
            $caseStudies[] = $caseStudy;
        }

        $this->caseStudies = $caseStudies;

        return $this->caseStudies;
    }

    /**
     * @return list<string>
     */
    private function caseStudyFiles(): array
    {
        return [
            'payflow.php',
        ];
    }
}
