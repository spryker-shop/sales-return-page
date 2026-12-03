<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\SalesReturnPage;

use Spryker\Service\Barcode\BarcodeServiceInterface;
use Spryker\Yves\Kernel\AbstractBundleDependencyProvider;
use Spryker\Yves\Kernel\Container;
use SprykerShop\Yves\SalesReturnPage\Dependency\Client\SalesReturnPageToCustomerClientBridge;
use SprykerShop\Yves\SalesReturnPage\Dependency\Client\SalesReturnPageToSalesClientBridge;
use SprykerShop\Yves\SalesReturnPage\Dependency\Client\SalesReturnPageToSalesReturnClientBridge;
use SprykerShop\Yves\SalesReturnPage\Dependency\Client\SalesReturnPageToSalesReturnSearchClientBridge;
use SprykerShop\Yves\SalesReturnPage\Dependency\Client\SalesReturnPageToStoreClientBridge;

/**
 * @method \SprykerShop\Yves\SalesReturnPage\SalesReturnPageConfig getConfig()
 */
class SalesReturnPageDependencyProvider extends AbstractBundleDependencyProvider
{
    public const string CLIENT_SALES_RETURN = 'CLIENT_SALES_RETURN';

    public const string CLIENT_SALES_RETURN_SEARCH = 'CLIENT_SALES_RETURN_SEARCH';

    public const string CLIENT_CUSTOMER = 'CLIENT_CUSTOMER';

    public const string CLIENT_SALES = 'CLIENT_SALES';

    public const string CLIENT_STORE = 'CLIENT_STORE';

    public const string SERVICE_BARCODE = 'SERVICE_BARCODE';

    public const string PLUGINS_RETURN_CREATE_FORM_HANDLER = 'PLUGINS_RETURN_CREATE_FORM_HANDLER';

    public function provideDependencies(Container $container): Container
    {
        $container = parent::provideDependencies($container);

        $container = $this->addSalesReturnClient($container);
        $container = $this->addSalesReturnSearchClient($container);
        $container = $this->addSalesClient($container);
        $container = $this->addCustomerClient($container);
        $container = $this->addStoreClient($container);
        $container = $this->addBarcodeService($container);

        $container = $this->addReturnCreateFormHandlerPlugins($container);

        return $container;
    }

    protected function addSalesReturnClient(Container $container): Container
    {
        $container->set(static::CLIENT_SALES_RETURN, function (Container $container) {
            return new SalesReturnPageToSalesReturnClientBridge(
                $container->getLocator()->salesReturn()->client(),
            );
        });

        return $container;
    }

    protected function addSalesClient(Container $container): Container
    {
        $container->set(static::CLIENT_SALES, function (Container $container) {
            return new SalesReturnPageToSalesClientBridge(
                $container->getLocator()->sales()->client(),
            );
        });

        return $container;
    }

    protected function addCustomerClient(Container $container): Container
    {
        $container->set(static::CLIENT_CUSTOMER, function (Container $container) {
            return new SalesReturnPageToCustomerClientBridge(
                $container->getLocator()->customer()->client(),
            );
        });

        return $container;
    }

    protected function addStoreClient(Container $container): Container
    {
        $container->set(static::CLIENT_STORE, function (Container $container) {
            return new SalesReturnPageToStoreClientBridge(
                $container->getLocator()->store()->client(),
            );
        });

        return $container;
    }

    protected function addBarcodeService(Container $container): Container
    {
        $container->set(static::SERVICE_BARCODE, function (Container $container): BarcodeServiceInterface {
            return $container->getLocator()->barcode()->service();
        });

        return $container;
    }

    protected function addReturnCreateFormHandlerPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_RETURN_CREATE_FORM_HANDLER, function () {
            return $this->getReturnCreateFormHandlerPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return array<\SprykerShop\Yves\SalesReturnPageExtension\Dependency\Plugin\ReturnCreateFormHandlerPluginInterface>
     */
    protected function getReturnCreateFormHandlerPlugins(): array
    {
        return [];
    }

    protected function addSalesReturnSearchClient(Container $container): Container
    {
        $container->set(static::CLIENT_SALES_RETURN_SEARCH, function (Container $container) {
            return new SalesReturnPageToSalesReturnSearchClientBridge(
                $container->getLocator()->salesReturnSearch()->client(),
            );
        });

        return $container;
    }
}
