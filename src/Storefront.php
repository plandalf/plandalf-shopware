<?php declare(strict_types=1);

namespace Plandalf\Checkout;

use Shopware\Core\Framework\Validation\Exception\ConstraintViolationException;
use Shopware\Core\System\SystemConfig\Event\BeforeSystemConfigChangedEvent;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationList;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

final class Storefront extends AbstractExtension
{
    public function __construct(private readonly RequestStack $requests)
    {
    }

    public function validate(BeforeSystemConfigChangedEvent $event): void
    {
        // Null restores sales channel inheritance.
        if ($event->getKey() === 'PlandalfCheckout.config.host' && $event->getValue() !== null && !Markup::validHost($event->getValue())) {
            // The path tells the settings page which field to mark.
            $path = '/' . ($event->getSalesChannelId() ?? 'null') . '/' . $event->getKey();
            throw new ConstraintViolationException(new ConstraintViolationList([
                new ConstraintViolation(Markup::HOST_ERROR, null, [], '', $path, $event->getValue(), null, 'PLANDALF_HOST'),
            ]), []);
        }
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('plandalf_fields', $this->fields(...)),
            new TwigFunction('plandalf_sdk', $this->sdk(...)),
        ];
    }

    /**
     * @return array<string,string>
     */
    public function fields(mixed $config, mixed $mode): array
    {
        $fields = Markup::fields($config, $mode);
        if ($fields !== []) {
            $this->requests->getCurrentRequest()?->attributes->set('_plandalf_used', true);
        }

        return $fields;
    }

    public function sdk(mixed $host, mixed $sitewide): string
    {
        $host ??= Markup::HOST;
        if (!is_string($host) || !Markup::validHost($host)) {
            return '';
        }

        return $sitewide === true || $this->requests->getCurrentRequest()?->attributes->get('_plandalf_used')
            ? 'https://' . strtolower($host) . '/js/plandalf-sdk.js' : '';
    }
}
