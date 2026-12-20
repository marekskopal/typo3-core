<?php

declare(strict_types=1);

$EM_CONF[$_EXTKEY] = [
    'title' => 'Marek Skopal Core',
    'description' => 'Core settings extension.',
    'category' => 'misc',
    'shy' => '',
    'version' => '14.1.4',
    'dependencies' => '',
    'conflicts' => '',
    'priority' => '',
    'loadOrder' => '',
    'module' => '',
    'state' => 'stable',
    'uploadfolder' => 0,
    'createDirs' => '',
    'modify_tables' => '',
    'clearCacheOnLoad' => 0,
    'lockType' => '',
    'author' => 'Marek Skopal',
    'author_email' => 'skopal.marek@gmail.com',
    'CGLcompliance' => '',
    'CGLcompliance_note' => '',
    'constraints' => [
        'depends' => [
            'typo3' => '14.3.0',
            'fluid_styled_content' => '14.3.0',
            'rte_ckeditor_image' => '14.1.0',
            'ms_gallery' => '1.0.0',
        ],
        'conflicts' =>[
        ],
        'suggests' => [
        ],
    ]
];
