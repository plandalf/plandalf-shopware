# Plandalf Checkout for Shopware

Add a Buy button, Checkout on the page or Deadline timer to a Shopping Experiences layout. Purchases use Plandalf separately from Shopware’s cart, checkout, orders and pricing. Sellers need a [Plandalf account](https://plandalf.com). Checkouts are [Free for your first $2k in sales](https://plandalf.com/pricing).

For self-hosted Shopware 6.6.10.x and 6.7.x with a PHP version supported by your patch release (8.2 to 8.5 on the latest patches). [Shopware Cloud takes apps, not plugins](https://developer.shopware.com/docs/guides/plugins/apps/content/cms/add-custom-cms-blocks.html).

## Install and configure

Download [PlandalfCheckout.zip](https://github.com/plandalf/plandalf-shopware/releases/latest/download/PlandalfCheckout.zip). In [Extensions → My extensions](https://docs.shopware.com/en/shopware-6-en/extensions/myextensions), choose Upload extension, select the ZIP, install Plandalf Checkout and activate it. Alternatively run these commands from the shop root.

```sh
php bin/console plugin:zip-import /path/to/PlandalfCheckout.zip
php bin/console plugin:install --activate PlandalfCheckout
php bin/console cache:clear
```

Open the extension’s menu and choose Configure. Select a sales channel or set defaults for all channels. Enter your Plandalf host without a scheme, port or path. The default is `admin.plandalf.dev`. Only subdomains of plandalf.dev are accepted. Deadline timers need your shop’s own Plandalf host. Choose a default mode and save. Live is the default.

**Add your site's address in Plandalf under Settings → Advanced → Test domains and connect a Stripe test account. Without both the checkout is live even when you choose Test.** Check for the yellow Test mode strip before entering a test card. See [Test mode](https://plandalf.com/docs/get-started/test-mode).

## Add a block

Open Content → Shopping Experiences and edit the layout assigned to the target page or product. Drag one of these blocks from Text into the main content and open the element settings.

- **Buy button** opens a Checkout on click. Paste a Checkout link or slug and enter the button text. Choose a mode, opening style and alignment. Optionally enter a size and a Deadline timer slug to apply.
- **Checkout on the page** displays a Checkout directly. Paste a Checkout link or slug, then choose a mode. Links use the last path segment.
- **Deadline timer** takes the timer slug. Choose In the page, Floating bar or Strip at the top of the page. Leave the block margins at zero for a floating bar.

Save the layout. Shopware 6.7 refreshes changed pages every five minutes. To see a change at once, choose Refresh cache (Clear cache on 6.6) under Settings → Caches & indexes, or run `php bin/console cache:clear`, and purge any external page cache. Check the public page signed out. Before launch, remove the production address from Test domains, select Live, check individual overrides and verify the item and price.

## Browser requests

The browser loads one async script from `https://<host>/js/plandalf-sdk.js` when a valid element renders. Load on every page includes it throughout the storefront and defaults to off. The script contacts Plandalf for the Checkout or Deadline timer. The plugin needs no API key and sends no server requests to Plandalf. It leaves your content security policy unchanged. See [required sources](https://plandalf.com/docs/help/troubleshooting#csp).

## Remove

Remove the blocks from your layouts before uninstalling. Deactivation hides the elements. Uninstall with Keep user data to retain settings, or uninstall without it to delete settings across channels. Layout content belongs to the shop and remains until you remove it. Clear caches afterwards.

## Development

Run `./test.sh /absolute/path/to/shopware/vendor/autoload.php` with PHP, Node.js, zip and unzip. The tests use Shopware’s installed dependencies. Run `./build.sh` to package the extension. Both releases use the same dependency-free JavaScript closure and Shopware’s global administration API. The script checks syntax and copies the source to the 6.6 bundle path, then generates a 6.7 Vite entrypoints file pointing at the same script. No npm dependencies or shop-side rebuild are needed.

[MIT licence](LICENSE)
