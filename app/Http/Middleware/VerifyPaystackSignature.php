<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * VerifyPaystackSignature
 *
 * Validates the x-paystack-signature header on every incoming webhook request.
 * Uses constant-time HMAC SHA512 comparison to prevent timing attacks.
 *
 * MUST be applied BEFORE any webhook payload parsing or DB writes.
 * On failure, logs the attempt and returns 401 — does NOT expose details.
 */
class VerifyPaystackSignature
{
    public function handle(Request $request, Closure $next)
    {
        $signature = $request->header('x-paystack-signature');

        if (!$signature) {
            Log::warning('Paystack webhook received without signature header', [
                'ip' => $request->ip(),
            ]);
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $secret = config('services.paystack.secret');

        if (!$secret) {
            Log::critical('Paystack secret not configured — webhook rejected');
            return response()->json(['message' => 'Server configuration error'], 500);
        }

        // Read the raw body for HMAC computation.
        // MUST use getContent() not json()/input() — parsing the body first
        // can alter byte ordering and invalidate the signature.
        $rawBody = $request->getContent();

        $expected = hash_hmac('sha512', $rawBody, $secret);

        // Constant-time comparison prevents timing oracle attacks
        if (!hash_equals($expected, $signature)) {
            Log::warning('Paystack webhook signature mismatch', [
                'ip'        => $request->ip(),
                'signature' => substr($signature, 0, 16) . '...', // log prefix only
            ]);
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        return $next($request);
    }
}
