<?php
declare(strict_types=1);

namespace Modular\Helpers;

/**
 * Class QueryBuilder
 *
 * A helper class for building SQL queries programmatically, including SELECT, JOIN, WHERE,
 * and pagination functionality.
 */
class QueryBuilder
{
    protected string $table;
    protected array $select = [];
    protected array $where = [];
    protected array $joins = [];
    protected int $limit = 0;
    protected int $offset = 0;
    protected array $params = [];

    /**
     * QueryBuilder constructor.
     *
     * Initializes the QueryBuilder with the target table name.
     *
     * @param string $table The name of the table for the query.
     */
    public function __construct(string $table)
    {
        $this->table = $table;
    }

    /**
     * Select specific columns for the query.
     *
     * @param array $columns The columns to select (e.g., ['id', 'name']).
     * @return self
     */
    public function select(array $columns): self
    {
        $this->select = $columns;
        return $this;
    }

    /**
     * Add a WHERE condition to the query.
     *
     * @param string $condition The WHERE condition (e.g., "id = ?").
     * @param array $params The parameters for the condition (e.g., [1]).
     * @return self
     */
    public function where(string $condition, array $params): self
    {
        $this->where[] = $condition;
        $this->params = array_merge($this->params, $params);
        return $this;
    }

    /**
     * Add a JOIN to the query.
     *
     * @param string $table The table to join.
     * @param string $on The condition for the join (e.g., "table1.id = table2.id").
     * @param string $type The type of join (INNER, LEFT, RIGHT).
     * @return self
     */
    public function join(string $table, string $on, string $type = 'INNER'): self
    {
        $this->joins[] = strtoupper($type) . " JOIN " . $table . " ON " . $on;
        return $this;
    }

    /**
     * Set pagination for the query (LIMIT and OFFSET).
     *
     * @param int $limit The number of records to fetch.
     * @param int $offset The offset for pagination.
     * @return self
     */
    public function paginate(int $limit, int $offset = 0): self
    {
        $this->limit = $limit;
        $this->offset = $offset;
        return $this;
    }

    /**
     * Build and return the final SQL query string.
     *
     * @return string The SQL query string.
     */
    public function getQuery(): string
    {
        $query = "SELECT " . (empty($this->select) ? '*' : implode(', ', $this->select))
            . " FROM " . $this->table;

        if ($this->joins) {
            $query .= " " . implode(' ', $this->joins);
        }

        if ($this->where) {
            $query .= " WHERE " . implode(' AND ', $this->where);
        }

        if ($this->limit > 0) {
            $query .= " LIMIT " . $this->limit . " OFFSET " . $this->offset;
        }

        return $query;
    }

    /**
     * Get the query parameters for prepared statements.
     *
     * @return array The parameters for the query.
     */
    public function getParams(): array
    {
        return $this->params;
    }
}