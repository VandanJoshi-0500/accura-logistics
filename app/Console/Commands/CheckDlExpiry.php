<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Driver; // Import your Driver model
use App\Mail\DlExpiryNotification; // Import your Mailable
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class CheckDlExpiry extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'drivers:check-dl-expiry';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Checks for driver licenses expiring in 7 days and sends a notification email';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for expiring driver licenses...');

        // The date 7 days from now
        $targetDate = Carbon::now()->addDays(7)->toDateString();

        // The admin email address from the .env file
        $adminEmail = env('ADMIN_EMAIL_ADDRESS');

        if (!$adminEmail) {
            $this->error('Admin email address is not configured in .env file.');
            return 1; // Exit with an error
        }

        // Find all drivers whose DL expires on the target date
        $expiringDrivers = Driver::whereDate('dl_expiry', $targetDate)->get();

        if ($expiringDrivers->isEmpty()) {
            $this->info('No licenses expiring in 7 days.');
            return 0; // Exit successfully
        }

        foreach ($expiringDrivers as $driver) {
            $this->info("Sending notification for driver: {$driver->driver_name}");
            Mail::to($adminEmail)->send(new DlExpiryNotification($driver));
        }

        $this->info('All notifications sent successfully!');
        return 0;
    }
}
