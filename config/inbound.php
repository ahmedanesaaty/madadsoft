<?php

return [
    'require_signature'   => (bool) env('INBOUND_REQUIRE_SIGNATURE', false),
    'webhook_secret'      => (string) env('INBOUND_WEBHOOK_SECRET', ''),
    'accept_skew_ms'      => (int) env('INBOUND_ACCEPT_SKEW_MS', 300000),
    'idempotency_ttl_sec' => (int) env('IDEMPOTENCY_TTL_SEC', 86400),
    'max_body_bytes'      => (int) env('MAX_BODY_BYTES', 2_097_152),
];