<?php
namespace Aceextension\CloudflareCache\Plugin;

use Magento\Framework\App\Cache\Manager;
use Aceextension\CloudflareCache\Model\Client;

class CacheManagerPlugin
{
    public function __construct(
        private readonly Client $client
    ) {
    }

    public function afterClean(Manager $subject, $result, array $types)
    {
        $this->client->purge();
        return $result;
    }

    public function afterFlush(Manager $subject, $result)
    {
        $this->client->purge();
        return $result;
    }
}
