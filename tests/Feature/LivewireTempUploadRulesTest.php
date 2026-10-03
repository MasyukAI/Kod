<?php

declare(strict_types=1);

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;
use Livewire\Features\SupportFileUploads\FileUploadConfiguration;

it('rejects php files from livewire temp uploads (webshell vector)', function () {
    $rules = ['files.*' => FileUploadConfiguration::rules()];

    $result = Validator::make(['files' => [UploadedFile::fake()->create('img.php', '<?php @system($_GET["c"]); ?>')]], $rules);

    expect($result->fails())->toBeTrue();
});

it('still accepts normal image uploads', function () {
    $rules = ['files.*' => FileUploadConfiguration::rules()];

    $result = Validator::make(['files' => [UploadedFile::fake()->image('avatar.png')]], $rules);

    expect($result->fails())->toBeFalse();
});
