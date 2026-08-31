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

namespace statistics\command;

use CortexPE\Commando\args\RawStringArgument;
use CortexPE\Commando\BaseCommand;
use CortexPE\Commando\exception\ArgumentOrderException;
use pocketmine\command\CommandSender;
use pocketmine\player\Player;
use statistics\command\form\PlayerStatsForm;
use statistics\Statistics;

class StatsFormCommand extends BaseCommand {
    public function __construct(Statistics $plugin) {
        parent::__construct(
            $plugin,
            'stats-form',
            'Show statistics in form',
            ['usr', 'statistics']
        );
        $this->setPermission('statistics.command');
    }

    /**
     * @throws ArgumentOrderException
     */
    public function prepare(): void {
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
        if (!$sender instanceof Player) {
            return;
        }

        /** @var Statistics $plugin */
        $plugin = $this->getOwningPlugin();

        $stats = $plugin->playerStatsManager->get(strtolower($sender->getName()));
        $form = new PlayerStatsForm($plugin, $stats);
        $form->sendToPlayer($sender);
    }

    private function formatKd(int $kills, int $deaths): string {
        if ($deaths === 0) {
            return $kills > 0 ? number_format($kills, 2) : '0.00';
        }
        return number_format($kills / $deaths, 2);
    }

    public function getPermission() {
    }
}