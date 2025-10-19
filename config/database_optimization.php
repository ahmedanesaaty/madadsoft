<?php
/**
 * تحسينات قاعدة البيانات للأداء
 */

return [
    "mysql" => [
        "options" => [
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ],
    ],
    
    "indexes" => [
        // فهارس مهمة للأداء
        "accounts" => ["username", "email", "phone"],
        "entities" => ["name", "type"],
        "sessions" => ["user_id", "last_activity"],
        "cache" => ["key", "expiration"],
    ],
];