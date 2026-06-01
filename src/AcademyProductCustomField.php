<?php declare(strict_types=1);

namespace Academy;

use Shopware\Core\Framework\Context;
use Shopware\Core\Framework\Plugin;
use Shopware\Core\Framework\Plugin\Context\InstallContext;
use Shopware\Core\Framework\Plugin\Context\UninstallContext;
use Academy\Service\CustomFieldsInstaller;

class AcademyProductCustomField extends Plugin
{
    public function install(InstallContext $installContext): void
    {
        parent::install($installContext);

        $this->installCustomFields($installContext->getContext());
    }

    public function uninstall(UninstallContext $uninstallContext): void
    {
        parent::uninstall($uninstallContext);

        if ($uninstallContext->keepUserData()) {
            return;
        }

        $this->uninstallCustomFields($uninstallContext->getContext());
    }

    private function installCustomFields(Context $context): void
    {
        $customFieldsInstaller = new CustomFieldsInstaller(
            $this->container->get('custom_field_set.repository')
        );

        $customFieldsInstaller->install($context);
    }

    private function uninstallCustomFields(Context $context): void
    {
        $customFieldsInstaller = new CustomFieldsInstaller(
            $this->container->get('custom_field_set.repository')
        );

        $customFieldsInstaller->uninstall($context);
    }
}
