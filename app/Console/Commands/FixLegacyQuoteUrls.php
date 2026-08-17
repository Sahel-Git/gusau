<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FixLegacyQuoteUrls extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notifications:fix-legacy-quotes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fixes legacy quote notification URLs';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $notifications = DB::table('notifications')->get();
        $count = 0;

        foreach ($notifications as $notification) {
            $data = json_decode($notification->data, true);
            $changed = false;

            if (isset($data['action_url']) && strpos($data['action_url'], 'http://localhost:8000/quotes/') !== false) {
                // Verify it's a Quote notification
                if (strpos($notification->type, 'UserNotification') !== false) {
                    $data['action_url'] = str_replace('http://localhost:8000/quotes/', 'http://localhost:8000/user/quotes/', $data['action_url']);
                    $changed = true;
                }
            } elseif (isset($data['url']) && strpos($data['url'], 'http://localhost:8000/quotes/') !== false) {
                 if (strpos($notification->type, 'UserNotification') !== false) {
                    $data['url'] = str_replace('http://localhost:8000/quotes/', 'http://localhost:8000/user/quotes/', $data['url']);
                    $changed = true;
                }
            }

            if ($changed) {
                DB::table('notifications')->where('id', $notification->id)->update([
                    'data' => json_encode($data)
                ]);
                $count++;
                $this->info("Repaired notification ID: {$notification->id}");
            }
        }

        $this->info("Total legacy quote notifications repaired: $count");
    }
}
