<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PaybillTransaction;

class RetryPaybillTransactions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * php artisan paybill:retry
     */
    protected $signature = 'paybill:retry';

    /**
     * The console command description.
     */
    protected $description = 'Retry storing failed Paybill transactions from JSON log file';

    public function handle()
    {
        $filePath = storage_path('logs/failed_paybill.json');

        if (!file_exists($filePath)) {
            $this->info("No failed transactions file found.");
            return 0;
        }

        $failedRequests = json_decode(file_get_contents($filePath), true);

        if (empty($failedRequests)) {
            $this->info("No failed transactions to process.");
            return 0;
        }

        $successful = [];
        $remaining = [];

        foreach ($failedRequests as $entry) {
            try {
                $payload = $entry['payload'] ?? [];

                PaybillTransaction::create([
                    'callback_type'        => $payload['callbackType'] ?? null,
                    'customer_name'        => $payload['customer']['name'] ?? null,
                    'customer_mobile'      => $payload['customer']['mobileNumber'] ?? null,
                    'customer_reference'   => $payload['customer']['reference'] ?? null,

                    'transaction_date'     => $payload['transaction']['date'] ?? now(),
                    'transaction_reference'=> $payload['transaction']['reference'] ?? null,
                    'payment_mode'         => $payload['transaction']['paymentMode'] ?? null,
                    'amount'               => $payload['transaction']['amount'] ?? 0,
                    'currency'             => $payload['transaction']['currency'] ?? 'KES',
                    'bill_number'          => $payload['transaction']['billNumber'] ?? null,
                    'served_by'            => $payload['transaction']['servedBy'] ?? null,
                    'additional_info'      => $payload['transaction']['additionalInfo'] ?? null,
                    'order_amount'         => $payload['transaction']['orderAmount'] ?? 0,
                    'service_charge'       => $payload['transaction']['serviceCharge'] ?? 0,
                    'order_currency'       => $payload['transaction']['orderCurrency'] ?? 'KES',
                    'status'               => $payload['transaction']['status'] ?? 'FAILED',
                    'remarks'              => $payload['transaction']['remarks'] ?? null,

                    'bank_reference'       => $payload['bank']['reference'] ?? null,
                    'transaction_type'     => $payload['bank']['transactionType'] ?? null,
                    'account'              => $payload['bank']['account'] ?? null,
                ]);

                $this->info("✅ Retried successfully: " . json_encode($payload));
                $successful[] = $entry;

            } catch (\Exception $e) {
                $this->error("❌ Retry failed: " . $e->getMessage());
                $remaining[] = $entry;
            }
        }

        // Rewrite failed file with remaining only
        file_put_contents($filePath, json_encode($remaining, JSON_PRETTY_PRINT));

        $this->info("Done. Successful: " . count($successful) . " | Remaining: " . count($remaining));

        return 0;
    }
}
