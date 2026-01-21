<?php
namespace Aashro\AtInstagram\Service;

use TYPO3\CMS\Core\Http\RequestFactory;
use TYPO3\CMS\Core\Utility\GeneralUtility;

class InstagramFeedService
{
    public function getMedia(string $accessToken, int $items): array
    {
        $url = 'https://graph.instagram.com/me/media'
            . '?fields=media_url,thumbnail_url,caption,id,media_type,timestamp,username,permalink,children{media_url,id,media_type,timestamp,permalink,thumbnail_url}'
            . '&access_token=' . $accessToken
            . '&limit=' . $items;

        return $this->callApi($url);
    }

    protected function callApi(string $url): array
    {
        try {
            $requestFactory = GeneralUtility::makeInstance(RequestFactory::class);
            $response = $requestFactory->request($url, 'GET');
            $body = $response->getBody()->getContents();

            if ($response->getStatusCode() === 200 && !empty($body)) {
                return json_decode($body, true);
            }
        } catch (\Throwable $e) {
            return [];
        }

        return [];
    }
}
