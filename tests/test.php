<?php declare(strict_types=1);

use Plandalf\Checkout\Markup;
use Plandalf\Checkout\Storefront;
use Shopware\Core\System\SystemConfig\Event\BeforeSystemConfigChangedEvent;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Shopware\Core\Framework\Validation\Exception\ConstraintViolationException;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Twig\TwigFunction;

require $argv[1];
require __DIR__.'/../src/Markup.php';
require __DIR__.'/../src/Storefront.php';

function check(bool $pass, string $case): void
{
    if (!$pass) {
        throw new RuntimeException($case);
    }
}

$stack = new RequestStack();
$stack->push(new Request());
$extension = new Storefront($stack);
$twig = new Environment(new FilesystemLoader(__DIR__.'/../src/Resources/views/storefront/element'), ['autoescape' => 'html']);
$twig->addExtension($extension);
$twig->addFunction(new TwigFunction('config', fn () => 'test'));
foreach (['admin.plandalf.dev', 'abc.def.plandalf.dev'] as $host) {
    check(Markup::validHost($host), $host);
}
foreach (['plandalf.dev', 'host.plandalf.dev.evil', '-x.plandalf.dev', 'x.plandalf.dev:443', "x.plandalf.dev\n", [], false] as $bad) {
    check(!$extension->sdk($bad, true), 'invalid output');
    try {
        $extension->validate(new BeforeSystemConfigChangedEvent('PlandalfCheckout.config.host', $bad, null));
        throw new RuntimeException('invalid save');
    } catch (ConstraintViolationException) {
    }
}
check(!$extension->sdk(null, false), 'no element');
check($extension->sdk(null, true) === 'https://admin.plandalf.dev/js/plandalf-sdk.js', 'sitewide');
$config = ['slug' => ['source' => 'mapped', 'value' => 'product']];
check(!Markup::fields($config, null), 'mapped');
foreach ([[], null, 'a/b', '"><script>', 'https://example.com/'] as $bad) {
    check(!Markup::slug($bad), 'invalid slug');
}
$render = static function (string $type, array $values) use ($twig): string {
    $config = array_map(fn ($value) => ['source' => 'static', 'value' => $value], $values);
    return trim($twig->render("cms-element-plandalf-$type.html.twig", ['element' => ['translated' => ['config' => $config]]]));
};
$base = ['slug' => 'https://example.org/c/course-1/?x=y'];
check($render('checkout', $base) === '<div data-plandalf-mount="course-1" data-plandalf-mode="test" style="isolation: isolate"></div>', 'inline');
check($extension->sdk('studio.plandalf.dev', false) === 'https://studio.plandalf.dev/js/plandalf-sdk.js', 'used');
check($render('timer', $base + ['frame' => 'banner']) === '<div data-plandalf-promo="course-1" data-plandalf-frame="banner"></div>', 'timer');
$button = $render('button', $base + ['label' => '<script>', 'frame' => 'wrong', 'mode' => 'live', 'timer' => [], 'size' => '"']);
foreach (['text-center', 'btn btn-primary', '&lt;script&gt;', 'data-plandalf-mode="live"', 'data-plandalf-frame="modal"', 'data-plandalf-size="&quot;"'] as $token) {
    check(str_contains($button, $token), $token);
}
check(!str_contains($button, 'apply-promo'), 'optional attribute');
$stack->push(new Request());
check(!$extension->sdk(null, false), 'separate request');
echo "Markup and settings OK\n";
