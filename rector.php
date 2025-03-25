<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use RectorLaravel\Set\LaravelSetList;

return RectorConfig::configure()
    ->withPaths([
        __DIR__.'/app',
        __DIR__.'/bootstrap/app.php',
        __DIR__.'/database',
        __DIR__.'/public',
        __DIR__.'/resources',
        __DIR__.'/routes',
        // __DIR__.'/tests',
    ])
    ->withSkip([
        __DIR__.'/app/Policies',
        __DIR__.'/vendor',
    ])
    ->withRootFiles()
    ->withPhpSets(php84: true)
    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        //        codingStyle: true,
        //        privatization: true,
        typeDeclarations: true,
        //        naming: true,
        instanceOf: true,
        earlyReturn: true,
        //        strictBooleans: true,
        carbon: true,
        //        rectorPreset: true,
        phpunitCodeQuality: true,
    )
    ->withSets([
        LaravelSetList::LARAVEL_CODE_QUALITY,
        LaravelSetList::LARAVEL_COLLECTION,
        LaravelSetList::LARAVEL_ARRAY_STR_FUNCTION_TO_STATIC_CALL,
        LaravelSetList::LARAVEL_ARRAYACCESS_TO_METHOD_CALL,
        LaravelSetList::LARAVEL_IF_HELPERS,
    ]);
