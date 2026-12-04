<?php

namespace App\Http\Controllers;

use App\Models\DailyBalance;
use App\Services\DailyBalanceService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;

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
