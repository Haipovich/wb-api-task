<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\WbApiService;
use Illuminate\Support\Facades\DB;

class WbSync extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'wb:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Synchronizing data from the Wildberries API';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(WbApiService $api)
    {
        $endpoints = [
            'sales'   => ['dateFrom' => '1900-01-01', 'dateTo' => '2026-12-31'],
            'orders'  => ['dateFrom' => '1900-01-01', 'dateTo' => '2026-12-31'],
            'incomes' => ['dateFrom' => '1900-01-01', 'dateTo' => '2026-12-31'],
            'stocks'  => ['dateFrom' => date('Y-m-d')],
        ];

        foreach ($endpoints as $table => $params) {
            $this->info("Data loading from table: $table...");
            $items = $api->fetchData($table, $params);

            foreach ($items as $item) {
                $extId = $item['g_number'] ?? $item['sale_id'] ?? $item['income_id'] ?? $item['nm_id'] ?? $item['srid'] ?? null;

                if (!$extId) {
                    $extId = md5(json_encode($item)); 
                }
                
                DB::table($table)->updateOrInsert(
                    ['external_id' => (string)$extId],
                    [
                        'data' => json_encode($item),
                        'created_at' => now(),
                        'updated_at' => now()
                    ]
                );
            }
            $this->info("Done: $table. Records loaded: " . count($items));
        }

        $this->info('All synchronization completed successfully!');
    }
}
