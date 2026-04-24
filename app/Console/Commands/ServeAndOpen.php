<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Process;

class ServeAndOpen extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'serve:open';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Serve the application and open it in the browser';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting Laravel development server: http://127.0.0.1:8000');
        
        // Open the browser
        if (PHP_OS_PKG_ADDR === 'mac' || PHP_OS === 'Darwin') {
            exec('open http://127.0.0.1:8000');
        } elseif (PHP_OS === 'WINNT') {
            exec('start http://127.0.0.1:8000');
        } else {
            exec('xdg-open http://127.0.0.1:8000');
        }

        // Run the serve command
        $this->call('serve');
    }
}
