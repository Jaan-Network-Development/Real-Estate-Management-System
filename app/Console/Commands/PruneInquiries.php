<?php

namespace App\Console\Commands;

use App\Models\Agency;
use App\Models\Inquiry;
use App\Models\Setting;
use App\Support\Tenancy;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

#[Signature('app:prune-inquiries')]
#[Description('Delete inquiries older than each agency\'s chosen retention period')]
class PruneInquiries extends Command
{
    public function handle(): int
    {
        Agency::query()->each(function (Agency $agency): void {
            Tenancy::run($agency->id, function () use ($agency): void {
                $months = (int) Setting::get('inquiry_retention_months');

                if ($months < 1) {
                    return;
                }

                $deleted = Inquiry::where('updated_at', '<', now()->subMonthsNoOverflow($months))->delete();

                if ($deleted > 0) {
                    Log::info('Pruned old inquiries.', ['agency_id' => $agency->id, 'count' => $deleted]);
                }
            });
        });

        return self::SUCCESS;
    }
}
