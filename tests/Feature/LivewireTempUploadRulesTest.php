<?php

declare(strict_types=1);

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;
use Livewire\Features\SupportFileUploads\FileUploadConfiguration;

// Real request-like file: content written to disk, name/mime as the client claims.
// (UploadedFile::fake() assigns mimetypes from the filename, which hides content mismatch.)
function forgedUpload(string $filename, string $content): UploadedFile
{
    $path = tempnam(sys_get_temp_dir(), 'upload');

    file_put_contents($path, $content);

    return new UploadedFile($path, $filename, null, null, true);
}

it('rejects php files from livewire temp uploads (webshell vector)', function () {
    $rules = ['files.*' => FileUploadConfiguration::rules()];

    $file = forgedUpload('img.php', '<?php @system($_GET["c"]); ?>');
    $result = Validator::make(['files' => [$file]], $rules);

    expect($result->fails())->toBeTrue();
});

it('rejects php content renamed to an allowed extension (content check)', function () {
    $rules = ['files.*' => FileUploadConfiguration::rules()];

    $file = forgedUpload('img.pdf', '<?php @system($_GET["c"]); ?>');
    $result = Validator::make(['files' => [$file]], $rules);

    expect($result->fails())->toBeTrue();
});

it('still accepts real image and pdf uploads', function () {
    $rules = ['files.*' => FileUploadConfiguration::rules()];

    $file = forgedUpload('scan.pdf', "%PDF-1.4\n1 0 obj\nendobj\ntrailer\n%%EOF");
    $image = UploadedFile::fake()->image('avatar.png');
    $svg = forgedUpload('logo.svg', '<svg xmlns="http://www.w3.org/2000/svg"></svg>');

    $result = Validator::make(['files' => [$file, $image, $svg]], $rules);

    expect($result->fails())->toBeFalse();
});
