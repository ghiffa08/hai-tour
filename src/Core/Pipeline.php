<?php

namespace App\Core;

class Pipeline {
    protected $passable;
    protected $pipes = [];

    public function send($passable) {
        $this->passable = $passable;
        return $this;
    }

    public function through(array $pipes) {
        $this->pipes = $pipes;
        return $this;
    }

    public function then(callable $destination) {
        $pipeline = array_reduce(
            array_reverse($this->pipes),
            function ($stack, $pipe) {
                return function ($passable) use ($stack, $pipe) {
                    if (is_string($pipe)) {
                        $pipe = new $pipe();
                    }
                    return $pipe->handle($passable, $stack);
                };
            },
            function ($passable) use ($destination) {
                return $destination($passable);
            }
        );

        return $pipeline($this->passable);
    }
}
