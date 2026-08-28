<?php

declare(strict_types=1);

namespace statistics\provider\manager;

use statistics\model\PlayerStats;
use statistics\provider\exception\NullDataException;
use statistics\Statistics;

class ProviderDataManager {

    /**
     * @throws NullDataException
     */
    public function prepare(?array $data): PlayerStats {
        if ($data === null) {
            throw new NulldataException();
        }
        return new PlayerStats(
            $data['kills'] ?? 0,
            $data['deaths'] ?? 0,
        );
    }

    public function to_array(PlayerStats $data): array {
        return
        [
            'kills' => $data->kills ?? 0,
            'deaths' => $data->deaths ?? 0,
        ];
    }

    public function getDataToInit(): array {
        return
        [
            'kills' => 'integer',
            'deaths' => 'integer',
        ];
    }
}
