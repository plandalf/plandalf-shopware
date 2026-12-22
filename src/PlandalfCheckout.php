<?php declare(strict_types=1);

namespace Plandalf\Checkout;

use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Core\Framework\Plugin;
use Shopware\Core\Framework\Plugin\Context\UninstallContext;
use Shopware\Core\System\SystemConfig\SystemConfigService;

class PlandalfCheckout extends Plugin
{
    public function uninstall(UninstallContext $uninstallContext): void
    {
        if ($uninstallContext->keepUserData()) {
            return;
        }

        // Shopware 6.6 deletes only the global values during uninstall.
        $channels = $this->container?->get('sales_channel.repository');
        $settings = $this->container?->get(SystemConfigService::class);
        if (!$channels instanceof EntityRepository || !$settings instanceof SystemConfigService) {
            throw new \LogicException('Shopware configuration services unavailable.');
        }

        $ids = $channels->search(new Criteria(), $uninstallContext->getContext())->getEntities()->getIds();
        foreach ($ids as $id) {
            $settings->setMultiple([
                'PlandalfCheckout.config.host' => null,
                'PlandalfCheckout.config.mode' => null,
                'PlandalfCheckout.config.sitewide' => null,
            ], $id);
        }
    }
}
