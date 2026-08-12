<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;
class ServeLocal extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'serve:local';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Inicia o servidor Laravel acessível na rede local';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Iniciando servidor em 0.0.0.0:8000 ...');

        $process = new Process(['php', 'artisan', 'serve', '--host=0.0.0.0', '--port=8000']);
        $process->setTimeout(null); // sem limite de tempo
        $process->run();
        return 0;
    }
}
