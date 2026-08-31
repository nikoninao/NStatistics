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

namespace statistics\provider;

use pocketmine\utils\Config;
use statistics\model\PlayerStats;
use statistics\provider\exception\NullDataException;
use statistics\provider\manager\ProviderDataManager;

class JsonProvider extends ProviderDataManager implements StatsProvider {

    private Config $config;

    public function __construct(string $folder) {
        $this->config = new Config($folder . "stats.json", Config::JSON);
    }

    /**
     * @throws NullDataException
     */
    public function load(string $player): PlayerStats{
        $data = $this->config->get(strtolower($player), []);
        $data['nickname'] = $player;
        return $this->prepare($data);
    }

    /**
     * @throws \JsonException
     */
    public function save(string $player, PlayerStats $stats): void{
        $this->config->set(strtolower($player), $this->to_array($stats));
        $this->config->save();
    }

}