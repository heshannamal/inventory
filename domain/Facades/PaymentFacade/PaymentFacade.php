<?php

namespace domain\Facades\PaymentFacade;

use domain\Services\PaymentService\PaymentService;
use Illuminate\Support\Facades\Facade;

/**
 * @method static array checkCardAvailability(array $payment_details)
 * @method static array proceedOnlinePayment(array $payment_details, $order_detail)
 * @method static array getSalesTax($billingData)
 *
 * @see \domain\Services\PaymentService\PaymentService
 */
class PaymentFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return PaymentService::class;
    }
}

