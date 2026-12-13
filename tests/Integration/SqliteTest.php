<?php

declare(strict_types=1);

namespace vdebes\phpboilerplate\Tests\Integration;

use PDO;
use PDOStatement;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\TestCase;

#[CoversNothing]
final class SqliteTest extends TestCase
{
    private PDO $pdo;

    protected function setUp(): void
    {
        $dsn = getenv('DATABASE_DSN');
        $this->pdo = new PDO(is_string($dsn) ? $dsn : 'sqlite::memory:', options: [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
    }

    public function testWritesAndReadsARow(): void
    {
        $this->pdo->exec('CREATE TABLE kata (id INTEGER PRIMARY KEY, name TEXT NOT NULL)');
        $this->pdo->exec("INSERT INTO kata (name) VALUES ('Roman Numerals')");

        $statement = $this->pdo->query('SELECT name FROM kata WHERE id = 1');

        self::assertInstanceOf(PDOStatement::class, $statement);
        self::assertSame('Roman Numerals', $statement->fetchColumn());
    }
}
