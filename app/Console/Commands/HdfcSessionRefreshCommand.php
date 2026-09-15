<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class HdfcSessionRefreshCommand extends Command
{
    protected $signature   = 'gateway:hdfc-refresh {--dry-run : Run without making actual API calls}';
    protected $description = 'Refresh HDFC UPI sessions for all active accounts (runs twice per hour)';

    public function handle(): int
    {
        $this->info('Starting HDFC session refresh...');

        $hdfcAccounts = DB::table('hdfc')
            ->where('status', 'Active')
            ->select('device_id', 'pin', 'number', 'user_id')
            ->get();

        if ($hdfcAccounts->isEmpty()) {
            $this->info('No active HDFC accounts found.');
            return self::SUCCESS;
        }

        $serverName = config('app.url');

        foreach ($hdfcAccounts as $account) {
            $this->processAccount($account, $serverName);
        }

        $this->info('HDFC session refresh complete.');
        return self::SUCCESS;
    }

    private function processAccount(object $account, string $serverUrl): void
    {
        try {
            // Step 1: Get session ID
            $sessionResponse = Http::timeout(30)->get($serverUrl . '/HDFCSoft/sesion.php', [
                'no'     => $account->number,
                'device' => $account->device_id,
            ]);

            if (! $sessionResponse->successful()) {
                Log::warning("HDFC session request failed for number: {$account->number}");
                return;
            }

            $sessionData = $sessionResponse->json();
            $sessionId   = $sessionData['sessionId'] ?? null;
            $status      = $sessionData['status'] ?? null;

            // Update session in database
            DB::table('hdfc')
                ->where('number', $account->number)
                ->update(['seassion' => $sessionId]);

            $this->line("✓ Session refreshed for {$account->number}: {$sessionId}");

            // Step 2: Validate PIN if session is successful
            if ($status === 'Success' && $sessionId) {
                $pinResponse = Http::timeout(30)->get($serverUrl . '/HDFCSoft/pin.php', [
                    'pin'       => $account->pin,
                    'no'        => $account->number,
                    'sessionid' => $sessionId,
                ]);

                $pinData = $pinResponse->json();
                if (($pinData['status'] ?? '') !== 'Success') {
                    Log::warning("HDFC PIN validation failed for {$account->number}");
                }
            }

        } catch (\Exception $e) {
            Log::error("HDFC session refresh error for {$account->number}: " . $e->getMessage());
            $this->error("Error for {$account->number}: " . $e->getMessage());
        }
    }
}
