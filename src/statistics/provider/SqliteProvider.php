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

use SQLite3;
use statistics\model\PlayerStats;
use statistics\provider\exception\NotFoundUserException;
use statistics\provider\exception\NullDataException;
use statistics\provider\manager\ProviderDataManager;

class SqliteProvider extends ProviderDataManager implements StatsProvider {

    private SQLite3 $db;

    public function __construct(string $folder) {
        try {
            $path = $folder . 'stats.db';
            $this->db = new SQLite3($path);
        } catch (\Exception $e) {}
    }

    private function init(): void {
        $columns = [];
        foreach ($this->getDataToInit() as $name => $type) {
            $sqlType = match ($type) {
                'integer' => 'INTEGER NOT NULL DEFAULT 0',
                'string'  => 'TEXT NOT NULL DEFAULT ""',
                'float'   => 'REAL NOT NULL DEFAULT 0.0',
                default   => 'TEXT',
            };
            $columns[] = "`$name` $sqlType";
        }

        $this->db->exec("
            CREATE TABLE IF NOT EXISTS `player_stats` (
                `player` TEXT PRIMARY KEY COLLATE NOCASE,
                " . implode(",\n            ", $columns) . "
            );
        ");
    }

    /**
     * @throws NullDataException
     * @throws NotFoundUserException
     */
    public function load(string $player): PlayerStats {
        $stmt = $this->db->prepare('
            SELECT kills, deaths 
            FROM player_stats 
            WHERE player = :player
        ');
        $stmt->bindValue(':player', strtolower($player), SQLITE3_TEXT);
        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);
        if ($row === false) {
            throw new NotFoundUserException($player);
        }
        $row['nickname'] = $player;
        return $this->prepare($row);
    }

    public function save(string $player, PlayerStats $stats): void {
        $data = $this->to_array($stats);
        $columns = implode('`, `', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        $stmt = $this->db->prepare("
            INSERT OR REPLACE INTO player_stats 
            (`player`, $columns) 
            VALUES (:player, $placeholders)
        ");
        $stmt->bindValue(':player', strtolower($player), SQLITE3_TEXT);
        foreach ($data as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }
        $stmt->execute();
    }

    public function __destruct() {
        $this->db->close();
    }
}