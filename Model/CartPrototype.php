<?php

namespace Arthur\Prototype\Model;

use Arthur\Prototype\Api\CartPrototypeInterface;
use Magento\Quote\Model\Quote;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Quote\Model\QuoteFactory;

class CartPrototype implements CartPrototypeInterface 
{

    protected $checkoutSession;
    protected $quoteFactory;
    protected $storeManager;

    public function __construct(
        CheckoutSession $checkoutSession,
        QuoteFactory $quoteFactory,
        StoreManagerInterface $storeManager,
    ) {
        $this->checkoutSession = $checkoutSession;
        $this->quoteFactory = $quoteFactory;
        $this->storeManager = $storeManager;
    }

    public function clone(): Quote {
        
        $currentQuote = $this->checkoutSession->getQuote();
        $store = $this->storeManager->getStore();
        $newQuote = $this->quoteFactory->create();

        $newQuote->setIsActive(true);
        $newQuote->setStoreId($store->getId());
        $newQuote->setWebsiteId($store->getWebsiteId());
        $newQuote->setQuoteCurrencyCode($store->getCurrentCurrencyCode());
        $newQuote->setBaseCurrencyCode($store->getBaseCurrencyCode());
        $newQuote->setCustomerIsGuest(false);

        foreach ($currentQuote->getAllItems() as $item) {
            $product = $item->getProduct();
            $qty = (float) $item->getQty();
            $newQuote->addProduct($product, $qty);
        }

        return $newQuote;
    }
}