<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Kod;
use Illuminate\Support\Str;

final class DirectoryBuilder
{
    private const string HEADER_BASE = 'hubs-header';

    private const string FOOTER_BASE = 'hubs-footer';

    public function __construct(
        protected Kod $kod,
        protected string $type // 'header' or 'footer'
    ) {}

    public function __invoke(): string
    {
        return $this->buildPath();
    }

    public function buildPath(): string
    {
        $base = $this->type === 'header' ? self::HEADER_BASE : self::FOOTER_BASE;
        $date = now()->format('Y/m');
        $segments = [$base];

        // Add country segment if exists
        if ($this->kod->country) {
            $segments[] = $this->kod->country;
        }

        // Handle kod affixes
        if ($this->hasKodAffix()) {
            $segments[] = 'kod';
            $segments[] = $this->getFirstLetterShard();
        } else {
            $segments[] = $this->getFirstLetterShard();
        }

        // Add date segments
        $segments[] = $date;

        return implode('/', $segments);
    }

    private function hasKodAffix(): bool
    {
        if (Str::startsWith($this->kod->kod, 'kod')) {
            return true;
        }

        return Str::endsWith($this->kod->kod, 'kod');
    }

    private function getFirstLetterShard(): string
    {
        if ($this->hasKodAffix()) {
            $position = Str::startsWith($this->kod->kod, 'kod') ? 3 : 0;

            return Str::lower(Str::substr($this->kod->kod, $position, 1));
        }

        return Str::lower(Str::substr($this->kod->kod, 0, 1));
    }
}
