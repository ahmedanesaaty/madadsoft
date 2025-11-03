<?php
/**
 * إعدادات IFRS محسنة للأداء
 * IFRS Performance Optimized Settings
 */

return [
    /*
    |--------------------------------------------------------------------------
    | User Model
    |--------------------------------------------------------------------------
    */
    'user_model' => 'App\Models\User',

    // ☑️ إضافة لضبط اسم جدول المستخدمين بوضوح
    'user_table'  => 'users',
    'users_table' => 'users',
    
    /*
    |--------------------------------------------------------------------------
    | Locales
    |--------------------------------------------------------------------------
    */
    'locales' => [
        'en_GB',
        'ar_BH'
    ],

    /*
    |--------------------------------------------------------------------------
    | Forex scale
    |--------------------------------------------------------------------------
    */
    'forex_scale' => 4,

    /*
    |--------------------------------------------------------------------------
    | Single Currency account types
    |--------------------------------------------------------------------------
    */
    'single_currency' => [
        \IFRS\Models\Account::BANK
    ],

    /*
    |--------------------------------------------------------------------------
    | DB table prefix
    |--------------------------------------------------------------------------
    */
    'table_prefix' => 'ifrs_',

    /*
    |--------------------------------------------------------------------------
    | Hashing Algorithm
    |--------------------------------------------------------------------------
    */
    'hashing_algorithm' => env('HASHING_ALGORITHM', 'sha256'),

    /*
    |--------------------------------------------------------------------------
    | Performance Optimizations
    |--------------------------------------------------------------------------
    */
    'performance' => [
        'enable_query_cache' => true,
        'cache_ttl' => 3600,
        'enable_eager_loading' => true,
        'max_query_time' => 30,
        'enable_slow_query_log' => true,
        'slow_query_threshold' => 1000,
    ],

    /*
    |--------------------------------------------------------------------------
    | Database Optimizations
    |--------------------------------------------------------------------------
    */
    'database' => [
        'enable_indexes' => true,
        'enable_foreign_keys' => true,
        'enable_soft_deletes' => true,
        'enable_timestamps' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Memory Optimizations
    |--------------------------------------------------------------------------
    */
    'memory' => [
        'enable_garbage_collection' => true,
        'gc_probability' => 1,
        'gc_divisor' => 100,
        'memory_limit' => '512M',
    ],

    /*
    |--------------------------------------------------------------------------
    | Aging Schedule Brackets
    |--------------------------------------------------------------------------
    */
    'aging_schedule_brackets' => [
        'current'           => 30,
        '31 - 90 days'      => 90,
        '91 - 180 days'     => 180,
        '181 - 270 days'    => 270,
        '271 - 365 days'    => 365,
        '365+ (bad debts)' =>  null,
    ],

    /*
    |--------------------------------------------------------------------------
    | Accounts Codes
    |--------------------------------------------------------------------------
    */
    'account_codes' => [
        // BALANCE SHEET 
        \IFRS\Models\Account::NON_CURRENT_ASSET => 0,
        \IFRS\Models\Account::CONTRA_ASSET => 100,
        \IFRS\Models\Account::INVENTORY => 200,
        \IFRS\Models\Account::BANK => 300,
        \IFRS\Models\Account::CURRENT_ASSET => 400,
        \IFRS\Models\Account::RECEIVABLE => 500,
        \IFRS\Models\Account::NON_CURRENT_LIABILITY => 2000,
        \IFRS\Models\Account::CONTROL => 2100,
        \IFRS\Models\Account::CURRENT_LIABILITY => 2200,
        \IFRS\Models\Account::PAYABLE => 2400,
        \IFRS\Models\Account::EQUITY => 3000,
        \IFRS\Models\Account::OPERATING_REVENUE => 4000,
        \IFRS\Models\Account::NON_OPERATING_REVENUE => 4500,
        \IFRS\Models\Account::OPERATING_EXPENSE => 5000,
        \IFRS\Models\Account::DIRECT_EXPENSE => 6000,
        \IFRS\Models\Account::OVERHEAD_EXPENSE => 7000,
        \IFRS\Models\Account::OTHER_EXPENSE => 8000,
        \IFRS\Models\Account::RECONCILIATION => 9000,
    ],

    /*
    |--------------------------------------------------------------------------
    | Glossary
    |--------------------------------------------------------------------------
    */
    'accounts' => [
        \IFRS\Models\Account::NON_CURRENT_ASSET => 'Non Current Asset',
        \IFRS\Models\Account::CONTRA_ASSET => 'Contra Asset',
        \IFRS\Models\Account::INVENTORY => 'Inventory',
        \IFRS\Models\Account::BANK => 'Bank',
        \IFRS\Models\Account::CURRENT_ASSET => 'Current Asset',
        \IFRS\Models\Account::RECEIVABLE => 'Receivable',
        \IFRS\Models\Account::NON_CURRENT_LIABILITY => 'Non Current Liability',
        \IFRS\Models\Account::CONTROL => 'Control',
        \IFRS\Models\Account::CURRENT_LIABILITY => 'Current Liability',
        \IFRS\Models\Account::PAYABLE => 'Payable',
        \IFRS\Models\Account::RECONCILIATION => 'Reconciliation',
        \IFRS\Models\Account::EQUITY => 'Equity',
        \IFRS\Models\Account::OPERATING_REVENUE => 'Operating Revenue',
        \IFRS\Models\Account::OPERATING_EXPENSE => 'Operating Expense',
        \IFRS\Models\Account::NON_OPERATING_REVENUE => 'Non Operating Revenue',
        \IFRS\Models\Account::DIRECT_EXPENSE => 'Direct Expense',
        \IFRS\Models\Account::OVERHEAD_EXPENSE => 'Overhead Expense',
        \IFRS\Models\Account::OTHER_EXPENSE => 'Other Expense',
    ],

    'transactions' => [
        \IFRS\Models\Transaction::CS => 'Cash Sale',
        \IFRS\Models\Transaction::IN => 'Client Invoice',
        \IFRS\Models\Transaction::CN => 'Credit Note',
        \IFRS\Models\Transaction::RC => 'Client Receipt',
        \IFRS\Models\Transaction::CP => 'Cash Purchase',
        \IFRS\Models\Transaction::BL => 'Supplier Bill',
        \IFRS\Models\Transaction::DN => 'Debit Note',
        \IFRS\Models\Transaction::PY => 'Supplier Payment',
        \IFRS\Models\Transaction::CE => 'Contra Entry',
        \IFRS\Models\Transaction::JN => 'Journal Entry',
    ],

    'statements' => [
        \IFRS\Reports\IncomeStatement::TITLE => 'Income Statement',
        \IFRS\Reports\BalanceSheet::TITLE => 'Balance Sheet',
        \IFRS\Reports\TrialBalance::TITLE => 'Trial Balance',
        \IFRS\Reports\CashFlowStatement::TITLE => 'Cash Flow Statement',
    ],

    'balances' => [
        \IFRS\Models\Balance::DEBIT => 'Debit',
        \IFRS\Models\Balance::CREDIT => 'Credit',
    ],

    'reporting_period_status' => [
        \IFRS\Models\ReportingPeriod::OPEN => 'Open',
        \IFRS\Models\ReportingPeriod::CLOSED => 'Closed',
        \IFRS\Models\ReportingPeriod::ADJUSTING => 'Adjusting',
    ],
];
