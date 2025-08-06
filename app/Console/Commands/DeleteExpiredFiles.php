<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use RCare\Patients\Models\PatientUploadFile;
use URL;

class DeleteExpiredFiles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:delete-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = Carbon::now();

       

        // Get all files that are not already deleted
        $files = PatientUploadFile::where('is_Expired', 0)->get(); // Or add conditions like ->whereNull('deleted_at')

        $base_url = strtolower(URL::to('/'));

        $expiryDays = DB::table('ren_core.domain_features')
                ->where('url', $base_url)
                ->value('file_expired');

        foreach ($files as $file) {

            if ($expiryDays === null) {
                \Log::warning("Missing 'file_expired' config for domain: {$base_url}");
                continue;
            }

            $expiryDate = $file->created_at->copy()->addDays($expiryDays);
            $key = parse_url($file->file_url, PHP_URL_PATH);

            // Remove leading slash if present
            $key = ltrim($key, '/');
            if ($expiryDate->isPast()) {
                echo "enter here";
                try {
                    Storage::disk('spaces')->delete($key);
                    //$file->delete(); // or use soft delete

                     // ✅ Update is_expired = 1
                        $file->update(['is_Expired' => 1]);

                    $this->info("Deleted: {$key}");
                } catch (\Exception $e) {
                    \Log::error("Error deleting {$key}: " . $e->getMessage());
                }
            }
        }

        $this->info("Expired file cleanup completed.");
    }
}
