<?php
declare(strict_types=1);

namespace App\Models;

use RuntimeException;
use SQLite3;

final class RfqRepository
{
    public const VALID_STATUSES = ['new', 'reviewing', 'quoted', 'closed'];

    public function __construct(private string $storagePath)
    {
        if (!is_dir($storagePath) && !mkdir($storagePath, 0755, true) && !is_dir($storagePath)) {
            throw new RuntimeException('RFQ storage directory could not be created.');
        }
    }

    /** @param array{name:string,email:string,phone:string,category:string,quantity:?int,details:string} $rfq */
    public function create(array $rfq): void
    {
        $rfq['status'] = 'new';
        if (class_exists(SQLite3::class)) {
            try {
                $this->saveToSqlite($rfq);
                return;
            } catch (\Throwable) {
                // Fall back to JSON file if SQLite database cannot be opened/written.
            }
        }

        $this->saveToJson($rfq);
    }

    /** @return list<array<string, mixed>> */
    public function all(): array
    {
        if (class_exists(SQLite3::class)) {
            try {
                return $this->allFromSqlite();
            } catch (\Throwable) {
                // Fall back to JSON storage.
            }
        }

        return $this->allFromJson();
    }

    public function updateStatus(string $id, string $status): void
    {
        if (!in_array($status, self::VALID_STATUSES, true)) {
            throw new RuntimeException('Invalid RFQ status.');
        }

        if (class_exists(SQLite3::class) && is_file($this->sqlitePath())) {
            try {
                $db = $this->openSqlite();
                $stmt = $db->prepare('UPDATE rfqs SET status = :status WHERE id = :id');
                $stmt->bindValue(':status', $status, SQLITE3_TEXT);
                $stmt->bindValue(':id', (int) $id, SQLITE3_INTEGER);
                $stmt->execute();
                return;
            } catch (\Throwable) {
                // Fall through to JSON.
            }
        }

        $items = $this->allFromJson();
        foreach ($items as &$item) {
            if ((string) ($item['id'] ?? '') === $id) {
                $item['status'] = $status;
            }
        }
        unset($item);
        $this->writeJson($items);
    }

    public function delete(string $id): void
    {
        if (class_exists(SQLite3::class) && is_file($this->sqlitePath())) {
            try {
                $db = $this->openSqlite();
                $stmt = $db->prepare('DELETE FROM rfqs WHERE id = :id');
                $stmt->bindValue(':id', (int) $id, SQLITE3_INTEGER);
                $stmt->execute();
                return;
            } catch (\Throwable) {
                // Fall through to JSON.
            }
        }

        $items = array_values(array_filter(
            $this->allFromJson(),
            static fn (array $item): bool => (string) ($item['id'] ?? '') !== $id
        ));
        $this->writeJson($items);
    }

    private function sqlitePath(): string
    {
        return $this->storagePath . '/.hassh_wears.sqlite';
    }

    private function jsonPath(): string
    {
        return $this->storagePath . '/.rfqs.json';
    }

    private function openSqlite(): SQLite3
    {
        $db = new SQLite3($this->sqlitePath());
        $db->exec(
            'CREATE TABLE IF NOT EXISTS rfqs ('
            . 'id INTEGER PRIMARY KEY AUTOINCREMENT, '
            . 'name TEXT NOT NULL, '
            . 'email TEXT NOT NULL, '
            . 'phone TEXT, '
            . 'category TEXT, '
            . 'quantity INTEGER, '
            . 'details TEXT, '
            . "status TEXT NOT NULL DEFAULT 'new', "
            . 'created_at TEXT NOT NULL)'
        );
        $hasStatus = false;
        $cols = $db->query('PRAGMA table_info(rfqs)');
        while ($cols && ($row = $cols->fetchArray(SQLITE3_ASSOC))) {
            if (($row['name'] ?? '') === 'status') {
                $hasStatus = true;
                break;
            }
        }
        if (!$hasStatus) {
            $db->exec("ALTER TABLE rfqs ADD COLUMN status TEXT NOT NULL DEFAULT 'new'");
        }
        return $db;
    }

    private function saveToSqlite(array $rfq): void
    {
        $db = $this->openSqlite();
        $statement = $db->prepare(
            'INSERT INTO rfqs (name, email, phone, category, quantity, details, status, created_at) '
            . 'VALUES (:name, :email, :phone, :category, :quantity, :details, :status, :created_at)'
        );
        $statement->bindValue(':name', $rfq['name'], SQLITE3_TEXT);
        $statement->bindValue(':email', $rfq['email'], SQLITE3_TEXT);
        $statement->bindValue(':phone', $rfq['phone'], SQLITE3_TEXT);
        $statement->bindValue(':category', $rfq['category'], SQLITE3_TEXT);
        $statement->bindValue(':quantity', $rfq['quantity'], SQLITE3_INTEGER);
        $statement->bindValue(':details', $rfq['details'], SQLITE3_TEXT);
        $statement->bindValue(':status', $rfq['status'] ?? 'new', SQLITE3_TEXT);
        $statement->bindValue(':created_at', gmdate('c'), SQLITE3_TEXT);
        if (!$statement->execute()) {
            throw new RuntimeException('RFQ could not be saved.');
        }
    }

    /** @return list<array<string, mixed>> */
    private function allFromSqlite(): array
    {
        if (!is_file($this->sqlitePath())) {
            return $this->allFromJson();
        }
        $db = $this->openSqlite();
        $res = $db->query('SELECT id, name, email, phone, category, quantity, details, status, created_at FROM rfqs ORDER BY id DESC');
        $rows = [];
        while ($res && ($row = $res->fetchArray(SQLITE3_ASSOC))) {
            $rows[] = $row;
        }
        return $rows;
    }

    private function saveToJson(array $rfq): void
    {
        $rfqs = $this->allFromJson();
        $rfq['id'] = bin2hex(random_bytes(6));
        $rfq['status'] = $rfq['status'] ?? 'new';
        $rfq['created_at'] = gmdate('c');
        array_unshift($rfqs, $rfq);
        $this->writeJson($rfqs);
    }

    /** @return list<array<string, mixed>> */
    private function allFromJson(): array
    {
        $file = $this->jsonPath();
        if (!is_file($file)) {
            return [];
        }
        $contents = file_get_contents($file);
        if ($contents === false || trim($contents) === '') {
            return [];
        }
        $decoded = json_decode($contents, true);
        return is_array($decoded) ? array_values($decoded) : [];
    }

    /** @param list<array<string, mixed>> $rfqs */
    private function writeJson(array $rfqs): void
    {
        $handle = fopen($this->jsonPath(), 'c+');
        if ($handle === false || !flock($handle, LOCK_EX)) {
            throw new RuntimeException('RFQ storage is unavailable.');
        }
        rewind($handle);
        ftruncate($handle, 0);
        fwrite($handle, json_encode($rfqs, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
        fflush($handle);
        flock($handle, LOCK_UN);
        fclose($handle);
    }
}
