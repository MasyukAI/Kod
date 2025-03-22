<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

final class ValidateUrlWithDomain implements ValidationRule
{
    public function __construct(private $domain) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Ensure the URL has a protocol (http/https)
        $url = $value;

        if (! preg_match('/^https?:\/\//', (string) $url)) {
            $url = 'http://'.$url;
        }

        // Parse the domain and path from the given URL
        $parsedDomain = parse_url((string) $url, PHP_URL_HOST);
        $parsedPath = parse_url((string) $url, PHP_URL_PATH);

        // Retrieve allowed domains and paths
        $allowedDomains = $this->domain; // e.g., ['maps.app.goo.gl', 'www.google.com/maps']
        $domains = explode(',', (string) $allowedDomains); // Convert to an array if needed

        // Check if the parsed domain and path are allowed
        if (! $parsedDomain || ! $this->isDomainAllowed($parsedDomain, $domains, $parsedPath)) {
            $fail($this->generateErrorMessage($domains));
        }

        // Check if the URL has a meaningful trailing path or resource
        if (empty($parsedPath) || mb_rtrim($parsedPath, '/') === '' || mb_strlen($parsedPath) <= 1) {
            $fail('The URL must must include a meaningful trailing path or resource.');
        }
    }

    /**
     * Check if the parsed domain and path are in the allowed list.
     */
    private function isDomainAllowed(string $parsedDomain, array $domains, ?string $parsedPath): bool
    {
        foreach ($domains as $allowedDomain) {
            // Split domain and path (if any) from the allowed domains
            $domainParts = explode('/', (string) $allowedDomain, 2);
            $allowedDomainName = $domainParts[0];
            $allowedPath = $domainParts[1] ?? null;

            // Check if the parsed domain matches the allowed domain
            if (mb_stripos($parsedDomain, $allowedDomainName) !== false) {
                // If no specific path is required, the domain alone is sufficient
                if (! $allowedPath) {
                    return true;
                }

                // Ensure the path starts with the allowed path
                if ($parsedPath && str_starts_with($parsedPath, '/'.$allowedPath)) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Generate the error message based on the number of allowed domains.
     */
    private function generateErrorMessage(array $domains): string
    {
        if (count($domains) === 1) {
            return 'The URL must contain the domain: '.$domains[0];
        }

        $lastDomain = array_pop($domains);

        return 'The URL must contain one of the allowed domains: '.implode(', ', $domains).' or '.$lastDomain;
    }
}
