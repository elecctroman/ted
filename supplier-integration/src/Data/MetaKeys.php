<?php

declare(strict_types=1);

namespace SupplierIntegration\Data;

final class MetaKeys
{
    public const PRODUCT_SUPPLIER_SOURCE = '_supplier_source';
    public const PRODUCT_SUPPLIER_ID = '_supplier_product_id';
    public const PRODUCT_BUY_PRICE = '_supplier_buy_price';
    public const PRODUCT_CURRENCY = '_supplier_currency';
    public const PRODUCT_LAST_SYNC = '_supplier_last_sync';
    public const PRODUCT_REQUIRE_SCHEMA = '_supplier_require_schema';
    public const PRODUCT_AUTO_SKU = '_auto_sku_generated';

    public const ORDER_SUPPLIER_ORDER_ID = '_supplier_order_id';
    public const ORDER_DETAIL_ID = '_supplier_order_detail_id';
    public const ORDER_DELIVER_ID = '_supplier_deliver_id';
    public const ORDER_DELIVERY_STATUS = '_supplier_delivery_status';
    public const ORDER_DELIVERY_CONTENT = '_supplier_delivery_content';
    public const ORDER_DELIVERY_NOTE = '_supplier_delivery_note';
    public const ORDER_RAW_RESPONSE = '_supplier_raw_response';
}
