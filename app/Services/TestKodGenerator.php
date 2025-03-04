<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Kod;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

final class TestKodGenerator
{
    private const MAX_ATTEMPTS = 10;
    // PostgreSQL error code for unique violation
    private const POSTGRES_UNIQUE_VIOLATION = '23505';

    public function __construct(protected int $length) {}

    public function __invoke(): string
    {
        $attempts = 0;

        while ($attempts < self::MAX_ATTEMPTS) {
            try {
                $kod = $this->kodGenerator();

                // Use transaction to prevent race conditions
                DB::beginTransaction();

                // Use FOR UPDATE SKIP LOCKED for PostgreSQL
                $exists = Kod::where('kod', $kod)
                    ->whereNull('parent_id')
                    ->lockForUpdate()
                    ->exists();

                if (!$exists) {
                    DB::commit();
                    return $kod;
                }

                DB::rollBack();
            } catch (QueryException $e) {
                DB::rollBack();
                // Check for PostgreSQL unique violation
                if ($e->getCode() === self::POSTGRES_UNIQUE_VIOLATION) {
                    continue;
                }
                throw $e;
            }

            $attempts++;
        }

        throw new \RuntimeException('Failed to generate unique kod after ' . self::MAX_ATTEMPTS . ' attempts');
    }

    private function kodGenerator(): string
    {
        $letters = 'abcdefghijklmnopqrstuvwxyz';
        $numbers = '0123456789';
        $specialCharacters = '~-._';

        // Ensure there's at least one letter at the start and end
        $middlePartLength = $this->length - 2; // Reserve first and last positions for letters

        // Start the middle part
        $middlePart = '';

        // Add at least one number at a random position in the middle part
        $numberPosition = random_int(0, $middlePartLength - 1);
        for ($i = 0; $i < $middlePartLength; $i++) {
            if ($i === $numberPosition) {
                // Add a number at the designated position
                $middlePart .= $numbers[random_int(0, mb_strlen($numbers) - 1)];
            } else {
                // Add either a letter or a number
                $pool = $letters.$numbers;
                $middlePart .= $pool[random_int(0, mb_strlen($pool) - 1)];
            }
        }

        // Shuffle the middle part to randomize positions
        $middlePart = str_shuffle($middlePart);

        // Ensure the first and last characters are always letters
        $firstChar = $letters[random_int(0, mb_strlen($letters) - 1)];
        $lastChar = $letters[random_int(0, mb_strlen($letters) - 1)];

        // Construct the final random string
        $randomString = $firstChar.$middlePart.$lastChar;

        // Append a random special character to the end
        $specialChar = $specialCharacters[random_int(0, mb_strlen($specialCharacters) - 1)];
        $specialChar2 = $specialCharacters[random_int(0, mb_strlen($specialCharacters) - 1)];
        $randomString .= $specialChar;

        return $randomString.'test'.$specialChar2.'kod';
    }
}
