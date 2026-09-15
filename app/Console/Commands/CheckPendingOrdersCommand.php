<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use Illuminate\Support\Facades\Log;

class CheckPendingOrdersCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:check-pending';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check and update status of pending orders older than 5 minutes';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting pending orders check...');

        // Find orders that have been pending for more than 5 minutes
        $pendingOrders = Order::where('status', 'PENDING')
            ->where('create_date', '<', now()->subMinutes(5))
            ->get();

        $count = 0;
        foreach ($pendingOrders as $order) {
            // Ideally, we would call a service to check status with the gateway
            // For now, we will mark very old pending orders (older than 1 hour) as FAILED to prevent indefinite pending
            if ($order->create_date < now()->subHour()) {
                $order->update(['status' => 'FAILURE']);
                $count++;
                Log::info("Order {$order->order_id} marked as FAILURE due to timeout.");
            }
        }

        $this->info("Completed. Updated {$count} orders.");
    }
}
