<?php

namespace domain\Services\PaymentService;

use App\Models\Order;
use App\Models\OrderBillingDetail;
use App\Models\OrderPaymentDetail;
use App\Models\SalesChannel;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use net\authorize\api\contract\v1 as AnetAPI;
use net\authorize\api\controller as AnetController;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    protected $order;
    protected $order_billing_detail;
    protected $order_payment_detail;

    public function __construct()
    {
        $this->order = new Order();
        $this->order_billing_detail = new OrderBillingDetail();
        $this->order_payment_detail = new OrderPaymentDetail();
    }

    public function checkCardAvailability($payment_details)
    {
        $gateway = getPaymentGatewayConfig();

        $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
        $merchantAuthentication->setName($gateway['login_id']);
        $merchantAuthentication->setTransactionKey($gateway['transaction_key']); 

        $cardNumber = preg_replace('/\s+/', '', $payment_details['card_number']);

        // Create the payment data for a credit card
        $creditCard = new AnetAPI\CreditCardType();
        $creditCard->setCardNumber($cardNumber);
        $creditCard->setExpirationDate($payment_details['card_expiry_year'] . "-" . $payment_details['card_expiry_month']);
        $creditCard->setCardCode($payment_details['card_csv']);

        // Add the payment data to a paymentType object
        $paymentOne = new AnetAPI\PaymentType();
        $paymentOne->setCreditCard($creditCard);

        // Create a TransactionRequestType for an Auth Only transaction
        $transactionRequestType = new AnetAPI\TransactionRequestType();
        $transactionRequestType->setTransactionType("authOnlyTransaction");
        
        $amount = $payment_details['amount_to_pay'];
        $transactionRequestType->setAmount($amount);
        $transactionRequestType->setPayment($paymentOne);

        // Assemble the complete transaction request
        $request = new AnetAPI\CreateTransactionRequest();
        $request->setMerchantAuthentication($merchantAuthentication);
        $request->setRefId('ref' . time());
        $request->setTransactionRequest($transactionRequestType);

        // Create the controller and get the response
        $controller = new AnetController\CreateTransactionController($request);
        $response = $controller->executeWithApiResponse($gateway['environment']);

        if ($response != null) {
            $tresponse = $response->getTransactionResponse();

            if ($response->getMessages()->getResultCode() == "Ok") {
                if ($tresponse != null && $tresponse->getMessages() != null) {
                    return [
                        'status' => 'success', 
                        'message' => 'Card is valid and has sufficient balance.', 
                        'transaction_id' => $tresponse->getTransId()
                    ];
                } else {
                    $error_message = 'Transaction Failed';
                    if ($tresponse != null && $tresponse->getErrors() != null) {
                        $error_message = $tresponse->getErrors()[0]->getErrorText();
                    }
                    return ['status' => 'error', 'message' => $error_message];
                }
            } else {
                $error_message = 'Card validation failed.';
                if ($tresponse != null && $tresponse->getErrors() != null) {
                    $error_message = $tresponse->getErrors()[0]->getErrorText();
                } else {
                    if ($response->getMessages() != null && $response->getMessages()->getMessage() != null) {
                        $error_message = $response->getMessages()->getMessage()[0]->getText();
                    }
                }
                return ['status' => 'error', 'message' => $error_message];
            }
        } else {
            return ['status' => 'error', 'message' => 'No response received from the payment gateway.'];
        }
    }

    public function proceedOnlinePayment($payment_details, $order_detail)
    {
        $gateway = getPaymentGatewayConfig();

        $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
        $merchantAuthentication->setName($gateway['login_id']);
        $merchantAuthentication->setTransactionKey($gateway['transaction_key']);

        /* Sandbox Payment Gateway Credentials (Commented out)
        $merchantAuthentication->setName('8pB92xhZck');
        $merchantAuthentication->setTransactionKey('3473R69RQj3f3UnV');
*/
        /* Live Payment Gateway Credentials (Commented out) */
        // $merchantAuthentication->setName('2gEXK4Vvt54');
        // $merchantAuthentication->setTransactionKey('9X8bxT5z9U45uDCT');


        // Set transaction reference ID
        $refId = 'ref' . time();
        $cardNumber = preg_replace('/\s+/', '', $payment_details['card_number']);

        // Create the payment data for a credit card
        $creditCard = new AnetAPI\CreditCardType();
        $creditCard->setCardNumber($cardNumber);
        $creditCard->setExpirationDate($payment_details['card_expiry_year'] . "-" . $payment_details['card_expiry_month']);
        $creditCard->setCardCode($payment_details['card_csv']);

        // Add the payment data to a paymentType object
        $paymentOne = new AnetAPI\PaymentType();
        $paymentOne->setCreditCard($creditCard);

        // Create order information
        $orderPaymentDescription = $payment_details['order_payment_description'] ?? 'Online Order';
        $order = new AnetAPI\OrderType();
        $order->setInvoiceNumber($order_detail->id);
        $order->setDescription($orderPaymentDescription." | Order #".$order_detail->id." Payment");

        // Fetch customer details
        $orderBilling = $this->order_billing_detail->where('order_id', $order_detail->id)->first();

        if (!$orderBilling) {
            return response()->json(['message' => 'Customer billing details not found.', 'status' => 'error']);
        }

        // Set Billing Address
        $orderBillingAddress = new AnetAPI\CustomerAddressType();
        $orderBillingAddress->setFirstName($orderBilling->first_name);
        $orderBillingAddress->setLastName($orderBilling->last_name);
        $orderBillingAddress->setAddress($orderBilling->street ? $orderBilling->address.', '.$orderBilling->street : $orderBilling->address);
        $orderBillingAddress->setCity($orderBilling->city);
        $orderBillingAddress->setState($orderBilling->state);
        $orderBillingAddress->setZip($orderBilling->postal_code);
        $orderBillingAddress->setCountry($orderBilling->country);
        $orderBillingAddress->setPhoneNumber($orderBilling->phone_number);

        if($orderBilling->is_shipping_address_available == 1){
            $shippingDetails['first_name'] = $orderBilling->shipping_first_name ?? null;
            $shippingDetails['last_name'] = $orderBilling->shipping_last_name ?? null;
            $shippingDetails['address'] = $orderBilling->shipping_street ? $orderBilling->shipping_address.', '.$orderBilling->shipping_street : $orderBilling->shipping_address;
            $shippingDetails['city'] = $orderBilling->shipping_city ?? null;
            $shippingDetails['state'] = $orderBilling->shipping_state ?? null;
            $shippingDetails['country'] = $orderBilling->shipping_country ?? null;
            $shippingDetails['postal_code'] = $orderBilling->shipping_postal_code ?? null;
            $shippingDetails['phone_number'] = $orderBilling->shipping_phone_number ?? null;
        } else {
            $shippingDetails['first_name'] = $orderBilling->first_name ?? null;
            $shippingDetails['last_name'] = $orderBilling->last_name ?? null;
            $shippingDetails['address'] = $orderBilling->street ? $orderBilling->address.', '.$orderBilling->street : $orderBilling->address;
            $shippingDetails['city'] = $orderBilling->city ?? null;
            $shippingDetails['state'] = $orderBilling->state ?? null;
            $shippingDetails['country'] = $orderBilling->country ?? null;
            $shippingDetails['postal_code'] = $orderBilling->postal_code ?? null;
            $shippingDetails['phone_number'] = $orderBilling->phone_number ?? null;
        }

        // Set Shipping Address
        $customerShipping = new AnetAPI\CustomerAddressType();
        $customerShipping->setFirstName($shippingDetails['first_name']);
        $customerShipping->setLastName($shippingDetails['last_name']);
        $customerShipping->setAddress($shippingDetails['address']);
        $customerShipping->setCity($shippingDetails['city']);
        $customerShipping->setState($shippingDetails['state']);
        $customerShipping->setZip($shippingDetails['postal_code']);
        $customerShipping->setCountry($shippingDetails['country']);
        $customerShipping->setPhoneNumber($shippingDetails['phone_number']);

        // Customer Data
        $customerData = new AnetAPI\CustomerDataType();
        $customerData->setType("individual");
        $customerData->setId(auth()->user()->id);
        $customerData->setEmail(auth()->user()->email);

        // Create Transaction Request
        $transactionRequestType = new AnetAPI\TransactionRequestType();
        $transactionRequestType->setTransactionType("authCaptureTransaction");
        $transactionRequestType->setAmount($payment_details['amount_to_pay']);
        $transactionRequestType->setOrder($order);
        $transactionRequestType->setPayment($paymentOne);
        $transactionRequestType->setBillTo($orderBillingAddress);
        $transactionRequestType->setShipTo($customerShipping);
        $transactionRequestType->setCustomer($customerData);

        // Assemble Transaction Request
        $requests = new AnetAPI\CreateTransactionRequest();
        $requests->setMerchantAuthentication($merchantAuthentication);
        $requests->setRefId($refId);
        $requests->setTransactionRequest($transactionRequestType);

        // Execute API Call
        $controller = new AnetController\CreateTransactionController($requests);
        $response = $controller->executeWithApiResponse($gateway['environment']); // SANDBOX PRODUCTION

        $salesTaxRatePercent = isset($payment_details['sales_tax_rate']) && $payment_details['sales_tax_rate'] !== ''
            ? round((float) $payment_details['sales_tax_rate'], 2)
            : 0.00;

        $shippingFeeRatePercent = 0.00;
        if (isset($payment_details['shipping_fee_rate']) && $payment_details['shipping_fee_rate'] !== '' && (float) $payment_details['shipping_fee_rate'] > 0) {
            $shippingFeeRatePercent = round((float) $payment_details['shipping_fee_rate'], 2);
        } elseif ($payment_details['sub_total'] > 0 && $payment_details['shipping_fee'] > 0) {
            $shippingFeeRatePercent = round(($payment_details['shipping_fee'] / $payment_details['sub_total']) * 100, 2);
        }

        $order_payment = $this->order_payment_detail;

        $order_payment->order_id = $order_detail->id;
        $order_payment->order_billing_detail_id = $orderBilling->id;
        $order_payment->payment_method_id = 2;
        $order_payment->card_type_id = $payment_details['card_type'];
        $order_payment->card_holder_name = $payment_details['card_holder_name'];
        // $order_payment->card_number = Hash::make($payment_details['card_number']);
        $order_payment->card_last_four_digit = substr($payment_details['card_number'], -4);
        // $order_payment->card_expiry_month = $payment_details['card_expiry_month'];
        // $order_payment->card_expiry_year = $payment_details['card_expiry_year'];
        // $order_payment->card_csv = Hash::make($payment_details['card_csv']);
        $order_payment->sub_total = $payment_details['sub_total'];
        $order_payment->shipping_fee_rate = $shippingFeeRatePercent;
        $order_payment->shipping_fee = $payment_details['shipping_fee'];
        $order_payment->sales_tax_rate = $salesTaxRatePercent;
        $order_payment->sales_tax = $payment_details['sales_tax'];
        $order_payment->invoice_total = $payment_details['invoice_total'];
        $order_payment->processing_fee = $payment_details['processing_fee'];
        $order_payment->paid_amount = $payment_details['amount_to_pay'];
        $order_payment->transaction_response_code = 0;
        $order_payment->save();

        $paymentReceiptData = [
            'order_id' => $order_detail->id,
            'customer_id' => $orderBilling->id,
            'transaction_record_id' => $order_payment->id,
        ];


        if ($response != null) {
            if ($response->getMessages()->getResultCode() == "Ok") {
                $tresponse = $response->getTransactionResponse();

                if ($tresponse != null && $tresponse->getMessages() != null) {
                    // Payment Success
                    $message_text = $tresponse->getMessages()[0]->getDescription() . "Order #: " . $order_detail->id;

                    $order_payment->transaction_id = $tresponse->getTransId();
                    $order_payment->transaction_account_number = $tresponse->getAccountNumber();
                    $order_payment->transaction_account_type = $tresponse->getAccountType();
                    $order_payment->transaction_response_code = $tresponse->getResponseCode();
                    $order_payment->update();

                    $order_detail->update(['payment_status' => 1]);

                    // $this->emailPaymentReceipt($paymentReceiptData);

                    // return response()->json(['message' => $message_text, 'status' => 'success']);
                    return ['message' => $message_text, 'status' => 'success'];

                } else {
                    $order_payment->transaction_id = $tresponse->getTransId();
                    $order_payment->transaction_response_code = $tresponse->getResponseCode();
                    $order_payment->update();

                    // Failed Transaction
                    if ($tresponse->getErrors() != null) {
                        $message_text = $tresponse->getErrors()[0]->getErrorText();
                    }
                    // return response()->json(['message' => $message_text, 'status' => 'error']);
                    return ['message' => $message_text, 'status' => 'error'];

                }
            } else {
                // API Error
                $message_text = 'Payment gateway error, please try again.';
                $tresponse = $response->getTransactionResponse();

                $order_payment->transaction_id = $tresponse->getTransId();
                $order_payment->transaction_response_code = $tresponse->getResponseCode();
                $order_payment->update();

                if ($tresponse != null && $tresponse->getErrors() != null) {
                    $message_text = $tresponse->getErrors()[0]->getErrorText();
                } else {
                    $message_text = $response->getMessages()->getMessage()[0]->getText();
                }
                // return response()->json(['message' => $message_text, 'status' => 'error']);
                return ['message' => $message_text, 'status' => 'error'];
            }
        } else {
            // No Response from API
            $message_text = "No response from payment gateway.";
            // return response()->json(['message' => $message_text, 'status' => 'error']);
            return ['message' => $message_text, 'status' => 'error'];
        }
    }

    public function getSalesTax($billingData)
    {
        try {
            if (!$billingData) {
                return [
                    'success' => false,
                    'message' => 'No billing or shipping data provided.',
                    'tax_rate' => 0,
                    'tax_percentage' => '0%',
                    'state_rate' => 0,
                    'local_rate' => 0,
                ];
            }

            $isShippingAvailable = is_array($billingData)
                ? (!empty($billingData['is_shipping_address_available']))
                : (!empty($billingData->is_shipping_address_available));

            $addressParts = [];
            $streetAddress = '';
            $city = '';
            $zip = '';

            if ($isShippingAvailable) {
                $shippingAddr = is_array($billingData) ? ($billingData['shipping_address'] ?? null) : ($billingData->shipping_address ?? null);
                $shippingStreet = is_array($billingData) ? ($billingData['shipping_street'] ?? null) : ($billingData->shipping_street ?? null);
                $shippingCity = is_array($billingData) ? ($billingData['shipping_city'] ?? null) : ($billingData->shipping_city ?? null);
                $shippingState = is_array($billingData) ? ($billingData['shipping_state'] ?? null) : ($billingData->shipping_state ?? null);
                $shippingZip = is_array($billingData) ? ($billingData['shipping_postal_code'] ?? null) : ($billingData->shipping_postal_code ?? null);

                $addressParts = [
                    $shippingAddr,
                    $shippingStreet,
                    $shippingCity,
                    $shippingState,
                    $shippingZip,
                ];

                $streetAddress = implode(', ', array_filter(array_map('trim', [(string) $shippingAddr, (string) $shippingStreet])));
                $city = trim((string) $shippingCity);
                $zip = trim((string) $shippingZip);
            }

            $filteredParts = array_values(array_filter(array_map(function ($part) {
                return is_string($part) ? trim($part) : $part;
            }, $addressParts), function ($part) {
                return !empty($part);
            }));

            // Fallback to billing address if shipping address is empty
            if (empty($filteredParts)) {
                $billingAddr = is_array($billingData) ? ($billingData['address'] ?? null) : ($billingData->address ?? null);
                $billingStreet = is_array($billingData) ? ($billingData['street'] ?? null) : ($billingData->street ?? null);
                $billingCity = is_array($billingData) ? ($billingData['city'] ?? null) : ($billingData->city ?? null);
                $billingState = is_array($billingData) ? ($billingData['state'] ?? null) : ($billingData->state ?? null);
                $billingZip = is_array($billingData) ? ($billingData['postal_code'] ?? null) : ($billingData->postal_code ?? null);

                $billingParts = [
                    $billingAddr,
                    $billingStreet,
                    $billingCity,
                    $billingState,
                    $billingZip,
                ];

                $filteredParts = array_values(array_filter(array_map(function ($part) {
                    return is_string($part) ? trim($part) : $part;
                }, $billingParts), function ($part) {
                    return !empty($part);
                }));

                $streetAddress = implode(', ', array_filter(array_map('trim', [(string) $billingAddr, (string) $billingStreet])));
                $city = trim((string) $billingCity);
                $zip = trim((string) $billingZip);
            }

            if (empty($filteredParts)) {
                return [
                    'success' => false,
                    'message' => 'Address is required to calculate sales tax.',
                    'tax_rate' => 0,
                    'tax_percentage' => '0%',
                    'state_rate' => 0,
                    'local_rate' => 0,
                ];
            }

            $address = implode(', ', $filteredParts);
            $cacheKey = 'sales_tax_' . md5(strtolower($address));

            if (Cache::has($cacheKey)) {
                return Cache::get($cacheKey);
            }

            if (strtolower($city) === 'california') {
                $result = $this->getSalesTaxFromCdtfa($streetAddress, $city, $zip, $address);
            } else {
                $result = $this->getSalesTaxFromGeoverio($address);
            }

            // Only cache resolved rates for 24 hours
            if (!empty($result['success']) && ($result['status'] ?? null) === 'resolved') {
                Cache::put($cacheKey, $result, now()->addDay());
            }

            return $result;

        } catch (\Throwable $e) {
            Log::error('Sales tax calculation error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'tax_rate' => 0,
                'tax_percentage' => '0%',
                'state_rate' => 0,
                'local_rate' => 0,
            ];
        }
    }

    public function getSalesTaxFromCdtfa($streetAddress, $city = '', $zip = '', $fullAddress = '')
    {
        try {
            $apiUrl = 'https://services.maps.cdtfa.ca.gov/api/taxrate/GetRateByAddress';

            $response = Http::withHeaders([
                'accept' => 'application/json',
            ])
                ->timeout(10)
                ->get($apiUrl, [
                    'Address' => $streetAddress,
                    'City' => $city,
                    'Zip' => $zip,
                ]);

            if ($response->failed()) {
                $errorDetail = $response->json()['errors'][0]['message'] ?? $response->body();
                Log::error('CDTFA Sales Tax API request failed: ' . $errorDetail);
                return [
                    'success' => false,
                    'message' => 'Sales tax API unavailable: ' . $errorDetail,
                    'tax_rate' => 0,
                    'tax_percentage' => '0%',
                    'state_rate' => 0,
                    'local_rate' => 0,
                ];
            }

            $data = $response->json();

            if (!empty($data['errors']) || empty($data['taxRateInfo'][0])) {
                $errorMessage = $data['errors'][0]['message'] ?? 'No sales tax rate data returned.';
                $addressLabel = $fullAddress ?: trim($streetAddress . ', ' . $city . ' ' . $zip);
                Log::warning('CDTFA Sales Tax API returned no rate data for address (' . $addressLabel . '): ' . $errorMessage);
                return [
                    'success' => false,
                    'message' => $errorMessage,
                    'tax_rate' => 0,
                    'tax_percentage' => '0%',
                    'state_rate' => 0,
                    'local_rate' => 0,
                ];
            }

            $rateData = $data['taxRateInfo'][0];
            $taxRate = isset($rateData['rate']) ? (float) $rateData['rate'] : 0.0;
            $taxPercentage = round($taxRate * 100, 2) . '%';
            $stateRate = 0.0;
            $localRate = 0.0;

            return [
                'success' => true,
                'status' => 'resolved',
                'tax_rate' => $taxRate,
                'tax_percentage' => $taxPercentage,
                'state_rate' => $stateRate,
                'local_rate' => $localRate,
                'breakdown' => $rateData,
                'geocode_info' => $data['geocodeInfo'] ?? [],
            ];
        } catch (\Throwable $e) {
            Log::error('CDTFA Sales tax calculation error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'tax_rate' => 0,
                'tax_percentage' => '0%',
                'state_rate' => 0,
                'local_rate' => 0,
            ];
        }
    }

    public function getSalesTaxFromGeoverio($address)
    {
        try {
            $apiKey = config('services.geoverio.key');
            $apiUrl = config('services.geoverio.url', 'https://tax.geoverio.com/v1/tax');

            if (empty($apiKey) || $apiKey === 'your_free_api_key') {
                Log::warning('Geoverio API key is not configured or is using placeholder.');
                return [
                    'success' => false,
                    'message' => 'Sales tax service is not configured.',
                    'tax_rate' => 0,
                    'tax_percentage' => '0%',
                    'state_rate' => 0,
                    'local_rate' => 0,
                ];
            }

            $response = Http::withToken($apiKey)
                ->timeout(10)
                ->get($apiUrl, [
                    'address' => $address,
                ]);

            if ($response->failed()) {
                $errorDetail = $response->json()['detail'] ?? $response->body();
                Log::error('Geoverio Sales Tax API request failed: ' . $errorDetail);
                return [
                    'success' => false,
                    'message' => 'Sales tax API unavailable: ' . ($response->json()['detail'] ?? 'Request failed'),
                    'tax_rate' => 0,
                    'tax_percentage' => '0%',
                    'state_rate' => 0,
                    'local_rate' => 0,
                ];
            }

            $data = $response->json();
            $rateData = $data['rate'] ?? null;

            if (!$rateData) {
                Log::warning('Geoverio Sales Tax API returned no rate data for address: ' . $address);
                return [
                    'success' => false,
                    'message' => 'No sales tax rate data returned.',
                    'tax_rate' => 0,
                    'tax_percentage' => '0%',
                    'state_rate' => 0,
                    'local_rate' => 0,
                ];
            }

            $taxRate = isset($rateData['total_rate']) ? (float) $rateData['total_rate'] : 0.0;
            $taxPercentage = $rateData['total_percent'] ?? (round($taxRate * 100, 2) . '%');
            $stateRate = isset($rateData['state_rate']) ? (float) $rateData['state_rate'] : 0.0;
            $localRate = isset($rateData['local_rate']) ? (float) $rateData['local_rate'] : 0.0;

            return [
                'success' => true,
                'status' => $rateData['status'] ?? 'resolved',
                'tax_rate' => $taxRate,
                'tax_percentage' => $taxPercentage,
                'state_rate' => $stateRate,
                'local_rate' => $localRate,
                'breakdown' => $rateData['breakdown'] ?? [],
            ];
        } catch (\Throwable $e) {
            Log::error('Geoverio Sales tax calculation error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'tax_rate' => 0,
                'tax_percentage' => '0%',
                'state_rate' => 0,
                'local_rate' => 0,
            ];
        }
    }

    /**
     * Issue a refund (or void if the original transaction has not settled yet) via Authorize.Net.
     */
    public function refundOnlinePayment(
        Order $order,
        float $refundAmount,
        ?string $refTransactionId = null,
        ?string $cardLastFour = null,
        bool $allowVoidFallback = true,
        ?string $returnNo = null
    ): array {
        $refundAmount = round($refundAmount, 2);
        if ($refundAmount <= 0) {
            return [
                'status' => 'error',
                'action' => 'refund',
                'message' => 'Refund amount must be greater than zero.',
            ];
        }

        $orderPayment = $order->orderPaymentDetail
            ?? OrderPaymentDetail::where('order_id', $order->id)->latest('id')->first();

        $transId = trim((string) ($refTransactionId ?: ($orderPayment->transaction_id ?? '')));
        $lastFour = preg_replace(
            '/\D/',
            '',
            (string) ($cardLastFour ?: ($orderPayment->card_last_four_digit ?? $order->card_last_four ?? ''))
        );
        if (strlen($lastFour) > 4) {
            $lastFour = substr($lastFour, -4);
        }

        if ($transId === '') {
            return [
                'status' => 'error',
                'action' => 'refund',
                'message' => 'Original Authorize.Net transaction ID not found on this order.',
            ];
        }

        if (strlen($lastFour) !== 4) {
            return [
                'status' => 'error',
                'action' => 'refund',
                'message' => 'Original card last 4 digits are required to issue an Authorize.Net refund.',
            ];
        }

        try {
            $gateway = getPaymentGatewayConfig();

            $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
            $merchantAuthentication->setName($gateway['login_id']);
            $merchantAuthentication->setTransactionKey($gateway['transaction_key']);

            $creditCard = new AnetAPI\CreditCardType();
            $creditCard->setCardNumber($lastFour);
            $creditCard->setExpirationDate('XXXX');

            $paymentOne = new AnetAPI\PaymentType();
            $paymentOne->setCreditCard($creditCard);

            $anetOrder = new AnetAPI\OrderType();
            $anetOrder->setInvoiceNumber((string) $order->id);
            $anetOrder->setDescription(
                'Refund' . ($returnNo ? ' ' . $returnNo : '') . ' | Order #' . $order->id
            );

            $transactionRequestType = new AnetAPI\TransactionRequestType();
            $transactionRequestType->setTransactionType('refundTransaction');
            $transactionRequestType->setAmount(number_format($refundAmount, 2, '.', ''));
            $transactionRequestType->setPayment($paymentOne);
            $transactionRequestType->setRefTransId($transId);
            $transactionRequestType->setOrder($anetOrder);

            $request = new AnetAPI\CreateTransactionRequest();
            $request->setMerchantAuthentication($merchantAuthentication);
            $request->setRefId('ret_' . $order->id . '_' . time());
            $request->setTransactionRequest($transactionRequestType);

            $controller = new AnetController\CreateTransactionController($request);
            $response = $controller->executeWithApiResponse($gateway['environment']);

            if ($response === null) {
                return [
                    'status' => 'error',
                    'action' => 'refund',
                    'message' => 'No response received from Authorize.Net gateway.',
                ];
            }

            $tresponse = $response->getTransactionResponse();

            if (
                $response->getMessages()->getResultCode() === 'Ok'
                && $tresponse !== null
                && $tresponse->getMessages() !== null
            ) {
                return [
                    'status' => 'success',
                    'action' => 'refund',
                    'transaction_id' => (string) $tresponse->getTransId(),
                    'response_code' => (string) $tresponse->getResponseCode(),
                    'message' => (string) ($tresponse->getMessages()[0]->getDescription() ?? 'Refund processed successfully.'),
                ];
            }

            $errorCode = null;
            $errorMessage = 'Authorize.Net refund failed.';
            if ($tresponse !== null && $tresponse->getErrors() !== null && isset($tresponse->getErrors()[0])) {
                $errorCode = (string) $tresponse->getErrors()[0]->getErrorCode();
                $errorMessage = (string) $tresponse->getErrors()[0]->getErrorText();
            } elseif ($response->getMessages() !== null && $response->getMessages()->getMessage() !== null) {
                $errorCode = (string) $response->getMessages()->getMessage()[0]->getCode();
                $errorMessage = (string) $response->getMessages()->getMessage()[0]->getText();
            }

            // Authorize.Net error code 54 = referenced transaction has not settled yet.
            // If this is a full-amount refund and void fallback is allowed, void the unsettled transaction.
            $originalPaid = round((float) ($orderPayment->paid_amount ?? $order->paid_amount ?? $order->invoice_total ?? 0), 2);
            if ($errorCode === '54') {
                if ($allowVoidFallback && $originalPaid > 0 && abs($refundAmount - $originalPaid) <= 0.02) {
                    return $this->voidOnlinePayment($order, $transId, $gateway);
                }

                return [
                    'status' => 'error',
                    'action' => 'refund',
                    'error_code' => '54',
                    'response_code' => $tresponse ? (string) $tresponse->getResponseCode() : null,
                    'message' => 'The original Authorize.Net transaction has not settled yet (code 54). Partial refunds require batch settlement first; please retry after settlement or use a manual refund.',
                ];
            }

            Log::warning('Authorize.Net refund rejected', [
                'order_id' => $order->id,
                'ref_trans_id' => $transId,
                'amount' => $refundAmount,
                'error_code' => $errorCode,
                'message' => $errorMessage,
            ]);

            return [
                'status' => 'error',
                'action' => 'refund',
                'error_code' => $errorCode,
                'response_code' => $tresponse ? (string) $tresponse->getResponseCode() : null,
                'message' => $errorMessage,
            ];
        } catch (\Throwable $e) {
            Log::error('Authorize.Net refund exception for Order #' . $order->id . ': ' . $e->getMessage());

            return [
                'status' => 'error',
                'action' => 'refund',
                'message' => 'Payment gateway error: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Void an unsettled Authorize.Net transaction (used as automatic fallback for full same-day refunds).
     */
    public function voidOnlinePayment(Order $order, string $refTransactionId, ?array $gateway = null): array
    {
        try {
            $gateway = $gateway ?: getPaymentGatewayConfig();

            $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
            $merchantAuthentication->setName($gateway['login_id']);
            $merchantAuthentication->setTransactionKey($gateway['transaction_key']);

            $transactionRequestType = new AnetAPI\TransactionRequestType();
            $transactionRequestType->setTransactionType('voidTransaction');
            $transactionRequestType->setRefTransId($refTransactionId);

            $request = new AnetAPI\CreateTransactionRequest();
            $request->setMerchantAuthentication($merchantAuthentication);
            $request->setRefId('void_' . $order->id . '_' . time());
            $request->setTransactionRequest($transactionRequestType);

            $controller = new AnetController\CreateTransactionController($request);
            $response = $controller->executeWithApiResponse($gateway['environment']);

            if ($response === null) {
                return [
                    'status' => 'error',
                    'action' => 'void',
                    'message' => 'No response received from Authorize.Net when attempting void.',
                ];
            }

            $tresponse = $response->getTransactionResponse();
            if (
                $response->getMessages()->getResultCode() === 'Ok'
                && $tresponse !== null
                && $tresponse->getMessages() !== null
            ) {
                return [
                    'status' => 'success',
                    'action' => 'void',
                    'transaction_id' => (string) ($tresponse->getTransId() ?: $refTransactionId),
                    'response_code' => (string) $tresponse->getResponseCode(),
                    'message' => 'Original unsettled transaction was voided via Authorize.Net.',
                ];
            }

            $errorMessage = 'Authorize.Net void failed.';
            if ($tresponse !== null && $tresponse->getErrors() !== null && isset($tresponse->getErrors()[0])) {
                $errorMessage = (string) $tresponse->getErrors()[0]->getErrorText();
            }

            return [
                'status' => 'error',
                'action' => 'void',
                'response_code' => $tresponse ? (string) $tresponse->getResponseCode() : null,
                'message' => $errorMessage,
            ];
        } catch (\Throwable $e) {
            Log::error('Authorize.Net void exception for Order #' . $order->id . ': ' . $e->getMessage());

            return [
                'status' => 'error',
                'action' => 'void',
                'message' => 'Payment gateway void error: ' . $e->getMessage(),
            ];
        }
    }
}

