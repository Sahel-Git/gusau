<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Listing;
use App\Services\Commerce\CartValidator;

class CartController extends Controller
{
    private CartValidator $cartValidator;

    public function __construct(CartValidator $cartValidator)
    {
        $this->cartValidator = $cartValidator;
    }

    public function add(Request $request)
    {
        $listingId = $request->input('listing_id');
        $quantity = 1;

        $user = auth()->user();

        $validation = $this->cartValidator->validateAdd($user, $listingId, $quantity);

        if (!$validation['valid']) {
            return back()->with('error', $validation['message']);
        }

        $listing = Listing::with('store')->find($listingId);
        $cart = session()->get('cart', []);
        $storeId = $listing->store->id;

        if (!isset($cart[$storeId])) {
            $cart[$storeId] = [
                'store_name' => $listing->store->name,
                'items' => []
            ];
        }

        $currentQuantity = $cart[$storeId]['items'][$listing->id]['quantity'] ?? 0;
        $newQuantity = $currentQuantity + 1;

        if ($listing->stock < $newQuantity) {
            return back()->with('error', 'Max stock reached for this product.');
        }

        $cart[$storeId]['items'][$listing->id] = [
            'title' => $listing->title,
            'price' => $listing->price,
            'quantity' => $newQuantity,
            'image' => $listing->images[0] ?? $listing->image ?? 'fallback.png',
        ];

        $cart = $this->cartValidator->sanitizeCart($cart);
        session()->put('cart', $cart);

        return back()->with('success', 'Added to cart');
    }

    public function index()
    {
        $cart = session()->get('cart', []);
        $cart = $this->cartValidator->sanitizeCart($cart);
        session()->put('cart', $cart);
        
        return view('user.cart', ['cart' => $cart]);
    }

    public function increase(Request $request)
    {
        $cart = session()->get('cart', []);
        $storeId = $request->store_id;
        $listingId = $request->listing_id;

        if (isset($cart[$storeId]['items'][$listingId])) {
            if ($cart[$storeId]['items'][$listingId]['quantity'] >= 10) {
                return back()->with('error', 'Max quantity reached');
            }
            $cart[$storeId]['items'][$listingId]['quantity']++;
        }
        
        $cart = $this->cartValidator->sanitizeCart($cart);
        session()->put('cart', $cart);
        
        return back();
    }

    public function decrease(Request $request)
    {
        $cart = session()->get('cart', []);
        $storeId = $request->store_id;
        $listingId = $request->listing_id;

        if (isset($cart[$storeId]['items'][$listingId])) {
            if ($cart[$storeId]['items'][$listingId]['quantity'] > 1) {
                $cart[$storeId]['items'][$listingId]['quantity']--;
            } else {
                unset($cart[$storeId]['items'][$listingId]);
            }
        }
        
        $cart = $this->cartValidator->sanitizeCart($cart);
        session()->put('cart', $cart);
        
        return back();
    }

    public function remove(Request $request)
    {
        $cart = session()->get('cart', []);
        $storeId = $request->store_id;
        $listingId = $request->listing_id;

        if (isset($cart[$storeId]['items'][$listingId])) {
            unset($cart[$storeId]['items'][$listingId]);
        }
        
        $cart = $this->cartValidator->sanitizeCart($cart);
        session()->put('cart', $cart);
        
        return back();
    }
}
