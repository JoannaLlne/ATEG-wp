<?php

declare(strict_types=1);

use Fsylum\RectorWordPress\Set\WordPressLevelSetList;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withPaths([
        __DIR__ . '/web/app/themes/ateg_theme',
//        __DIR__ . '/web/app/plugins/ton-plugin-maison',
//         __DIR__ . '/web/app/mu-plugins/ton-mu-plugin',
//         __DIR__ . '/web/tests'
    ])
    ->withSkip([
        __DIR__ . '/web/app/mu-plugins/bedrock-disallow-indexing',
        __DIR__ . '/web/app/mu-plugins/bedrock-autoloader.php',
        __DIR__ . '/web/app/plugins/advenced-custom-fields',
        __DIR__ . '/web/app/themes/twentytwentyfive',
        __DIR__ . '/vendor/',
        __DIR__ . '/node_modules/',
        __DIR__ . '/build/',
        __DIR__ . '/dist/',
        __DIR__ . '*.min.php'
    ])
    ->withPhpSets(php85: true)
    ->withComposerBased(
        phpunit: true,
    )
    ->withComposerBased(phpunit: true)
    ->withImportNames(
        importShortClasses: false
    )
    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        typeDeclarations: true,
        typeDeclarationDocblocks: true,
        privatization: true,
        phpunitCodeQuality: true
    )
    ->withSets([
        WordPressLevelSetList::UP_TO_WP_7_1
    ]);