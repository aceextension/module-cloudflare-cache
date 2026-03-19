<?php
namespace Aceextension\CloudflareCache\Model;

use Magento\Framework\HTTP\Client\Curl;
use Psr\Log\LoggerInterface;
use Aceextension\CloudflareCache\Helper\Data;

class Client
{
    private const ENDPOINT = 'https://api.cloudflare.com/client/v4/zones/%s/purge_cache';

    public function __construct(
        private readonly Curl $curl,
        private readonly LoggerInterface $logger,
        private readonly Data $config
    ) {
    }

    public function purge(): bool
    {
        if (!$this->config->isEnabled()) {
            return false;
        }
        $zone = $this->config->getZoneId();
        $token = $this->config->getApiToken();
        if ($zone === '' || $token === '') {
            return false;
        }
        $url = sprintf(self::ENDPOINT, $zone);
        $this->curl->setTimeout(10);
        $this->curl->setHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Content-Type' => 'application/json',
        ]);
        $payload = $this->config->purgeEverything() ? ['purge_everything' => true] : ['purge_everything' => true];
        try {
            $this->curl->post($url, json_encode($payload));
            $status = $this->curl->getStatus();
            if ($status >= 200 && $status < 300) {
                return true;
            }
            $this->logger->error('Cloudflare purge failed with status ' . $status);
        } catch (\Throwable $e) {
            $this->logger->error('Cloudflare purge exception: ' . $e->getMessage());
        }
        return false;
    }
}
