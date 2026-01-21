<?php
defined('TYPO3') || exit;

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => 'LLL:EXT:at_instagram/Resources/Private/Language/locallang_db.xlf:tx_at_instagram_instagramfeeds.name',
        'value' => 'atinstagram_feeds',
        'icon' => 'ext-at-instagram-icon',
        'group' => 'default',
        'description' => 'LLL:EXT:at_instagram/Resources/Private/Language/locallang_db.xlf:tx_at_instagram_instagramfeeds.description',
    ],
    'textmedia',
    'after',
);

// Configure the default backend fields for the content element
$GLOBALS['TCA']['tt_content']['columns']['no_of_posts'] = [
    'label' => 'Number of posts to display',
    'description' => 'When using the Slider display type, the total number of posts must be greater than the number of posts displayed per column to ensure proper sliding and looping.',
    'config' => [
        'type' => 'number',
        'default' => 1,
        'range' => [
            'lower' => 1,
            'upper' => 100,
        ],
        'format' => 'integer',
    ],
];

$GLOBALS['TCA']['tt_content']['columns']['display_type'] = [
    'label' => 'Post interaction type',
    'description' => 'Choose how Instagram posts should behave when clicked: open on Instagram, open in a lightbox, or display as a horizontal slider.',
    'config' => [
        'type' => 'select',
        'renderType' => 'selectSingle',
        'default' => 1,
        'items' => [
            ['Open in separate Instagram tab', 1],
            ['Open in Lightbox', 2],
            ['Display posts as slider', 3],
        ],
    ],
];

$GLOBALS['TCA']['tt_content']['columns']['posts_per_column'] = [
    'label' => 'Posts per row',
    'description' => 'Defines how many posts are displayed in a single row. This also controls how many items are visible at once in slider mode.',
    'config' => [
        'type' => 'select',
        'renderType' => 'selectSingle',
        'default' => 3,
        'items' => [
            ['1 post per column', 1],
            ['2 posts per column', 2],
            ['3 posts per column', 3],
            ['4 posts per column', 4],
            ['5 posts per column', 5],
            ['6 posts per column', 6],
        ],
    ],
];


$GLOBALS['TCA']['tt_content']['columns']['container_class'] = [
    'label' => 'Container CSS class',
    'description' => 'Enter your site container class (e.g. "container", "container-fluid", "page-container"). Leave empty to use default styling.',
    'config' => [
        'type' => 'input',
        'size' => 30,
        'eval' => 'trim',
        'placeholder' => 'container',
        'default' => '',
    ],
];

$GLOBALS['TCA']['tt_content']['palettes']['atinstagram_row1'] = [
    'showitem' => 'container_class, display_type',
];

$GLOBALS['TCA']['tt_content']['palettes']['atinstagram_row2'] = [
    'showitem' => 'no_of_posts, posts_per_column',
];

$GLOBALS['TCA']['tt_content']['types']['atinstagram_feeds'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            header; Internal title (not displayed),

            --palette--;;atinstagram_row1,
            --palette--;;atinstagram_row2
    ',
];

// Adds the content element icon to TCA typeicon_classes
$GLOBALS['TCA']['tt_content']['ctrl']['typeicon_classes']['atinstagram_feeds'] = 'ext-at-instagram-icon';