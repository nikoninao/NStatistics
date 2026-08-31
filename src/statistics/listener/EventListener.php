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

namespace statistics\listener;

use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\block\BlockPlaceEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerDeathEvent;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\player\Player;
use statistics\event\PlayerStatsLoadEvent;
use statistics\manager\PlayerStatsManager;

# это еще перепишу страхово выглядит

final readonly class EventListener implements Listener {

    public function __construct(
        private PlayerStatsManager $stats,
    ) {}

    /**
     * @param PlayerJoinEvent $event
     * @return void
     * @priority HIGH
     */
    public function onJoin(PlayerJoinEvent $event): void {
        $name = $event->getPlayer()->getName();

        $event = new PlayerStatsLoadEvent($event->getPlayer(), []);
        $event->call();

        $this->stats->load($name);
    }

    /**
     * @param PlayerDeathEvent $event
     * @return void
     * @priority NORMAL
     */
    public function onDeath(PlayerDeathEvent $event): void {
        $victim = $event->getEntity();
        if (!$victim instanceof Player) return;

        $this->stats->addDeath($victim->getName());
        $this->stats->save($victim->getName());

        $damage = $victim->getLastDamageCause();
        if (!$damage instanceof EntityDamageByEntityEvent) return;

        $killer = $damage->getDamager();
        if (!$killer instanceof Player) return;

        $this->stats->addKill($killer->getName());
        $this->stats->save($killer->getName());
    }

    public function onBreak(BlockBreakEvent $event): void {
        $player = $event->getPlayer();
        $this->stats->addBlockBroken($player->getName());
    }

    public function onPlace(BlockPlaceEvent $event): void {
        $player = $event->getPlayer();
        $this->stats->addBlockPlaced($player->getName());
    }
}