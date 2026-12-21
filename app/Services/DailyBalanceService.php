<?php

namespace App\Services;

use App\Models\DailyBalance;
use App\Models\Order;
use App\Models\OrderReturnTransaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DailyBalanceService
{
    public const PERM_MANAGE = 'manage daily balance';
    public const PERM_OPEN = 'open daily balance';
    public const PERM_CLOSE = 'close daily balance';

    public static function getPosInventoryTypeId(): int
    {
        return (int) config('app.pos_inventory_type_id', 5);
    }

    public static function getPosSalesChannelId(): int
    {
        return (int) config('app.pos_sales_channel_id', 3);
    }

    public static function getTimezone(?string $tz = null): string
    {
        return $tz ?: (string) config('app.pos_timezone', 'America/Los_Angeles');
    }

    public static function getTodayDate(?string $tz = null): string
    {
        return Carbon::now(self::getTimezone($tz))->toDateString();
    }

    public static function getToday(?string $tz = null): ?DailyBalance
    {
        $today = self::getTodayDate($tz);

        return DailyBalance::with([
            'openedByUser:id,name,email',
            'openedAuthorizedByUser:id,name,email',
            'closedByUser:id,name,email',
            'closedAuthorizedByUser:id,name,email',
        ])->whereDate('date', $today)->first();
    }

    public static function isSystemOpen(?string $tz = null): bool
    {
        $daily = self::getToday($tz);

        return (bool) ($daily && $daily->is_open && !$daily->is_closed);
    }

    public static function getTodayState(?string $tz = null): string
    {
        $daily = self::getToday($tz);

        if (!$daily || (!$daily->is_open && !$daily->is_closed)) {
            return 'not_opened';
        }

        if ($daily->is_closed) {
            return 'closed';
        }

        return 'open';
    }

    public static function calculateTodaySales(?string $tz = null): array
    {
        $tz = self::getTimezone($tz);
        $appTz = config('app.timezone', 'UTC');
        $start = Carbon::now($tz)->startOfDay()->setTimezone($appTz);
        $end = Carbon::now($tz)->endOfDay()->setTimezone($appTz);

        $baseQuery = Order::where('inventory_type_id', self::getPosInventoryTypeId())
            ->where('sales_channel_id', self::getPosSalesChannelId())
            ->where('payment_status', 1)
            ->whereBetween('created_at', [$start, $end]);

        $cashQuery = (clone $baseQuery)->where('payment_method', 'cash');
        $cardQuery = (clone $baseQuery)->where('payment_method', 'card');

        // Original sale invoice_total is immutable; returns/exchanges are tracked in order_return_transactions
        $cashSales = round((float) $cashQuery->sum('invoice_total'), 2);
        $cashOrdersCount = (int) $cashQuery->count();
        $cardSales = round((float) $cardQuery->sum('invoice_total'), 2);
        $cardOrdersCount = (int) $cardQuery->count();

        $cashRefunds = 0.00;
        $cashExchangeIn = 0.00;
        $cardRefunds = 0.00;
        $cardExchangeIn = 0.00;

        if (Schema::hasTable('order_return_transactions')) {
            $returnTxBase = OrderReturnTransaction::whereHas('orderReturn', function ($q) {
                $q->where('channel', 'pos')->where('status', 'completed');
            })->whereBetween('created_at', [$start, $end]);

            $cashRefunds = round((float) (clone $returnTxBase)
                ->where('payment_method', 'cash')
                ->where('direction', 'refund_out')
                ->sum('amount'), 2);

            $cashExchangeIn = round((float) (clone $returnTxBase)
                ->where('payment_method', 'cash')
                ->where('direction', 'payment_in')
                ->sum('amount'), 2);

            $cardRefunds = round((float) (clone $returnTxBase)
                ->where('payment_method', 'card')
                ->where('direction', 'refund_out')
                ->sum('amount'), 2);

            $cardExchangeIn = round((float) (clone $returnTxBase)
                ->where('payment_method', 'card')
                ->where('direction', 'payment_in')
                ->sum('amount'), 2);
        }

        $netCashSales = round($cashSales + $cashExchangeIn - $cashRefunds, 2);
        $netCardSales = round($cardSales + $cardExchangeIn - $cardRefunds, 2);

        return [
            'cash_sales' => $cashSales,
            'cash_refunds' => $cashRefunds,
            'cash_exchange_in' => $cashExchangeIn,
            'net_cash_sales' => $netCashSales,
            'cash_orders_count' => $cashOrdersCount,
            'card_sales' => $cardSales,
            'card_refunds' => $cardRefunds,
            'card_exchange_in' => $cardExchangeIn,
            'net_card_sales' => $netCardSales,
            'card_orders_count' => $cardOrdersCount,
            'total_sales' => round($netCashSales + $netCardSales, 2),
            'total_orders_count' => $cashOrdersCount + $cardOrdersCount,
        ];
    }

    public static function syncTodayCashSales(?string $tz = null): ?DailyBalance
    {
        $tz = self::getTimezone($tz);
        $daily = self::getToday($tz);

        if (!$daily || !$daily->is_open || $daily->is_closed) {
            return $daily;
        }

        $sales = self::calculateTodaySales($tz);
        $expectedBalance = round(
            (float) $daily->opening_balance + $sales['cash_sales'] + $sales['cash_exchange_in'] - $sales['cash_refunds'],
            2
        );

        $updateData = [
            'cash_sales' => $sales['cash_sales'],
            'expected_balance' => $expectedBalance,
        ];
        if (Schema::hasColumn('daily_balances', 'cash_refunds')) {
            $updateData['cash_refunds'] = $sales['cash_refunds'];
            $updateData['cash_exchange_in'] = $sales['cash_exchange_in'];
        }

        $daily->update($updateData);

        return $daily->fresh([
            'openedByUser:id,name,email',
            'openedAuthorizedByUser:id,name,email',
            'closedByUser:id,name,email',
            'closedAuthorizedByUser:id,name,email',
        ]);
    }

    public static function canOpen(?User $user = null): bool
    {
        $user = $user ?? auth()->user();

        return (bool) ($user && $user->can(self::PERM_OPEN));
    }

    public static function canClose(?User $user = null): bool
    {
        $user = $user ?? auth()->user();

        return (bool) ($user && $user->can(self::PERM_CLOSE));
    }

    public static function getAuthorizedUsers(string $permission): Collection
    {
        return User::with('roles:id,name')
            ->where('is_active', 1)
            ->where(function ($q) {
                $q->whereNull('is_customer')->orWhere('is_customer', '!=', 1);
            })
            ->where(function ($q) {
                $q->whereNull('is_pos_customer')->orWhere('is_pos_customer', '!=', 1);
            })
            ->whereDoesntHave('roles', function ($q) {
                $q->where('name', 'customer');
            })
            ->where(function ($q) use ($permission) {
                $q->whereHas('roles', function ($rq) {
                    $rq->where('name', 'super_admin');
                })
                ->orWhereHas('permissions', function ($pq) use ($permission) {
                    $pq->where('name', $permission);
                })
                ->orWhereHas('roles.permissions', function ($rpq) use ($permission) {
                    $rpq->where('name', $permission);
                });
            })
            ->orderBy('name')
            ->get(['id', 'name', 'email'])
            ->map(function (User $u) {
                $roleNames = $u->getRoleNames()->values()->toArray();
                return [
                    'id' => $u->id,
                    'name' => $u->name,
                    'email' => $u->email,
                    'role' => !empty($roleNames) ? implode(', ', $roleNames) : 'Staff',
                    'roles' => $roleNames,
                ];
            })
            ->values();
    }

    /**
     * Resolve who authorizes opening/closing the daily balance.
     * - If the acting user has the permission, they authorize themselves.
     * - Otherwise, an active permission-granted user must be selected and verified via password.
     *
     * @throws AuthorizationException
     */
    public static function resolveAuthorizer(
        User $actingUser,
        string $permission,
        ?int $authorizerId = null,
        ?string $authorizerPassword = null
    ): User {
        if ($actingUser->can($permission)) {
            return $actingUser;
        }

        if (!$authorizerId || $authorizerPassword === null || $authorizerPassword === '') {
            throw new AuthorizationException(
                'You do not have permission for this action. Please select an authorized user and enter their password.'
            );
        }

        $authorizer = User::where('id', $authorizerId)
            ->where('is_active', 1)
            ->first();

        if (!$authorizer || !$authorizer->can($permission)) {
            throw new AuthorizationException(
                'The selected user does not have permission to authorize this action.'
            );
        }

        if (!Hash::check($authorizerPassword, $authorizer->password)) {
            throw new AuthorizationException(
                'Invalid password for the selected authorized user.'
            );
        }

        return $authorizer;
    }

    /**
     * Open today's daily balance record.
     *
     * @throws AuthorizationException
     * @throws \DomainException
     */
    public static function openDay(
        User $actingUser,
        float $openingBalance,
        ?int $authorizerId = null,
        ?string $authorizerPassword = null,
        ?string $tz = null
    ): DailyBalance {
        $tz = self::getTimezone($tz);
        $today = self::getTodayDate($tz);
        $existing = DailyBalance::whereDate('date', $today)->first();

        if ($existing && $existing->is_closed) {
            throw new \DomainException("Today's daily balance has already been closed.");
        }

        if ($existing && $existing->is_open) {
            throw new \DomainException("Today's daily balance is already open.");
        }

        $authorizer = self::resolveAuthorizer(
            $actingUser,
            self::PERM_OPEN,
            $authorizerId,
            $authorizerPassword
        );

        $sales = self::calculateTodaySales($tz);
        $opening = round($openingBalance, 2);
        $expected = round($opening + $sales['cash_sales'] + $sales['cash_exchange_in'] - $sales['cash_refunds'], 2);

        $openData = [
            'opening_balance' => $opening,
            'cash_sales' => $sales['cash_sales'],
            'expected_balance' => $expected,
            'closing_balance' => null,
            'is_open' => 1,
            'is_closed' => 0,
            'opened_at' => Carbon::now($tz)->format('Y-m-d H:i:s'),
            'opened_by' => $actingUser->id,
            'opened_authorized_by' => $authorizer->id,
            'closed_at' => null,
            'closed_by' => null,
            'closed_authorized_by' => null,
            'closing_notes' => null,
        ];
        if (Schema::hasColumn('daily_balances', 'cash_refunds')) {
            $openData['cash_refunds'] = $sales['cash_refunds'];
            $openData['cash_exchange_in'] = $sales['cash_exchange_in'];
        }

        $daily = DailyBalance::updateOrCreate(
            ['date' => $today],
            $openData
        );

        return $daily->fresh([
            'openedByUser:id,name,email',
            'openedAuthorizedByUser:id,name,email',
            'closedByUser:id,name,email',
            'closedAuthorizedByUser:id,name,email',
        ]);
    }

    /**
     * Close today's open daily balance record by updating cash_sales, expected_balance, and closing_balance.
     *
     * @throws AuthorizationException
     * @throws \DomainException
     */
    public static function closeDay(
        User $actingUser,
        float $closingBalance,
        ?int $authorizerId = null,
        ?string $authorizerPassword = null,
        ?string $closingNotes = null,
        ?string $tz = null
    ): DailyBalance {
        $tz = self::getTimezone($tz);
        $today = self::getTodayDate($tz);
        $daily = DailyBalance::whereDate('date', $today)->first();

        if (!$daily || !$daily->is_open) {
            throw new \DomainException('No open daily balance found for today.');
        }

        if ($daily->is_closed) {
            throw new \DomainException("Today's daily balance is already closed.");
        }

        $authorizer = self::resolveAuthorizer(
            $actingUser,
            self::PERM_CLOSE,
            $authorizerId,
            $authorizerPassword
        );

        $sales = self::calculateTodaySales($tz);
        $opening = round((float) $daily->opening_balance, 2);
        $cashSales = $sales['cash_sales'];
        $cashRefunds = $sales['cash_refunds'];
        $cashExchangeIn = $sales['cash_exchange_in'];
        $expected = round($opening + $cashSales + $cashExchangeIn - $cashRefunds, 2);
        $closing = round($closingBalance, 2);

        $closeData = [
            'cash_sales' => $cashSales,
            'expected_balance' => $expected,
            'closing_balance' => $closing,
            'is_closed' => 1,
            'closed_at' => Carbon::now($tz)->format('Y-m-d H:i:s'),
            'closed_by' => $actingUser->id,
            'closed_authorized_by' => $authorizer->id,
            'closing_notes' => $closingNotes !== null && trim($closingNotes) !== '' ? trim($closingNotes) : null,
        ];
        if (Schema::hasColumn('daily_balances', 'cash_refunds')) {
            $closeData['cash_refunds'] = $cashRefunds;
            $closeData['cash_exchange_in'] = $cashExchangeIn;
        }

        $daily->update($closeData);

        return $daily->fresh([
            'openedByUser:id,name,email',
            'openedAuthorizedByUser:id,name,email',
            'closedByUser:id,name,email',
            'closedAuthorizedByUser:id,name,email',
        ]);
    }

    public static function getStatusPayload(?User $user = null, ?string $tz = null): array
    {
        $tz = self::getTimezone($tz);
        $user = $user ?? auth()->user();
        $daily = self::syncTodayCashSales($tz) ?? self::getToday($tz);
        $sales = self::calculateTodaySales($tz);

        $state = 'not_opened';
        if ($daily) {
            if ($daily->is_closed) {
                $state = 'closed';
            } elseif ($daily->is_open) {
                $state = 'open';
            }
        }

        $openingBalance = $daily ? round((float) $daily->opening_balance, 2) : 0.00;
        $cashSales = ($daily && $daily->is_closed)
            ? round((float) $daily->cash_sales, 2)
            : $sales['cash_sales'];
        $cashRefunds = ($daily && $daily->is_closed)
            ? round((float) ($daily->cash_refunds ?? 0), 2)
            : $sales['cash_refunds'];
        $cashExchangeIn = ($daily && $daily->is_closed)
            ? round((float) ($daily->cash_exchange_in ?? 0), 2)
            : $sales['cash_exchange_in'];
        $expectedBalance = round($openingBalance + $cashSales + $cashExchangeIn - $cashRefunds, 2);
        $closingBalance = ($daily && $daily->closing_balance !== null)
            ? round((float) $daily->closing_balance, 2)
            : null;
        $variance = $closingBalance !== null
            ? round($closingBalance - $expectedBalance, 2)
            : null;

        $canOpen = self::canOpen($user);
        $canClose = self::canClose($user);

        return [
            'date' => self::getTodayDate($tz),
            'timezone' => $tz,
            'state' => $state,
            'is_open' => $state === 'open',
            'is_closed' => $state === 'closed',
            'opening_balance' => $openingBalance,
            'cash_sales' => $cashSales,
            'cash_refunds' => $cashRefunds,
            'cash_exchange_in' => $cashExchangeIn,
            'card_sales' => $sales['net_card_sales'],
            'total_sales' => $sales['total_sales'],
            'cash_orders_count' => $sales['cash_orders_count'],
            'card_orders_count' => $sales['card_orders_count'],
            'expected_balance' => $expectedBalance,
            'closing_balance' => $closingBalance,
            'variance' => $variance,
            'opened_at' => $daily && $daily->opened_at ? Carbon::parse($daily->opened_at)->format('Y-m-d h:i A') : null,
            'closed_at' => $daily && $daily->closed_at ? Carbon::parse($daily->closed_at)->format('Y-m-d h:i A') : null,
            'opened_by_name' => $daily?->openedByUser?->name,
            'opened_authorized_by_name' => $daily?->openedAuthorizedByUser?->name,
            'closed_by_name' => $daily?->closedByUser?->name,
            'closed_authorized_by_name' => $daily?->closedAuthorizedByUser?->name,
            'closing_notes' => $daily?->closing_notes,
            'can_open' => $canOpen,
            'can_close' => $canClose,
            'current_user_name' => $user?->name,
            'open_authorizers' => $canOpen ? [] : self::getAuthorizedUsers(self::PERM_OPEN)->all(),
            'close_authorizers' => $canClose ? [] : self::getAuthorizedUsers(self::PERM_CLOSE)->all(),
        ];
    }
}
