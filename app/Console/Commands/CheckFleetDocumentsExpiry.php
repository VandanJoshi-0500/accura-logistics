<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Fleet; // Make sure to import your Fleet model
use App\Mail\FleetDocumentExpiryNotification; // We will create this next
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class CheckFleetDocumentsExpiry extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fleets:check-expiry';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Checks for fleet documents (RTO, PUC, Insurance, Fitness) expiring within 7 days';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for expiring fleet documents...');

        $startDate = Carbon::now();
        $endDate = Carbon::now()->addDays(7);
        $adminEmail = env('ADMIN_EMAIL_ADDRESS');

        if (!$adminEmail) {
            $this->error('Admin email address is not configured in .env file.');
            return 1;
        }

        // Find any fleet where at least one document is expiring in the next 7 days
        $fleets = Fleet::where(function ($query) use ($startDate, $endDate) {
            $query->whereBetween('rto_expire_date', [$startDate, $endDate])
                ->orWhereBetween('puc_expire_date', [$startDate, $endDate])
                ->orWhereBetween('insurence_expire_date', [$startDate, $endDate])
                ->orWhereBetween('fitness_expire_date', [$startDate, $endDate]);
        })->get();

        if ($fleets->isEmpty()) {
            $this->info('No fleet documents are expiring in the next 7 days.');
            return 0;
        }

        foreach ($fleets as $fleet) {
            // Now, check which specific document is expiring for this fleet
            $this->checkAndSendNotification($fleet, 'rto_expire_date', 'RTO Permit', $adminEmail);
            $this->checkAndSendNotification($fleet, 'puc_expire_date', 'PUC Certificate', $adminEmail);
            $this->checkAndSendNotification($fleet, 'insurence_expire_date', 'Insurance Policy', $adminEmail);
            $this->checkAndSendNotification($fleet, 'fitness_expire_date', 'Fitness Certificate', $adminEmail);
        }

        $this->info('All notifications sent successfully!');
        return 0;
    }

    /**
     * Helper function to check a single date and send a notification if it's expiring.
     */
    private function checkAndSendNotification($fleet, $dateColumn, $documentName, $adminEmail)
    {
        $expiryDate = Carbon::parse($fleet->$dateColumn);
        $now = Carbon::now();

        // Check if the expiry date is within the next 7 days (and not in the past)
        if ($expiryDate->isBetween($now, $now->copy()->addDays(7))) {
            $daysLeft = $now->diffInDays($expiryDate, false);

            $this->info("Vehicle '{$fleet->vehicle_no}': {$documentName} expires in {$daysLeft} days. Sending email...");

            // Send the email notification
            Mail::to($adminEmail)->send(new FleetDocumentExpiryNotification($fleet, $documentName, $expiryDate, $daysLeft));
        }
    }
}
