<?php

namespace App\Core\Console;

class Console {
    protected $commands = [];

    public function register($signature, $callback) {
        $this->commands[$signature] = $callback;
    }

    public function run($argv) {
        $command = $argv[1] ?? 'help';
        $args = array_slice($argv, 2);

        if (array_key_exists($command, $this->commands)) {
            call_user_func($this->commands[$command], $args);
        } else {
            echo "Unknown command: $command" . PHP_EOL;
            echo "Available commands:" . PHP_EOL;
            foreach (array_keys($this->commands) as $cmd) {
                echo "  - $cmd" . PHP_EOL;
            }
        }
    }
}
