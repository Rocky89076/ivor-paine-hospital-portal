<?php
// Database.php — OOP wrapper for SQL Server (sqlsrv) connections.

class Database
{
    private $conn;

    /**
     * Establish a connection to the SQL Server instance.
     */
    public function __construct()
    {
        $serverName = "localhost\\SQLEXPRESS";
        $connectionOptions = array(
            "Database"              => "IvorPaineDB",
            "Uid"                   => "",      // Windows Authentication
            "PWD"                   => "",
            "CharacterSet"          => "UTF-8",
            "ReturnDatesAsStrings"  => true
        );

        $this->conn = sqlsrv_connect($serverName, $connectionOptions);

        if ($this->conn === false) {
            $this->logErrors();
        }
    }

    /**
     * Log errors to be retrieved later.
     */
    private function logErrors()
    {
        // For now, we just rely on sqlsrv_errors() being available.
    }

    /**
     * Get the last errors from the SQL Server driver.
     */
    public function getErrors()
    {
        return sqlsrv_errors();
    }

    /**
     * Execute a query and return the statement resource.
     *
     * @param  string $sql    The SQL query string.
     * @param  array  $params Optional array of parameters for parameterised queries.
     * @return resource|false  The statement resource on success, false on failure.
     */
    public function executeQuery(string $sql, array $params = [])
    {
        $stmt = sqlsrv_query($this->conn, $sql, $params);

        if ($stmt === false) {
            return false;
        }

        return $stmt;
    }

    /**
     * Fetch all rows from a statement as an associative array.
     *
     * @param  resource $stmt The statement resource returned by executeQuery().
     * @return array          An array of associative-array rows.
     */
    public function fetchAll($stmt): array
    {
        $results = [];
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $results[] = $row;
        }
        return $results;
    }

    /**
     * Close the database connection.
     */
    public function close(): void
    {
        if ($this->conn) {
            sqlsrv_close($this->conn);
        }
    }

    public function __destruct()
    {
        $this->close();
    }
}
