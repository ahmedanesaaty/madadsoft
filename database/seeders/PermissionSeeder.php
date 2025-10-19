<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $map = [
            'accounting' => [
                'base' => ['view','journal.create','journal.update','report.view'],
                'pro'  => ['ifrs.close_period','ifrs.lock','report.consolidated'],
            ],
            'inventory' => [
                'base' => ['view','item.create','stock.adjust'],
                'pro'  => ['warehouse.multi','stock.audit'],
            ],
            'wallet' => [
                'base' => ['view','transaction.create','transaction.refund'],
                'pro'  => ['pro.settlement','pro.fee.override'],
            ],
            'travel' => [
                'base' => ['view','trip.create','booking.manage'],
                'pro'  => ['pro.route.optimizer','pro.bulk_pricing'],
            ],
        ];
        foreach ($map as $system => $sets) {
            foreach ($sets['base'] as $name) Permission::findOrCreate("$system.$name", 'web');
            foreach ($sets['pro']  as $name) Permission::findOrCreate("$system.$name", 'web');
        }
    }
}
