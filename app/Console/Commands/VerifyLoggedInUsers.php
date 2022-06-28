<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class VerifyLoggedInUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:verify-logged-in';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Set logged in field false if users sessions are invalid';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        try {

            foreach (User::all(['id', 'logged_in'])->where('logged_in', '=', true) as $user) {

                $sessions = DB::connection(config('session.connection'))
                    ->table(config('session.table', 'sessions'))
                    ->where('user_id', $user->id)
                    ->orderBy('last_activity', 'desc')
                    ->get();

                $logged_in = false;
                foreach ($sessions as $session) {
                    if (((time() - $session->last_activity)/60) < config('session.lifetime')) {
                        $logged_in = true;
                        break;
                    }
                }

                if (!$logged_in) {
                    Log::debug('Logged out user' . $user->id );
                    $this->info('Logged out user ' . $user->id);
                    $user->logged_in = false;
                    $user->save();
                }

            }
            return 0;

        } catch (\Exception $ex) {

            Log::error($ex->getMessage() . "\n" . $ex->getTraceAsString());
            $this->error($ex->getMessage());
            return 1;
        }
    }
}
