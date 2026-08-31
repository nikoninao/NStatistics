<?php

/**
 *
 *
 * ╭━╮╱╭╮╭╮╱╱╱╱╭╮
 * ┃┃╰╮┃┃┃┃╱╱╱╱┃┃
 * ┃╭╮╰╯┣┫┃╭┳━━┫┃╭━━┳╮╱╭┳━━┳━━╮
 * ┃┃╰╮┃┣┫╰╯┫╭╮┃┃┃╭╮┃┃╱┃┃┃━┫┃━┫
 * ┃┃╱┃┃┃┃╭╮┫╰╯┃╰┫╭╮┃╰━╯┃┃━┫┃━┫
 * ╰╯╱╰━┻┻╯╰┻━━┻━┻╯╰┻━╮╭┻━━┻━━╯
 * ╱╱╱╱╱╱╱╱╱╱╱╱╱╱╱╱╱╭━╯┃
 * ╱╱╱╱╱╱╱╱╱╱╱╱╱╱╱╱╱╰━━╯
 *
 * Автор сия чуда
 * t.me/Nxklyee
 *
 */

declare(strict_types=1);

namespace statistics\provider\factory;

use InvalidArgumentException;
use statistics\provider\JsonProvider;
use statistics\provider\SqliteProvider;
use statistics\provider\StatsProvider;
use statistics\provider\YamlProvider;

class ProviderFactory {

    /** @var array<string, class-string<StatsProvider>> */
    private array $providers;

    public function __construct() {
        $this->providers = [
            'yaml' => YamlProvider::class,
            'sqlite' => SqliteProvider::class,
            'json' => JsonProvider::class,
        ];
    }

    public function register(string $type, string $className): void {
        if (!is_subclass_of($className, StatsProvider::class)) {
            throw new InvalidArgumentException("$className must implement StatsProvider");
        }
        $this->providers[$type] = $className;
    }

    /**
     * @param string $type
     * @param string $dataFolder
     * @return StatsProvider
     */
    public function create(string $type, string $dataFolder): StatsProvider {
        if (!isset($this->providers[$type])) {
            throw new InvalidArgumentException("Unknown provider: $type");
        }

        $className = $this->providers[$type];
        return new $className($dataFolder);
    }
}