# alireza/payment

English version: [README.en.md](README.md)

پکیج لاراول برای پرداخت آنلاین با درگاه‌های **زیبال**، **زرین‌پال**، **پیمنتو (کریپتو)** و **آقای پرداخت** با یک رابط یکسان، لاگ اختصاصی
و امکان افزودن درگاه جدید.

- PHP ‎^8.2 و Laravel ‎11 / 12 / 13
- Namespace: `Alireza\Payment`
- Facade: `Payment`

---

## نصب

پکیج داخل پروژه و به‌صورت path repository استفاده می‌شود. در `composer.json` پروژه:

```json
{
    "repositories": [
        {
            "type": "path",
            "url": "packages/alireza/payment",
            "options": {
                "symlink": true
            }
        }
    ],
    "require": {
        "alireza/payment": "@dev"
    }
}
```

سپس:

```bash
composer update alireza/payment
```

ServiceProvider و Facade با Package Auto-Discovery ثبت می‌شوند.

> در Docker پوشهٔ `packages/` باید قبل از `composer install` داخل image کپی شده باشد.

### انتشار فایل config (اختیاری)

```bash
php artisan vendor:publish --tag=payment-config
```

بدون انتشار هم کار می‌کند؛ مقادیر از `.env` خوانده می‌شود.

---

## تنظیمات `.env`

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
ZIBAL_ALLOWED_CARDS=            # شماره کارت‌ها با کاما جدا شوند (اختیاری)

# Zarinpal
ZARINPAL_MERCHANT_ID=
ZARINPAL_CALLBACK_URL=https://example.com/payment/callback/zarinpal
ZARINPAL_SANDBOX=false
ZARINPAL_AMOUNT_MULTIPLIER=10   # تومان -> ریال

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
AQAYEPARDAKHT_CARD_NUMBER=          # شماره کارت ۱۶ رقمی مجاز (اختیاری)
```

کلیدهای `base_url` و `payment_url` هر درگاه هم قابل override هستند (`ZIBAL_BASE_URL`، `ZARINPAL_PAYMENT_URL`، ...).

| درگاه    | کلیدهای مهم در `config/payment.php`                                       |
|----------|---------------------------------------------------------------------------|
| zibal           | `merchant_id`, `callback_url`, `sandbox`, `allowed_cards`, `zibal_lazy`   |
| zarinpal        | `merchant_id`, `callback_url`, `sandbox`, `currency`, `amount_multiplier` |
| paymento        | `api_key`, `secret_key`, `callback_url`, `fiat_currency`, `risk_speed`    |
| aqayepardakht   | `pin`, `callback_url`, `sandbox`, `callback_method`, `card_number`        |

**حالت sandbox:** با `ZIBAL_SANDBOX=true` مرچنت `zibal`، با `ZARINPAL_SANDBOX=true` آدرس و مرچنت تستی زرین‌پال، و با
`AQAYEPARDAKHT_SANDBOX=true` پین `sandbox` و آدرس `/startpay/sandbox/{transid}` استفاده می‌شود.

---

## شروع سریع

### ۱) ساخت درخواست پرداخت

مبلغ همیشه **به تومان** است؛ تبدیل به ریال را خود درایور انجام می‌دهد.

```php
use Alireza\Payment\Data\Invoice;
use Alireza\Payment\Exceptions\PaymentRequestFailException;
use Alireza\Payment\Facades\Payment;

$invoice = new Invoice(
    amount: 150_000,              // تومان
    mobile: '09120000000',
    orderId: (string) $order->id,
    description: "سفارش {$order->id}",
);

try {
    $gateway  = Payment::gateway('zibal');   // یا zarinpal / paymento / aqayepardakht
    $response = $gateway->payRequest($invoice);

    // شناسه تراکنش را ذخیره کنید تا در callback پیدایش کنید
    $order->update(['transaction_id' => $response->transactionId]);

    return redirect()->away($gateway->paymentLink($response));
} catch (PaymentRequestFailException $e) {
    report($e);
    // $e->getGatewayResponse() -> Illuminate\Http\Client\Response
}
```

`PaymentRequestResponse` شامل `transactionId`، `result` و `message` است.

اگر نام درگاه را ندهید، درگاه پیش‌فرض (`PAYMENT_DEFAULT_GATEWAY`) استفاده می‌شود: `Payment::gateway()`.

### ۲) تأیید پرداخت (Callback)

```php
use Alireza\Payment\Exceptions\PaymentVerifyException;

try {
    $result = Payment::gateway('zibal')->verify($trackId);

    $result->getRefCode();     // شماره پیگیری/مرجع
    $result->getOrigin();      // شماره کارت مبدا
    $result->getMessage();
    $result->getResultCode();
    $result->getResultLabel(); // شرح فارسی نتیجه
} catch (PaymentVerifyException $e) {
    // پرداخت تأیید نشد
    $httpOk = $e->getGatewayResponse()->ok();
}
```

هر نتیجهٔ غیرموفق (از جمله «قبلاً تأیید شده») باعث `PaymentVerifyException` می‌شود.

#### پارامترهای callback هر درگاه

| درگاه         | پارامترهای بازگشتی                                                                  | شناسه برای verify |
|---------------|-------------------------------------------------------------------------------------|-------------------|
| زیبال         | `success`, `status`, `trackId`, `orderId`                                           | `trackId`         |
| زرین‌پال      | `Authority`, `Status` (`OK`/`NOK`)                                                  | `Authority`       |
| پیمنتو        | `Token`, `PaymentId` + هدر `X-HMAC-SHA256-SIGNATURE`                                | `Token`           |
| آقای پرداخت   | `transid`, `status`, `tracking_number`, `cardnumber`, `invoice_id`, `bank`          | `transid`         |

قبل از `verify` وضعیت callback را چک کنید (مثلاً `success == 1` در زیبال، `Status == OK` در زرین‌پال، یا `status == 1` در آقای پرداخت).

### زرین‌پال و آقای پرداخت: ارسال Invoice هنگام verify

زرین‌پال و آقای پرداخت برای تأیید به مبلغ نیاز دارند:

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

بدون Invoice، `InvalidArgumentException` پرتاب می‌شود.

مبلغ آقای پرداخت از قبل به تومان است. API تأیید، شماره پیگیری و کارت را برنمی‌گرداند؛ آن‌ها را از callback به نتیجه اضافه کنید:

```php
use Alireza\Payment\Gateways\AqayePardakht\AqayePardakhtPaymentVerifyResult;

if ($result instanceof AqayePardakhtPaymentVerifyResult) {
    $result = $result->withCallback($request->all());
    $result->getRefCode(); // tracking_number در صورت وجود
    $result->getOrigin();  // شماره کارت ماسک‌شده
}
```

---

## پیمنتو (کریپتو)

### Invoice اختصاصی

```php
use Alireza\Payment\Gateways\Paymento\PaymentoInvoice;

$invoice = new PaymentoInvoice(
    amount: 25,                       // مبلغ به واحد fiat_currency (پیش‌فرض USD)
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

### اعتبارسنجی امضای callback

```php
use Alireza\Payment\Gateways\Paymento\PaymentoSecurity;

$security = new PaymentoSecurity(config('payment.gateways.paymento.secret_key'));

if (!$security->checkCallback($request->header('X-HMAC-SHA256-SIGNATURE', ''), $request->getContent())) {
    abort(403);
}
```

### نتیجهٔ verify و اطلاعات کریپتو

`verify()` یک `PaymentoPaymentVerifyResult` برمی‌گرداند که `CryptoPaymentVerifyInterface` را پیاده می‌کند:

```php
$result = Payment::gateway('paymento')->verify($token);

$result->getCryptoAmount();
$result->getCryptoCurrency();
$result->getNetwork();
$result->getStandard();

$result->data->orderStatus;          // enum PaymentoOrderStatus
$result->data->orderStatus->isFailed();
$result->data->isConfirmed();
$result->data->toArray();            // مناسب ذخیره در metadata
```

برای تشخیص نتیجهٔ کریپتو در کد عمومی:

```php
use Alireza\Payment\Contracts\CryptoPaymentVerifyInterface;

if ($result instanceof CryptoPaymentVerifyInterface) { /* ... */ }
```

وضعیت‌های `PaymentoOrderStatus`: `Initialize`, `Pending`, `PartialPaid`, `WaitingToConfirm`, `Timeout`, `UserCanceled`,
`Paid`, `Approve`, `Reject`.

---

## افزودن درگاه دلخواه

۱) کلاس درگاه با پیاده‌سازی `Alireza\Payment\Contracts\PaymentGateway`:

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

نتیجهٔ verify باید از `Alireza\Payment\Data\PaymentVerifyResult` ارث ببرد.

۲) ثبت در `AppServiceProvider::boot()`:

```php
Payment::extend('my-gateway', fn (string $name, array $config, $http, $logger)
    => new MyGateway($config, $http, $logger));
```

۳) استفاده: `Payment::gateway('my-gateway')`.

متدهای کمکی: `Payment::has('zibal')`، `Payment::availableGateways()`، `Payment::getDefaultGateway()`.

---

## لاگ

همهٔ درخواست‌ها و پاسخ‌های درگاه‌ها در کانال `payment` ثبت می‌شود (`storage/logs/payment*.log`). اگر پروژه کانال
`payment` نداشته باشد، پکیج یک کانال `daily` می‌سازد؛ اگر داشته باشد، همان استفاده می‌شود.

- هدرهای حساس (مثل `Api-Key`) در لاگ ماسک می‌شوند.
- با `PAYMENT_LOG_PAYLOAD=false` بدنهٔ درخواست‌ها لاگ نمی‌شود.
- با `PAYMENT_LOG_ENABLED=false` لاگ پکیج خاموش می‌شود.

داخل پروژه هم می‌توانید از `Log::channel('payment')` استفاده کنید.

---

## استثناها

| کلاس                          | زمان پرتاب                                                 |
|-------------------------------|------------------------------------------------------------|
| `PaymentRequestFailException` | خطا در ساخت درخواست پرداخت                                 |
| `PaymentVerifyException`      | خطا یا رد شدن verify                                       |
| `InvalidArgumentException`    | درگاه تنظیم/پشتیبانی نشده، یا verify زرین‌پال / آقای پرداخت بدون Invoice |

هر دو استثنای اول از `PaymentException` ارث می‌برند و متد `getGatewayResponse()` دارند که پاسخ خام HTTP را برمی‌گرداند.

---

## ساختار پکیج

```
src/
├── Config/          تنظیمات تایپ‌شده هر درگاه (ZibalConfig, ...)
├── Contracts/       PaymentGateway, CryptoPaymentVerifyInterface, ...
├── Data/            Invoice, PaymentRequestResponse, PaymentVerifyResult
├── Exceptions/
├── Facades/Payment.php
├── Gateways/        Zibal / Zarinpal / Paymento / AqayePardakht
├── Http/            PaymentHttpClient (retry, timeout, لاگ)
├── Logging/         PaymentLogger
├── PaymentManager.php
└── PaymentServiceProvider.php
```

---

## نکات

- تمام مبالغ ورودی `Invoice` **تومان** هستند (به‌جز پیمنتو که به واحد `fiat_currency` است). آقای پرداخت هم تومان می‌گیرد و تبدیل واحد انجام نمی‌شود.
- درگاه‌ها داخل `PaymentManager` کش می‌شوند؛ هر `Payment::gateway('x')` همان نمونه را برمی‌گرداند.
- مقدار `merchant_id` و `callback_url` زیبال اجباری است؛ نبودن آن در `.env` خطای TypeError می‌دهد.
