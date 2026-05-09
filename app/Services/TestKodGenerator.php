<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Kod;
use Random\RandomException;

final readonly class TestKodGenerator
{
    public function __construct(private int $length) {}

    /**
     * @throws RandomException
     */
    public function __invoke(): string
    {
        do {
            $kod = $this->kodGenerator();
            // Check if the code exists in the database
        } while (Kod::where('kod', $kod)->whereNull('parent_id')->exists());

        return $kod;
    }

    /**
     * @throws RandomException
     */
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
