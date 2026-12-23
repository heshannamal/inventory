<style>
.shopify-page{background:#fff;margin:0 12px;padding:24px}
.shopify-page .table th{background:#333;color:#fff;font-size:11px;font-weight:400;padding:10px;border:0}
.shopify-page .table td{font-size:12px;padding:10px 8px;vertical-align:middle;border-top:1px solid #ddd}
.shopify-page .filter-bar{display:flex;flex-wrap:wrap;gap:8px;align-items:center;padding-bottom:12px;margin-bottom:20px;border-bottom:1px solid #d6d8da}
.shopify-page .filter{border-radius:23px;font-size:12px;height:30px}
.shopify-page .sync-badge{display:inline-block;padding:4px 10px;border-radius:12px;background:#eff1f4;color:#5c656d;font-size:11px}
.shopify-page .sync-badge.ok{background:#e0f7ee;color:#19765a}
.shopify-page .sync-badge.ready{background:#e4f2fb;color:#246c98}
.shopify-page .sync-badge.pending{background:#fff3d8;color:#8a641e}
.shopify-page .gray_button,.shopify-sync .gray_button{background:#eff1f4;border:1px solid #d6d8da;padding:4px 10px;color:#5c656d;font-size:12px;text-decoration:none}
.shopify-page .green_button,.shopify-sync .green_button{background:#40cdb0;border:1px solid #40cdb0;padding:4px 12px;color:white;font-size:12px}
.shopify-page .font_13_gray,.shopify-sync .font_13_gray{font-size:13px;color:#5c656d}
.shopify-page .gray_button:disabled,.shopify-sync .gray_button:disabled{opacity:.5}
.shopify-page #pagination-container,.shopify-sync #pagination-container{flex-wrap:wrap;gap:10px}
.shopify-page #pagination-controls,.shopify-sync #pagination-controls{flex-wrap:wrap}
.shopify-page #pagination-controls .green_button,.shopify-sync #pagination-controls .green_button{background:#47D6B6;color:#fff;box-shadow:0 3px 16px #196F6F29}
.shopify-page #pagination-controls .gray_button,.shopify-sync #pagination-controls .gray_button{box-shadow:0 3px 8px #9CA7A729}
@media(max-width:767px){.shopify-page{padding:12px;margin:0}}

/* ===== Shared Shopify page look Inventory Comparison, Activity History ===== */
.sx-page{display:flex;flex-direction:column;min-height:calc(100vh - 150px);background:#fff;border-radius:6px;margin:0 12px;padding:12px 16px}
.sx-page .sx-toolbar{display:flex;align-items:center;gap:12px;flex-wrap:wrap;padding-bottom:10px;margin-bottom:14px;border-bottom:1px solid #ECEDEE}
.sx-page .sx-count{font-size:13px;color:#5C656D}
.sx-page .sx-search{position:relative;flex:0 1 320px}
.sx-page .sx-search i{position:absolute;left:2px;top:50%;transform:translateY(-50%);color:#B3B3B3;font-size:14px}
.sx-page .sx-search input{width:100%;padding:6px 6px 6px 22px;border:0;border-bottom:1px solid #D6D8DA;outline:0;background:none;font-size:13px;color:#14191D}
.sx-page .sx-search input:focus{border-bottom-color:#47D6B6}
.sx-page .sx-check{display:inline-flex;align-items:center;gap:6px;margin:0;font-size:12px;color:#14191D;cursor:pointer}
.sx-page .sx-check input{accent-color:#47D6B6}
.sx-page .sx-btn{display:inline-flex;align-items:center;gap:5px;padding:5px 12px;font-size:12px;text-transform:uppercase;color:#8A9198;background:#F4F5F6;border:1px solid #D6D8DA;border-radius:4px;text-decoration:none;white-space:nowrap;cursor:pointer}
.sx-page .sx-btn:hover{color:#14191D;border-color:#B3B3B3}
.sx-page .sx-table{margin:0}
.sx-page .sx-table thead th{background:#6F6F6F;color:#fff;font-size:12px;font-weight:600;text-transform:uppercase;padding:10px 8px;border:0;white-space:nowrap}
.sx-page .sx-table td{font-size:13px;padding:8px;vertical-align:middle;border-top:0;border-bottom:1px solid #ECEDEE}
.sx-page .sx-table tbody tr:hover{background:#FAFBFB}
.sx-page .sx-table a{color:#14191D;text-decoration:none}
.sx-page .sx-table a:hover{color:#47D6B6}
.sx-page .sync-badge{padding:2px 10px;border:1px solid transparent}
.sx-page .sync-badge.ok{background:#E8F8EE;color:#3BAA6B;border-color:#CDEFD9}
.sx-page .sync-badge.pending{background:#FFF6D6;color:#E0A800;border-color:#FBE6A2}
.sx-page .sx-details summary{display:inline-flex;align-items:center;gap:6px;list-style:none;font-size:12px;text-transform:uppercase;color:#14191D;cursor:pointer}
.sx-page .sx-details summary::-webkit-details-marker{display:none}
.sx-page .sx-details summary:before{content:"\203A";font-size:16px;line-height:1;transition:transform .15s}
.sx-page .sx-details[open] summary:before{transform:rotate(90deg)}
.sx-page .sx-details pre{margin:6px 0 0;padding:8px;background:#F7F7F7;border-radius:4px;white-space:pre-wrap;font-size:11px}
.sx-page #pagination-container{border-top:0!important;padding:14px 0 0!important;margin-top:auto}
.sx-page #pagination-info{font-size:12px!important;color:#8A9198!important}
.sx-page #pagination-controls{gap:6px!important}
.sx-page #pagination-controls .gray_button,.sx-page #pagination-controls .green_button{min-width:28px!important;height:28px;padding:0 8px!important;display:inline-flex!important;align-items:center;justify-content:center;border-radius:4px!important;box-shadow:none!important;font-size:12px!important}
.sx-page #pagination-controls .gray_button{background:none!important;border:1px solid transparent!important;color:#8A9198!important}
.sx-page #pagination-controls .green_button{background:#F4F5F6!important;border:1px solid #D6D8DA!important;color:#14191D!important}
.sx-page #pagination-controls .gray_button:disabled{color:#D0D3D6!important}
@media(max-width:767px){.sx-page{margin:0}.sx-page .sx-search{flex:1 1 100%}}
</style>