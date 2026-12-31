# alireza/payment

A Laravel package for online payments with **Zibal**, **Zarinpal**, **Paymento (crypto)** and **Aqaye Pardakht** behind one common
interface, with a dedicated log channel and support for custom gateways.

- PHP `^8.2`, Laravel 11 / 12 / 13
- Namespace: `Alireza\Payment`
- Facade: `Payment`

Persian version: [README.md](README.fa.md)

---

## Installation

The package is used inside the project as a path repository. In the project's `composer.json`:

```json
{
    "repositories": [
        {
           "type": "vcs",
           "url": "https://github.com/your-username/your-private-repo.git"
       }
    ],
    "require": {
        "alireza/payment": "v1.0.0"
    }
}
```

Then run:

```bash
composer update alireza/payment
```

The service provider and facade are registered through package auto-discovery.

> In Docker, the `packages/` directory must be copied into the image before `composer install` runs.

### Publish the config file (optional)

```bash
php artisan vendor:publish --tag=payment-config
```

The package works without publishing; values are read from `.env`.

---

## Environment variables

```dotenv
PAYMENT_DEFAULT_GATEWAY=zibal

# HTTP
PAYMENT_HTTP_RETRY=3
PAYMENT_HTTP_RETRY_SLEEP_MS=200
PAYMENT_HTTP_TIMEOUT=15

# Logging
PAYMENT_LOG_ENABLED=true
PAYMENT_LOG_CHANNEL=payment
PAYMENT_LOG_DAYS=30
PAYMENT_LOG_LEVEL=debug
PAYMENT_LOG_PAYLOAD=true

# Zibal
ZIBAL_MERCHANT_ID=
ZIBAL_CALLBACK_URL=https://example.com/payment/callback/zibal
ZIBAL_SANDBOX=false
ZIBAL_LAZY=true
ZIBAL_ALLOWED_CARDS=            # comma separated card numbers (optional)

# Zarinpal
ZARINPAL_MERCHANT_ID=
ZARINPAL_CALLBACK_URL=https://example.com/payment/callback/zarinpal
ZARINPAL_SANDBOX=false
ZARINPAL_AMOUNT_MULTIPLIER=10   # Toman -> Rial

# Paymento
PAYMENTO_API_KEY=
PAYMENTO_SECRET_KEY=
PAYMENTO_CALLBACK_URL=https://example.com/payment/callback/paymento
PAYMENTO_FIAT_CURRENCY=USD
PAYMENTO_RISK_SPEED=1

# Aqaye Pardakht
AQAYEPARDAKHT_PIN=
AQAYEPARDAKHT_CALLBACK_URL=https://example.com/payment/callback/aqayepardakht
AQAYEPARDAKHT_SANDBOX=false
AQAYEPARDAKHT_CALLBACK_METHOD=GET
AQAYEPARDAKHT_CARD_NUMBER=          # optional 16-digit card allowed to pay
```

Each gateway's `base_url` and `payment_url` can also be overridden (`ZIBAL_BASE_URL`, `ZARINPAL_PAYMENT_URL`, ...).

| Gateway  | Main keys in `config/payment.php`                                         |
|----------|---------------------------------------------------------------------------|
| zibal           | `merchant_id`, `callback_url`, `sandbox`, `allowed_cards`, `zibal_lazy`     |
| zarinpal        | `merchant_id`, `callback_url`, `sandbox`, `currency`, `amount_multiplier`   |
| paymento        | `api_key`, `secret_key`, `callback_url`, `fiat_currency`, `risk_speed`      |
| aqayepardakht   | `pin`, `callback_url`, `sandbox`, `callback_method`, `card_number`          |

**Sandbox mode:** `ZIBAL_SANDBOX=true` uses the `zibal` test merchant; `ZARINPAL_SANDBOX=true` uses Zarinpal's sandbox
URL and test merchant; `AQAYEPARDAKHT_SANDBOX=true` sends pin `sandbox` and redirects to `/startpay/sandbox/{transid}`.

---

## Quick start

### 1) Create a payment request

Amounts are always **in Toman**; the driver converts to Rial where the gateway needs it.

```php
use Alireza\Payment\Data\Invoice;
use Alireza\Payment\Exceptions\PaymentRequestFailException;
use Alireza\Payment\Facades\Payment;

$invoice = new Invoice(
    amount: 150_000,              // Toman
    mobile: '09120000000',
    orderId: (string) $order->id,
    description: "Order {$order->id}",
);

try {
    $gateway  = Payment::gateway('zibal');   // or zarinpal / paymento / aqayepardakht
    $response = $gateway->payRequest($invoice);

    // Store the transaction id so you can find the order in the callback
    $order->update(['transaction_id' => $response->transactionId]);

    return redirect()->away($gateway->paymentLink($response));
} catch (PaymentRequestFailException $e) {
    report($e);
    // $e->getGatewayResponse() -> Illuminate\Http\Client\Response
}
```

`PaymentRequestResponse` exposes `transactionId`, `result` and `message`.

If you omit the gateway name, the default gateway (`PAYMENT_DEFAULT_GATEWAY`) is used: `Payment::gateway()`.

### 2) Verify a payment (callback)

```php
use Alireza\Payment\Exceptions\PaymentVerifyException;

try {
    $result = Payment::gateway('zibal')->verify($trackId);

    $result->getRefCode();     // reference / tracking number
    $result->getOrigin();      // payer card number
    $result->getMessage();
    $result->getResultCode();
    $result->getResultLabel(); // human readable result
} catch (PaymentVerifyException $e) {
    // payment was not verified
    $httpOk = $e->getGatewayResponse()->ok();
}
```

Every unsuccessful result (including "already verified") throws `PaymentVerifyException`.

#### Callback parameters per gateway

| Gateway        | Callback parameters                                                                  | Id used for verify |
|----------------|--------------------------------------------------------------------------------------|--------------------|
| Zibal          | `success`, `status`, `trackId`, `orderId`                                            | `trackId`          |
| Zarinpal       | `Authority`, `Status` (`OK`/`NOK`)                                                   | `Authority`        |
| Paymento       | `Token`, `PaymentId` + header `X-HMAC-SHA256-SIGNATURE`                              | `Token`            |
| Aqaye Pardakht | `transid`, `status`, `tracking_number`, `cardnumber`, `invoice_id`, `bank`           | `transid`          |

Check the callback status before calling `verify` (for example `success == 1` for Zibal, `Status == OK` for Zarinpal, or `status == 1` for Aqaye Pardakht).

### Zarinpal and Aqaye Pardakht: pass the invoice when verifying

Zarinpal and Aqaye Pardakht need the amount to verify:

```php
$result = Payment::gateway('zarinpal')->verify(
    $authority,
    new Invoice(amount: $paymentVerify->amount),
);

$result = Payment::gateway('aqayepardakht')->verify(
    $transId,
    new Invoice(amount: $paymentVerify->amount),
);
```

Without an invoice an `InvalidArgumentException` is thrown.

Aqaye Pardakht amounts are already in Toman. The verify API does not return the tracking number or card; attach them from the callback:

```php
use Alireza\Payment\Gateways\AqayePardakht\AqayePardakhtPaymentVerifyResult;

if ($result instanceof AqayePardakhtPaymentVerifyResult) {
    $result = $result->withCallback($request->all());
    $result->getRefCode(); // tracking_number when present
    $result->getOrigin();  // masked cardnumber
}
```

---

## Paymento (crypto)

### Dedicated invoice

```php
use Alireza\Payment\Gateways\Paymento\PaymentoInvoice;

$invoice = new PaymentoInvoice(
    amount: 25,                       // in fiat_currency units (default USD)
    mobile: $user->mobile,
    orderId: (string) $order->id,
    additionalData: [
        ['key' => 'orderId', 'value' => (string) $order->id],
    ],
);

$gateway  = Payment::gateway('paymento');
$response = $gateway->payRequest($invoice);
$url      = $gateway->paymentLink($response);   // https://app.paymento.io/gateway?token=...
```

### Validating the callback signature

```php
use Alireza\Payment\Gateways\Paymento\PaymentoSecurity;

$security = new PaymentoSecurity(config('payment.gateways.paymento.secret_key'));

if (!$security->checkCallback($request->header('X-HMAC-SHA256-SIGNATURE', ''), $request->getContent())) {
    abort(403);
}
```

### Verify result and crypto details

`verify()` returns a `PaymentoPaymentVerifyResult`, which implements `CryptoPaymentVerifyInterface`:

```php
$result = Payment::gateway('paymento')->verify($token);

$result->getCryptoAmount();
$result->getCryptoCurrency();
$result->getNetwork();
$result->getStandard();

$result->data->orderStatus;          // PaymentoOrderStatus enum
$result->data->orderStatus->isFailed();
$result->data->isConfirmed();
$result->data->toArray();            // handy for storing as metadata
```

To detect a crypto result in generic code:

```php
use Alireza\Payment\Contracts\CryptoPaymentVerifyInterface;

if ($result instanceof CryptoPaymentVerifyInterface) { /* ... */ }
```

`PaymentoOrderStatus` cases: `Initialize`, `Pending`, `PartialPaid`, `WaitingToConfirm`, `Timeout`, `UserCanceled`,
`Paid`, `Approve`, `Reject`.

---

## Adding a custom gateway

1) Implement `Alireza\Payment\Contracts\PaymentGateway`:

```php
class MyGateway implements PaymentGateway
{
    public function __construct(
        private array $config,
        private PaymentHttpClient $http,
        private PaymentLogger $logger,
    ) {}

    public function name(): string { return 'my-gateway'; }
    public function payRequest(Invoice $invoice): PaymentRequestResponse { /* ... */ }
    public function paymentLink(PaymentRequestResponse $r): string { /* ... */ }
    public function verify(string $transactionId, ?Invoice $invoice = null): PaymentVerifyResult { /* ... */ }
}
```

The verify result must extend `Alireza\Payment\Data\PaymentVerifyResult`.

2) Register it in `AppServiceProvider::boot()`:

```php
Payment::extend('my-gateway', fn (string $name, array $config, $http, $logger)
    => new MyGateway($config, $http, $logger));
```

3) Use it: `Payment::gateway('my-gateway')`.

Helpers: `Payment::has('zibal')`, `Payment::availableGateways()`, `Payment::getDefaultGateway()`.

---

## Logging

All gateway requests and responses are written to the `payment` channel (`storage/logs/payment*.log`). If the host
project has no `payment` channel, the package registers a `daily` one; if it has one, that channel is used.

- Sensitive headers (such as `Api-Key`) are redacted.
- `PAYMENT_LOG_PAYLOAD=false` stops request bodies from being logged.
- `PAYMENT_LOG_ENABLED=false` turns the package logging off.

You can also use `Log::channel('payment')` in your own code.

---

## Exceptions

| Class                         | Thrown when                                                             |
|-------------------------------|-------------------------------------------------------------------------|
| `PaymentRequestFailException` | creating the payment request failed                                     |
| `PaymentVerifyException`      | verification failed or was rejected                                     |
| `InvalidArgumentException`    | gateway not configured/supported, or Zarinpal/Aqaye Pardakht verify without an invoice |

The first two extend `PaymentException` and expose `getGatewayResponse()`, which returns the raw HTTP response.

---

## Package layout

```
src/
├── Config/          typed per-gateway settings (ZibalConfig, ...)
├── Contracts/       PaymentGateway, CryptoPaymentVerifyInterface, ...
├── Data/            Invoice, PaymentRequestResponse, PaymentVerifyResult
├── Exceptions/
├── Facades/Payment.php
├── Gateways/        Zibal / Zarinpal / Paymento / AqayePardakht
├── Http/            PaymentHttpClient (retry, timeout, logging)
├── Logging/         PaymentLogger
├── PaymentManager.php
└── PaymentServiceProvider.php
```

---

## Notes

- All `Invoice` amounts are in **Toman** (except Paymento, which uses `fiat_currency` units). Aqaye Pardakht also expects Toman, so no conversion is applied.
- Gateways are cached inside `PaymentManager`; repeated `Payment::gateway('x')` calls return the same instance.
- Zibal's `merchant_id` and `callback_url` are required; leaving them out of `.env` causes a `TypeError`.
