<?php

namespace App\Http\Controllers;

use App\Models\DailyBalance;
use App\Services\DailyBalanceService;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PosDailyBalanceController extends Controller
{
    public function index()
    {
        $status = DailyBalanceService::getStatusPayload(auth()->user());
        $dailyBalance = DailyBalanceService::getToday();

        $history = DailyBalance::with([
            'openedByUser:id,name',
            'openedAuthorizedByUser:id,name',
            'closedByUser:id,name',
            'closedAuthorizedByUser:id,name',
        ])
            ->orderByDesc('date')
            ->limit(30)
            ->get();

        return view('pages.pos.daily_balance.index', [
            'dailyBalance' => $dailyBalance,
            'status' => $status,
            'openingBalance' => $status['opening_balance'],
            'todayCashSales' => $status['cash_sales'],
            'todayCashRefunds' => $status['cash_refunds'] ?? 0,
            'todayCashExchangeIn' => $status['cash_exchange_in'] ?? 0,
            'todayCardSales' => $status['card_sales'],
            'expectedBalance' => $status['expected_balance'],
            'completedCashOrders' => $status['cash_orders_count'],
            'canOpen' => $status['can_open'],
            'canClose' => $status['can_close'],
            'openAuthorizers' => $status['open_authorizers'],
            'closeAuthorizers' => $status['close_authorizers'],
            'history' => $history,
        ]);
    }

    public function status()
    {
        return response()->json([
            'status' => true,
            'data' => DailyBalanceService::getStatusPayload(auth()->user()),
        ]);
    }

    public function open(Request $request)
    {
        $validated = $request->validate([
            'opening_balance' => 'required|numeric|min:0',
            'authorizer_id' => 'nullable|integer|exists:users,id',
            'authorizer_password' => 'nullable|string',
        ]);

        try {
            $daily = DailyBalanceService::openDay(
                auth()->user(),
                (float) $validated['opening_balance'],
                isset($validated['authorizer_id']) ? (int) $validated['authorizer_id'] : null,
                $validated['authorizer_password'] ?? null
            );

            $payload = DailyBalanceService::getStatusPayload(auth()->user());
            $authNote = $daily->opened_authorized_by && $daily->opened_authorized_by !== auth()->id()
                ? ' (Authorized by ' . ($daily->openedAuthorizedByUser->name ?? 'Supervisor') . ')'
                : '';

            // Send POS Shop Opened in-app notification
            try {
                app_Notify()->sendNotification('key_pos_daily_balance_opened', [
                    '{business_date}'   => $daily->date ? Carbon::parse($daily->date)->format('m/d/Y') : '-',
                    '{opening_balance}' => number_format((float) ($daily->opening_balance ?? 0), 2),
                    '{opened_by}'       => $daily->openedByUser->name ?? (auth()->user()->name ?? 'POS Staff'),
                    '{authorized_by}'   => $daily->openedAuthorizedByUser->name ?? ($daily->openedByUser->name ?? (auth()->user()->name ?? 'POS Staff')),
                    '{opened_at}'       => $daily->opened_at ? Carbon::parse($daily->opened_at)->format('m/d/Y, h:i a') : '-',
                ], [
                    'inventory_type_id' => DailyBalanceService::getPosInventoryTypeId(),
                    'actor_user_id'     => auth()->id(),
                    'category'          => 'pos',
                    'action_url'        => route('admin.daily_balance.index'),
                    'meta'              => [
                        'daily_balance_id' => $daily->id,
                        'business_date'    => $daily->date,
                    ],
                ]);
            } catch (\Throwable $notifyEx) {
                Log::error("Failed to send POS Daily Balance opened notification for {$daily->date}: " . $notifyEx->getMessage());
            }

            // Send POS Shop Opened notification email via Encore email_Notify system
            try {
                email_Notify()->sendEmailFromTemplate('key_email_pos_daily_balance_opened', [
                    'dailyBalanceId' => $daily->id,
                    'additional_to' => email_Notify()->getPosStaffEmails(),
                ]);
            } catch (\Throwable $emailEx) {
                Log::error("Failed to send POS Daily Balance opened email for {$daily->date}: " . $emailEx->getMessage());
            }

            $message = 'Shop opened successfully for ' . $daily->date . $authNote . '.';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'status' => true,
                    'message' => $message,
                    'data' => $payload,
                ]);
            }

            return back()->with('success', $message);
        } catch (AuthorizationException $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'status' => false,
                    'message' => $e->getMessage(),
                ], 403);
            }

            return back()->withInput($request->except('authorizer_password'))->with('error', $e->getMessage());
        } catch (\DomainException $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'status' => false,
                    'message' => $e->getMessage(),
                ], 422);
            }

            return back()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Failed to open daily balance: ' . $e->getMessage(),
                ], 500);
            }

            return back()->with('error', 'Failed to open daily balance: ' . $e->getMessage());
        }
    }

    public function close(Request $request)
    {
        $validated = $request->validate([
            'closing_balance' => 'required|numeric|min:0',
            'closing_notes' => 'nullable|string|max:1000',
            'authorizer_id' => 'nullable|integer|exists:users,id',
            'authorizer_password' => 'nullable|string',
        ]);

        try {
            $daily = DailyBalanceService::closeDay(
                auth()->user(),
                (float) $validated['closing_balance'],
                isset($validated['authorizer_id']) ? (int) $validated['authorizer_id'] : null,
                $validated['authorizer_password'] ?? null,
                $validated['closing_notes'] ?? null
            );

            $payload = DailyBalanceService::getStatusPayload(auth()->user());
            $authNote = $daily->closed_authorized_by && $daily->closed_authorized_by !== auth()->id()
                ? ' (Authorized by ' . ($daily->closedAuthorizedByUser->name ?? 'Supervisor') . ')'
                : '';

            // Send POS End-of-Day Closing Report in-app notification
            try {
                $opening = round((float) ($daily->opening_balance ?? 0), 2);
                $cashSales = round((float) ($daily->cash_sales ?? 0), 2);
                $cashExchangeIn = round((float) ($daily->cash_exchange_in ?? 0), 2);
                $cashRefunds = round((float) ($daily->cash_refunds ?? 0), 2);
                $expected = round($opening + $cashSales + $cashExchangeIn - $cashRefunds, 2);
                $closing = $daily->closing_balance !== null ? round((float) $daily->closing_balance, 2) : 0.00;
                $variance = round($closing - $expected, 2);

                if ($variance > 0.005) {
                    $varianceStatus = 'Cash Over (+$' . number_format($variance, 2) . ')';
                } elseif ($variance < -0.005) {
                    $varianceStatus = 'Cash Short (-$' . number_format(abs($variance), 2) . ')';
                } else {
                    $varianceStatus = 'Matched ($0.00)';
                }

                app_Notify()->sendNotification('key_pos_daily_balance_closed', [
                    '{business_date}'    => $daily->date ? Carbon::parse($daily->date)->format('m/d/Y') : '-',
                    '{opening_balance}'  => number_format($opening, 2),
                    '{cash_sales}'       => number_format($cashSales, 2),
                    '{cash_exchange_in}' => number_format($cashExchangeIn, 2),
                    '{cash_refunds}'     => number_format($cashRefunds, 2),
                    '{expected_balance}' => number_format($expected, 2),
                    '{closing_balance}'  => number_format($closing, 2),
                    '{variance_status}'  => $varianceStatus,
                    '{card_sales}'       => number_format((float) ($payload['card_sales'] ?? 0), 2),
                    '{closed_by}'        => $daily->closedByUser->name ?? (auth()->user()->name ?? 'POS Staff'),
                    '{authorized_by}'    => $daily->closedAuthorizedByUser->name ?? ($daily->closedByUser->name ?? (auth()->user()->name ?? 'POS Staff')),
                    '{closed_at}'        => $daily->closed_at ? Carbon::parse($daily->closed_at)->format('m/d/Y, h:i a') : '-',
                    '{closing_notes}'    => $daily->closing_notes ?? '',
                ], [
                    'inventory_type_id' => DailyBalanceService::getPosInventoryTypeId(),
                    'actor_user_id'     => auth()->id(),
                    'category'          => 'pos',
                    'is_urgent'         => abs($variance) >= 0.01 ? 1 : 0,
                    'action_url'        => route('admin.daily_balance.index'),
                    'meta'              => [
                        'daily_balance_id' => $daily->id,
                        'business_date'    => $daily->date,
                        'variance'         => $variance,
                    ],
                ]);
            } catch (\Throwable $notifyEx) {
                Log::error("Failed to send POS Daily Balance closed notification for {$daily->date}: " . $notifyEx->getMessage());
            }

            // Send POS End-of-Day Closing Report email via Encore email_Notify system
            try {
                email_Notify()->sendEmailFromTemplate('key_email_pos_daily_balance_closed', [
                    'dailyBalanceId' => $daily->id,
                    'cardSales' => number_format((float) ($payload['card_sales'] ?? 0), 2),
                    'additional_to' => email_Notify()->getPosStaffEmails(),
                ]);
            } catch (\Throwable $emailEx) {
                Log::error("Failed to send POS Daily Balance closed email for {$daily->date}: " . $emailEx->getMessage());
            }

            $message = 'Shop closed successfully for ' . $daily->date . $authNote . '.';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'status' => true,
                    'message' => $message,
                    'data' => $payload,
                ]);
            }

            return back()->with('success', $message);
        } catch (AuthorizationException $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'status' => false,
                    'message' => $e->getMessage(),
                ], 403);
            }

            return back()->withInput($request->except('authorizer_password'))->with('error', $e->getMessage());
        } catch (\DomainException $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'status' => false,
                    'message' => $e->getMessage(),
                ], 422);
            }

            return back()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Failed to close daily balance: ' . $e->getMessage(),
                ], 500);
            }

            return back()->with('error', 'Failed to close daily balance: ' . $e->getMessage());
        }
    }
}
