<?php

declare(strict_types=1);

namespace App\Filament\App\Traits;

use App\Filament\App\Resources\KodResource\RelationManagers\ActionsRelationManager;
use ReflectionClass;

trait ActionTypeTrait
{
    public static function display($value, $ownerRecord): string
    {
        return $value;
    }

    public static function displaySetup($value, $ownerRecord): string
    {
        return $value;
    }

    public static function setValidAction($bool = true): void
    {
        ActionsRelationManager::$valid = $bool;
    }

    public static function url($value, $preset): string
    {
        return '';
    }

    public static function logo($kod): string
    {
        return strtolower((new ReflectionClass(self::class))->getShortName());
    }

    protected static function extractWebName($url)
    {
        // Parse the URL to get the components
        $parsedUrl = parse_url((string) $url);

        // Check if a scheme (protocol) is present
        if (isset($parsedUrl['scheme'])) {
            $scheme = $parsedUrl['scheme'];

            // Handle http and https protocols
            if ($scheme === 'http' || $scheme === 'https') {
                $host = $parsedUrl['host']; // Extract the host part (e.g., www.maxxima.my)

                // Remove "www." if present and extract the domain
                $hostParts = explode('.', (string) preg_replace('/^www\./', '', $host));

                return $hostParts[0]; // Return the main domain name (e.g., maxxima)
            } else {
                // For other protocols, return the part before the ":" symbol
                return $scheme;
            }
        }

        return null; // Return null if no scheme is present
    }
}
