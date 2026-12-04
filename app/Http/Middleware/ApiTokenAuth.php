<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Models\SystemAPI;

class ApiTokenAuth
{
    /**
     * Handle an incoming request.
     *
     * Authentication flow:
     *  1. Read `API-Key` header  → look up the SystemAPI record in the DB.
     *  2. Check the record is active.
     *  3. Validate `API-Token` header (or `X-API-Token`) against stored api_token.
     *  4. (Optional) If the route group declares a required name via
     *     middleware('api.token.auth:DWC_ORDER'), ensure the resolved record's
     *     `name` matches that value (case-insensitive). This lets you scope
     *     different API keys to different route groups.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure                  $next
     * @param  string|null               $requiredName  The "name" the SystemAPI record must have.
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ?string $requiredName = null)
    {
        // ── 1. Require API-Key header ─────────────────────────────────────────
        $apiKey = $request->header('API-Key');

        if (!$apiKey) {
            return response()->json([
                'success'    => false,
                'message'    => 'API-Key header is required.',
                'error_code' => 'MISSING_API_KEY',
            ], Response::HTTP_UNAUTHORIZED);
        }

        // ── 2. Require API-Token header ─────────────────────────────────────────
        $token = $request->header('API-Token') ?? $request->header('X-API-Token');

        if (!$token) {
            return response()->json([
                'success'    => false,
                'message'    => 'API-Token header is required.',
                'error_code' => 'MISSING_API_TOKEN',
            ], Response::HTTP_UNAUTHORIZED);
        }

        // ── 3. Look up the SystemAPI record by api_key ────────────────────────
        $apiRecord = SystemAPI::where('api_key', $apiKey)->first();

        if (!$apiRecord) {
            return response()->json([
                'success'    => false,
                'message'    => 'Invalid API key.',
                'error_code' => 'INVALID_API_KEY',
            ], Response::HTTP_UNAUTHORIZED);
        }

        // ── 4. Check the record is active ─────────────────────────────────────
        if ($apiRecord->is_active != 1) {
            return response()->json([
                'success'    => false,
                'message'    => 'This API key is inactive or has expired.',
                'error_code' => 'API_KEY_INACTIVE',
            ], Response::HTTP_UNAUTHORIZED);
        }

        // ── 5. Validate the Bearer token ──────────────────────────────────────
        if (!hash_equals($apiRecord->api_token, $token)) {
            return response()->json([
                'success'    => false,
                'message'    => 'Invalid or unauthorized token.',
                'error_code' => 'INVALID_TOKEN',
            ], Response::HTTP_UNAUTHORIZED);
        }

        // ── 6. (Optional) Enforce a named purpose for this route group ────────
        //    e.g. middleware('api.token.auth:DWC_ORDER') will only allow the
        //    SystemAPI record whose `name` is "DWC_ORDER" (case-insensitive).
        if ($requiredName && strtoupper($apiRecord->api_key) !== strtoupper($requiredName)) {
            return response()->json([
                'success'    => false,
                'message'    => "This API key is not authorised for the '{$requiredName}' endpoint.",
                'error_code' => 'API_KEY_NOT_AUTHORISED_FOR_ENDPOINT',
            ], Response::HTTP_FORBIDDEN);
        }

        // ── 7. Attach the resolved record to the request for downstream use ───
        $request->attributes->set('api_record', $apiRecord);

        return $next($request);
    }
}
