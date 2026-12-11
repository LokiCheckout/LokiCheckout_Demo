<?php declare(strict_types=1);

namespace LokiCheckout\Demo\Util;

use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Catalog\Model\ResourceModel\Product\Collection as ProductCollection;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;
use Magento\Framework\Data\Collection;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Store\Model\StoreManagerInterface;

class ProductFromConfig
{
    public function __construct(
        private ProductCollectionFactory $productCollectionFactory,
        private StoreManagerInterface $storeManager,
        private Visibility $visibility,
    ) {
    }

    /**
     * Only returns products that are enabled, visible, assigned to the current website and salable
     *
     * @throws NoSuchEntityException
     */
    public function execute(): ProductInterface
    {
        $product = $this->getFirstAllowedProduct($this->getCollection(true));
        if ($product instanceof ProductInterface) {
            return $product;
        }

        $product = $this->getFirstAllowedProduct($this->getCollection(false));
        if ($product instanceof ProductInterface) {
            return $product;
        }

        throw new NoSuchEntityException(__('No product found.'));
    }

    private function getCollection(bool $filterByStockItem): ProductCollection
    {
        $store = $this->storeManager->getStore();

        $collection = $this->productCollectionFactory->create();
        $collection->setStoreId((int)$store->getId());
        $collection->addStoreFilter($store);
        $collection->addWebsiteFilter([(int)$store->getWebsiteId()]);
        $collection->addAttributeToSelect('*');
        $collection->addAttributeToFilter(ProductInterface::STATUS, Status::STATUS_ENABLED);
        $collection->addAttributeToFilter(
            ProductInterface::VISIBILITY,
            ['in' => $this->visibility->getVisibleInSiteIds()]
        );

        if ($filterByStockItem) {
            $collection->joinField(
                'is_in_stock',
                'cataloginventory_stock_item',
                'is_in_stock',
                'product_id=entity_id',
                '{{table}}.stock_id=1',
                'left'
            );
            $collection->addFieldToFilter('is_in_stock', 1);
        }

        $collection->setOrder('entity_id', Collection::SORT_ORDER_ASC);
        $collection->setPageSize(10);
        $collection->setCurPage(1);

        return $collection;
    }

    private function getFirstAllowedProduct(ProductCollection $collection): ?ProductInterface
    {
        foreach ($collection as $product) {
            /** @var Product $product */
            if ($product->isSalable()) {
                return $product;
            }
        }

        return null;
    }
}
