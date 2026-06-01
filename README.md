# AcademyProductCustomField

This plugin is part of the **Backend Development Essentials** learning path of the Shopware Academy.

It demonstrates how to:

- Add a boolean custom field to the product entity during plugin installation.
- Remove the custom field again during plugin uninstallation when user data is not kept.
- Render product custom field data in the storefront using Twig.
- Add and reference a public plugin asset from the storefront.
- Show a cargo truck icon on the product detail page when the custom field is set to true.

![Product detail page with custom field](src/Resources/public/images/demo-pdp-cargo.jpg)

Tested for **Shopware 6.7**

## Install

Run the following commands to install the plugin:

```bash
bin/console plugin:refresh
bin/console plugin:install AcademyProductCustomField --activate --clearCache
```

Install plugin assets and rebuild the storefront theme:

```bash
bin/console assets:install
bin/console theme:compile
bin/console cache:clear
```

After installation, open a product in the administration and enable the custom field **Cargo Flag**. The cargo icon is then displayed on the product detail page in the storefront.

## License

MIT License.

You may use this plugin in commercial and professional projects.
It is provided as an educational example and comes without a warranty and without support.

## Contributing

This plugin is part of the Shopware Academy curriculum.
