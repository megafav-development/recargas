<?php

namespace App\Jobs;

use App\Mail\NewLoginLocation;
use App\Models\User;
use App\Services\LocationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class VerifyNewLocation implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 1;

    public $timeout = 60;

    protected $user;
    protected $ip;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(User $user, $ip)
    {
        $this->user = $user;
        $this->ip = $ip;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(LocationService $locationService)
    {
        $last_location = $this->user->last_location;
        $response = $locationService->queryLocation($this->ip);
        if ($response->successful() && isset($response['country_code']) && !empty($response['country_code']) && $response['country_code'] != '-') {
            if (empty($last_location) ||
                    (isset($last_location['country_code'])) &&
                    str($response['country_code']) !== str($last_location['country_code'])) {

                Mail::to($this->user)->send(new NewLoginLocation($response));
                $this->user->last_location = $response->json();
                $this->user->save();
            }
        } else {
            Log::error("Location service error for IP " . $this->ip . "\n"  . json_encode($response->json()));
        }
    }
}
