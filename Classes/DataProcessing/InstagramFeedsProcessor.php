<?php
namespace Aashro\AtInstagram\DataProcessing;

use TYPO3\CMS\Frontend\ContentObject\DataProcessorInterface;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use Aashro\AtInstagram\Service\InstagramFeedService;
use TYPO3\CMS\Core\Utility\GeneralUtility;

class InstagramFeedsProcessor implements DataProcessorInterface
{
    protected InstagramFeedService $feedService;

    public function __construct()
    {
        $this->feedService = GeneralUtility::makeInstance(InstagramFeedService::class);
    }

    public function process(
        ContentObjectRenderer $cObj,
        array $contentObjectConfiguration,
        array $processorConfiguration,
        array $processedData
    ): array {
        $settings = $processorConfiguration['settings.'] ?? [];
        $accessToken = $settings['graphapi'] ?? '';
        $items = (int)($processedData['data']['no_of_posts'] ?? 6);
        
        if ($accessToken !== '') {
            $media = $this->feedService->getMedia($accessToken, $items);

            if (!empty($media['data'])) {
                $processedData['instauser'] = true;
                $processedData['instamedia'] = $media['data'];
            }
        }
        return $processedData;
    }
}