<?php

namespace App\Console;

use Illuminate\Foundation\Console\ServeCommand as BaseServeCommand;

class ServeCommand extends BaseServeCommand
{
    protected function serverCommand(): array
    {
        $server = base_path('bootstrap/server.php');

        if (! is_file($server)) {
            $this->error('Файл bootstrap/server.php не найден.');

            return [];
        }

        return [
            php_binary(),
            '-S',
            $this->host().':'.$this->port(),
            $server,
        ];
    }
}
