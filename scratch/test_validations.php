<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Listing;
use App\Models\Store;
use App\Services\Commerce\CartValidator;
use App\Services\Commerce\BookingValidator;
use App\Services\Commerce\CheckoutValidator;

echo "--- RUNNING VALIDATION TESTS ---\n";

$cartValidator = new CartValidator();
$bookingValidator = new BookingValidator();
$checkoutValidator = new CheckoutValidator($cartValidator);

// Find a vendor
$vendor = User::where('role', 'vendor')->first();
$buyer = User::where('role', 'user')->first();

if (!$vendor || !$buyer) {
    echo "Need both vendor and buyer for testing.\n";
    exit;
}

// Find a product and a service
$product = Listing::products()->where('status', 'approved')->first();
$service = Listing::services()->where('status', 'approved')->first();

if ($product) {
    echo "\n[Test 1: Valid product add to cart (Buyer)]\n";
    $res = $cartValidator->validateAdd($buyer, $product->id, 1);
    echo "Expected valid, got: " . ($res['valid'] ? 'true' : 'false') . " - " . $res['message'] . "\n";

    echo "\n[Test 3: Vendor self-purchase attempt]\n";
    if ($product->store_id === $vendor->store->id) {
        $res = $cartValidator->validateAdd($vendor, $product->id, 1);
        echo "Expected invalid (Self purchase), got: " . ($res['valid'] ? 'true' : 'false') . " - " . $res['message'] . "\n";
    } else {
        echo "Skipping self-purchase test (vendor does not own the product).\n";
    }
}

if ($service) {
    echo "\n[Test 2: Forced service add to cart attempt]\n";
    $res = $cartValidator->validateAdd($buyer, $service->id, 1);
    echo "Expected invalid (Type mismatch), got: " . ($res['valid'] ? 'true' : 'false') . " - " . $res['message'] . "\n";

    echo "\n[Test 7: Service booking validation]\n";
    $res = $bookingValidator->validateBooking($buyer, $service->id, now()->addDays(2)->toDateString());
    echo "Expected valid, got: " . ($res['valid'] ? 'true' : 'false') . " - " . $res['message'] . "\n";
}

if ($product) {
    echo "\n[Test 4 & 5 & 6: Checkout validation & invalid cart cleanup]\n";
    $cart = [
        $product->store_id => [
            'store_name' => 'Test Store',
            'items' => [
                $product->id => [
                    'quantity' => 1
                ]
            ]
        ]
    ];
    $res = $checkoutValidator->validatePrePayment($buyer, $cart);
    echo "PrePayment Expected valid, got: " . ($res['valid'] ? 'true' : 'false') . " - Total: " . $res['calculated_total'] . "\n";
    
    // Test post-payment stock
    $res = $checkoutValidator->validatePostPaymentStock($cart);
    echo "PostPayment Stock Expected valid, got: " . ($res['valid'] ? 'true' : 'false') . " - " . $res['message'] . "\n";
    
    // Manipulate quantity to exceed stock
    $cart[$product->store_id]['items'][$product->id]['quantity'] = 999999;
    $res = $checkoutValidator->validatePostPaymentStock($cart);
    echo "PostPayment Stock Expected invalid, got: " . ($res['valid'] ? 'true' : 'false') . " - " . $res['message'] . "\n";

    // Sanitize cart
    $cleanCart = $cartValidator->sanitizeCart($cart);
    echo "Sanitize Cart Expected empty, got items count: " . count($cleanCart) . "\n";
}

echo "\n--- TESTS COMPLETED ---\n";
