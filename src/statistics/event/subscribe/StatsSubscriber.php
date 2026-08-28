<?php

declare(strict_types=1);

namespace statistics\event\subscribe;

use pocketmine\event\EventPriority;
use pocketmine\event\Listener;
use statistics\event\PlayerStatsLoadEvent;

class StatsSubscriber implements Listener, EventSubscriberInterface {

    public static function getSubscribedEvents(): array {
        return
        [
            PlayerStatsLoadEvent::class => ['onPlayerLoad', EventPriority::HIGH],
        ];
    }

    public function onPlayerLoad(PlayerStatsLoadEvent $event): void {
        #...
    }
}