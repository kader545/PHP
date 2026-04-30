<?php
declare(strict_types=1);

namespace Foncier\Core;

use ReflectionClass;
use ReflectionNamedType;

/**
 * Conteneur IoC simple — injection de dépendances
 */
class Container
{
    /** @var array<string, callable> */
    private array $bindings = [];

    /** @var array<string, mixed> */
    private array $instances = [];

    /** Enregistrer un singleton (instancié une seule fois) */
    public function singleton(string $abstract, callable $factory): void
    {
        $this->bindings[$abstract] = $factory;
    }

    /** Résoudre une dépendance */
    public function make(string $abstract): mixed
    {
        // Singleton déjà instancié
        if (isset($this->instances[$abstract])) {
            return $this->instances[$abstract];
        }

        // Factory enregistrée
        if (isset($this->bindings[$abstract])) {
            $instance = ($this->bindings[$abstract])($this);
            $this->instances[$abstract] = $instance;
            return $instance;
        }

        // Auto-résolution par réflexion
        return $this->build($abstract);
    }

    private function build(string $class): mixed
    {
        $ref = new ReflectionClass($class);

        if (!$ref->isInstantiable()) {
            throw new \RuntimeException("Impossible d'instancier: $class");
        }

        $constructor = $ref->getConstructor();
        if (!$constructor) {
            return new $class();
        }

        $deps = [];
        foreach ($constructor->getParameters() as $param) {
            $type = $param->getType();
            if ($type instanceof ReflectionNamedType && !$type->isBuiltin()) {
                $deps[] = $this->make($type->getName());
            } elseif ($param->isDefaultValueAvailable()) {
                $deps[] = $param->getDefaultValue();
            } else {
                throw new \RuntimeException("Paramètre non résolvable: \${$param->getName()} dans $class");
            }
        }

        $instance = $ref->newInstanceArgs($deps);
        $this->instances[$class] = $instance;
        return $instance;
    }
}
