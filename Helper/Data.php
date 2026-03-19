<?php
namespace Aceextension\CloudflareCache\Helper;

use Aceextension\Core\Helper\Config as CoreConfig;

class Data extends CoreConfig
{
    public const MODULE_PREFIX = 'ace_cloudflare';

    public function isEnabled(): bool
    {
        return $this->isModuleFlag('general/enable');
    }

    public function getZoneId(): string
    {
        return (string)$this->getModuleValue('general/zone_id');
    }

    public function getApiToken(): string
    {
        return (string)$this->getModuleValue('general/api_token');
    }

    public function purgeEverything(): bool
    {
        return $this->isModuleFlag('general/purge_everything');
    }
}
