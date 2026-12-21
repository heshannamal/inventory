<?php

namespace domain\Facades\PaymentFacade;

use domain\Services\PaymentService\PaymentService;
use Illuminate\Support\Facades\Facade;

/**
 * @method static array checkCardAvailability(array $payment_details)
 * @method static array proceedOnlinePayment(array $payment_details, $order_detail)
 * @method static array getSalesTax($billingData)
 * @method static array refundOnlinePayment(\App\Models\Order $order, float $refundAmount, ?string $refTransactionId = null, ?string $cardLastFour = null, bool $allowVoidFallback = true, ?string $returnNo = null)
 * @method static array voidOnlinePayment(\App\Models\Order $order, string $refTransactionId, ?array $gateway = null)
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

