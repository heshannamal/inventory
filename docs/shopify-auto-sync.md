# Hourly Shopify synchronization

Deploy migrations and clear cached config. Keep Laravel's scheduler running every minute (the Shopify command is scheduled hourly).

```sh
php artisan migrate --force
php artisan optimize:clear
php artisan schedule:list
php artisan shopify:auto-sync
```

The automatic switch is independent of incomplete mappings. Active matched stock is reconciled in both directions. Shopify POS orders are imported first; unresolved orders defer only affected variant/location balances (unknown order details defer inbound stock until known). Encore movements use persisted idempotency keys and compare-and-set deltas, not absolute stock overwrites. Inbound balances including zero are confirmed on two separate observations retained for four hours to avoid double deducting an order Shopify has not exposed yet. Use a persistent cache store shared by the scheduler and web application.

The first run after upgrade records a local product ID baseline; new active Encore Custom (sales channel 2) products become export candidates. To explicitly approve an existing **unmatched** local product for export, set `SHOPIFY_EXPORT_PRODUCT_IDS` to a comma-separated list of sub-product IDs (not parent product IDs). The worker rejects existing exact Shopify titles and unverified handles. Automatic new-product exports wait for unmatched Shopify products to be reviewed; explicit approvals can bypass this catalogue guard. A unique active location mapping, valid retail price and 1–100 unique active size/color stock variants are required. Product creation uses a durable export plan and deterministic Shopify handle, and stores the variant mappings. Existing listings are not republished. Shopify app scopes must include read/write products, inventory, read locations and read orders as applicable.

Run logs show starts, disabled runs, completed cycles, stock and product changes, and errors. Review failed/uncertain transactions instead of manually replaying them. If the logs never show a start, check server cron, PHP runtime, migrations and Laravel logs. Database outages and invalid store configuration can prevent database logging.

The worker does not publish products to additional online channels or automatically guess unmatched variants. The first historic reconciliation treats Shopify as the source for matched discrepancies with no recorded outbound local movement.
