<?php
declare(strict_types=1);

final class Day6ScriptedPdo extends PDO
{
    private $resolver;
    private bool $transaction = false;
    public array $executed = [];

    public function __construct(callable $resolver)
    {
        $this->resolver = $resolver;
    }

    public function prepare(string $query, array $options = []): PDOStatement|false
    {
        return new Day6ScriptedStatement($this, $query);
    }

    public function resolve(string $sql, array $params): array
    {
        $this->executed[] = ['sql' => $sql, 'params' => $params];
        return ($this->resolver)($sql, $params);
    }

    public function inTransaction(): bool
    {
        return $this->transaction;
    }

    public function beginTransaction(): bool
    {
        $this->transaction = true;
        return true;
    }

    public function commit(): bool
    {
        $this->transaction = false;
        return true;
    }

    public function rollBack(): bool
    {
        $this->transaction = false;
        return true;
    }
}

final class Day6ScriptedStatement extends PDOStatement
{
    private array $rows = [];
    private int $position = 0;

    public function __construct(private Day6ScriptedPdo $pdo, private string $sql)
    {
    }

    public function execute(?array $params = null): bool
    {
        $this->rows = $this->pdo->resolve($this->sql, $params ?? []);
        $this->position = 0;
        return true;
    }

    public function fetchAll(int $mode = PDO::FETCH_DEFAULT, mixed ...$args): array
    {
        return $this->rows;
    }

    public function fetch(int $mode = PDO::FETCH_DEFAULT, int $cursorOrientation = PDO::FETCH_ORI_NEXT, int $cursorOffset = 0): mixed
    {
        return $this->rows[$this->position++] ?? false;
    }
}
