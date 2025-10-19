<?php 

namespace Arthur\Prototype\Api;

use Magento\Quote\Model\Quote;

interface CartPrototypeInterface {
    public function clone() : Quote;
}