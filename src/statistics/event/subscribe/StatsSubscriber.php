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

namespace statistics\event\subscribe;

use pocketmine\event\EventPriority;
use pocketmine\event\Listener;
use statistics\event\PlayerStatsLoadEvent;
use statistics\event\PlayerStatsSaveEvent;

class StatsSubscriber implements Listener, EventSubscriberInterface {

    public static function getSubscribedEvents(): array {
        return
        [
            PlayerStatsLoadEvent::class => ['onPlayerLoad', EventPriority::HIGH],
            PlayerStatsSaveEvent::class => ['onStatsSave', EventPriority::NORMAL],
        ];
    }

    public function onPlayerLoad(PlayerStatsLoadEvent $event): void {
        #...
    }

    public function onStatsSave(PlayerStatsSaveEvent $event): void {
        //TODO
    }
}