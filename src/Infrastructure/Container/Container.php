<?php

namespace VMBCPOS\Infrastructure\Container;

class Container
{
    private array $bindings = [];
    private array $instances = [];

    public function bind(
        string $abstract,
        callable | string $concrete,
        bool $singleton = false
    ) {
        $this->bindings[$abstract] = [
            'concrete' => $concrete,
            'singleton' => $singleton
        ];
    }

    public function singleton(string $abstract, callable | string $concrete)
    {
        $this->bind($abstract, $concrete, true);
    }

    public function make(string $abstract)
    {
        if (isset($this->instances[$abstract])) {
            return $this->instances[$abstract];
        }

        if (!isset($this->bindings[$abstract])) {
            throw new \Exception("Nothing bound in container for '{$abstract}'");
        }

        $concrete = $this->bindings[$abstract]['concrete'];

        $object = is_callable($concrete) ? $concrete($this) : new $concrete();

        if ($this->bindings[$abstract]['singleton']) {
            $this->instances[$abstract] = $object;
        }

        return $object;
    }
}
