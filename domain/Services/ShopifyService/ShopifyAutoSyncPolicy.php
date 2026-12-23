<?php

namespace domain\Services\ShopifyService;

final class ShopifyAutoSyncPolicy
{
    /**
     * An unresolved POS order reserves only the variant/location balances it
     * could have deducted. Unknown line identities are treated conservatively.
     */
    public static function eligible(array $row, array $pendingOrders): bool
    {
        if (!$row['mapped'] || !$row['mapping']) return false;

        foreach ($pendingOrders as $order) {
            $location = $order['retailLocation']['id'] ?? null;
            if ($location && $location !== $row['location']['id']) continue;
            if (empty($order['items'])) return false;

            foreach ($order['items'] as $line) {
                $variant = $line['variant']['id'] ?? null;
                $product = $line['variant']['product']['id'] ?? null;
                if ($variant ? $variant === $row['id'] : (!$product || $product === $row['product']['id'])) {
                    return false;
                }
            }
        }
        return true;
    }
}
