<?php

namespace App\Constants;

class Status
{

    const ENABLE = 1;
    const DISABLE = 0;

    const YES = 1;
    const NO = 0;

    const VERIFIED = 1;
    const UNVERIFIED = 0;

    const PAYMENT_INITIATE = 0;
    const PAYMENT_SUCCESS = 1;
    const PAYMENT_PENDING = 2;
    const PAYMENT_REJECT = 3;

    const TICKET_OPEN = 0;
    const TICKET_ANSWER = 1;
    const TICKET_REPLY = 2;
    const TICKET_CLOSE = 3;

    const PRIORITY_LOW = 1;
    const PRIORITY_MEDIUM = 2;
    const PRIORITY_HIGH = 3;

    const USER_ACTIVE = 1;
    const USER_BAN = 0;

    const GOOGLE_PAY = 5001;

    const CUR_BOTH = 1;
    const CUR_TEXT = 2;
    const CUR_SYM = 3;


    const TRACK_INVENTORY = 1;
    const DONT_TRACK_INVENTORY = 0;

    const LOW_STOCK_DISABLE_BUY_BUTTON = 1;
    const LOW_STOCK_UNPUBLISH_PRODUCT = 2;
    const LOW_STOCK_NOTHING = 0;

    /** Percentage off total or product (e.g. 20% off) */
    const COUPON_DISCOUNT_PERCENT = 1;

    /** Flat amount off the entire cart (e.g. $10 off the total) */
    const COUPON_DISCOUNT_FIXED_CART = 2;

    /** Flat amount off each product in the cart (e.g. $5 off per item */
    const COUPON_DISCOUNT_FIXED_PRODUCT = 3;

    const PRODUCT_GROUPED = 'grouped';
    const PRODUCT_EXTERNAL = 'external';
    const PRODUCT_VARIABLE = 'variable';
    const PRODUCT_SIMPLE = 'simple';

    const ORDER_INITIATED  = 0;
    const ORDER_PENDING    = 0;
    const ORDER_PAID       = 1;
    const ORDER_PROCESSING = 2;
    const ORDER_DISPATCHED = 3;
    const ORDER_DELIVERED  = 4;
    const ORDER_RETURNED   = 6;
    const ORDER_CANCELLED  = 7;

    const OFFER_FIXED = 2;
    const OFFER_PERCENT = 1;

    const REVIEW_PENDING = 0;
    const REVIEW_APPROVED = 1;
    const REVIEW_REJECTED = 2;

    const OPENAI_MODEL = 2;
    const GEMINI_MODEL = 1;
}
