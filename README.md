# AcademyProductCustomField

This plugin is part of the **Backend Development Essentials** learning path of the Shopware Academy.

It demonstrates how to:

- Define a Boolean product custom field declaratively in `custom-fields.xml`.
- Let the Shopware plugin lifecycle create, update, and remove the plugin-owned field definition.
- Render product custom field data in the storefront using Twig.
- Add and reference a public plugin asset from the storefront.
- Show a cargo truck icon on the product detail page when the custom field is set to true.

![Product detail page with custom field](src/Resources/public/images/demo-pdp-cargo.jpg)

## Shopware Version and Configuration Format

The `main` branch uses `src/Resources/config/custom-fields.xml`, the format generated for example custom field sets by Shopware 6.7.13.0 and newer.

The tag [`pre-6.7.13-php-custom-field-installer`](https://github.com/ShopwareAcademy/AcademyProductCustomField/tree/pre-6.7.13-php-custom-field-installer) preserves the previous imperative PHP implementation with `CustomFieldsInstaller`.

Tested for **Shopware 6.7.15.0**.

## Install

Run the following commands to install the plugin:

**Shopware CLI:**

```bash
shopware-cli project console plugin:refresh
shopware-cli project console plugin:install AcademyProductCustomField --activate --clearCache
```

**Direct Shopware Console:**

```bash
bin/console plugin:refresh
bin/console plugin:install AcademyProductCustomField --activate --clearCache
```

If necessary, install the plugin assets and clear the cache:

**Shopware CLI:**

```bash
shopware-cli project console assets:install
shopware-cli project console cache:clear
```

**Direct Shopware Console:**

```bash
bin/console assets:install
bin/console cache:clear
```

After installation, open a product in the administration and enable the custom field **Cargo Flag**. The cargo icon is then displayed on the product detail page in the storefront.

## License

MIT License.

You may use this plugin in commercial and professional projects.
It is provided as an educational example and comes without a warranty and without support.

## Contributing

This plugin is part of the Shopware Academy curriculum.
