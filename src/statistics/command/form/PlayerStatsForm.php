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

namespace statistics\command\form;

use jojoe77777\FormAPI\SimpleForm;
use pocketmine\player\Player;
use statistics\model\PlayerStats;
use statistics\Statistics;

class PlayerStatsForm extends SimpleForm {

    public function __construct(Statistics $plugin, PlayerStats $stats) {
        parent::__construct(
            function(Player $player, ?array $data = null): bool {
                if ($data === null) {
                    return false;
                }
                //TODO
                return true;
            }
        );

        $this->setTitle('Statistics for Player ' . $stats->name);

        $content = 'Kills: ' . $stats->kills;
        $content .= 'Deaths: '. $stats->deaths;
        $content .= 'Blocks Placed: '. $stats->blockPlaced;
        $content .= 'Blocks Broken: '. $stats->blockBroken;

        $this->setContent($content);
    }

}