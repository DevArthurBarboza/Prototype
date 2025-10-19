<?php 

namespace Arthur\Prototype\Controller\Share;

use Arthur\Prototype\Model\CartPrototype;
use Exception;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\ResponseFactory;
use Psr\Log\LoggerInterface;

class Quote implements HttpPostActionInterface
{

    private $cartPrototype;

    private $customerRepository;

    private $request;

    private $response;

    private $logger;

    public function __construct(
        CartPrototype $cartPrototype,
        CustomerRepositoryInterface $customerRepository,
        RequestInterface $request,
        ResponseFactory $response,
        LoggerInterface $logger
    ) {
        $this->customerRepository = $customerRepository;
        $this->request = $request;
        $this->cartPrototype = $cartPrototype;
        $this->response = $response;
        $this->logger = $logger;
    }

    public function execute()
    {
        $customerId = $this->request->getParam('customer_id');
        if (!$customerId) {
            throw new Exception('Erro para obter id do cliente');
        }

        $this->logger->debug('Customer Id: ' . $customerId);

        $response = $this->response->create(['success' => true]);

        echo "1\n";

        $clonedQuote = $this->cartPrototype->clone();

        $this->logger->debug('Quote Data Before: ');
        $this->logger->debug(print_r($clonedQuote->getData(), true));

        echo "2\n";
        $customer = $this->customerRepository->getById($customerId);
        $clonedQuote->setCustomer($customer);
        $clonedQuote->setCustomerEmail($customer->getEmail());

        $this->logger->debug('Quote Data After: ');
        $this->logger->debug(print_r($clonedQuote->getData(), true));
        echo "3\n";
        $clonedQuote->collectTotals();
        $quote = $clonedQuote->save();

        $this->logger->debug('Quote Data Final: ');
        $this->logger->debug(print_r($quote->getData(), true));

        echo "4\n";
        return $response;
    }
}