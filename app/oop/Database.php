<?php
/**
 * app/oop/Database.php
 * ---------------------------------------------------------
 * Wrapper OOP untuk koneksi mysqli yang sudah ada ($conn).
 * Tujuan:
 * - Kode baru bisa lebih rapi (OOP)
 * - Tidak mengganggu kode procedural yang sudah berjalan
 * ---------------------------------------------------------
 */

class Database
{
    /**
     * @var mysqli
     */
    private $conn;

    /**
     * @param mysqli $conn
     */
    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    /**
     * Ambil koneksi asli (kalau masih butuh procedural)
     *
     * @return mysqli
     */
    public function conn()
    {
        return $this->conn;
    }

    /**
     * Ambil 1 baris data (assoc) memakai prepared statement.
     *
     * @param string $sql
     * @param string $types contoh: 'si' (string, int)
     * @param array $params
     * @return array|null
     */
    public function fetchOne($sql, $types, $params)
    {
        $stmt = mysqli_prepare($this->conn, $sql);
        if (!$stmt) {
            return null;
        }

        // Bind param dinamis (harus by reference)
        $bind = [];
        $bind[] = $stmt;
        $bind[] = $types;

        for ($i = 0; $i < count($params); $i++) {
            $bind[] = &$params[$i];
        }

        call_user_func_array('mysqli_stmt_bind_param', $bind);

        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (!$result) {
            mysqli_stmt_close($stmt);
            return null;
        }

        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        return $row ? $row : null;
    }

    /**
     * Ambil banyak baris (list assoc) memakai prepared statement.
     *
     * @param string $sql
     * @param string $types
     * @param array $params
     * @return array
     */
    public function fetchAll($sql, $types, $params)
    {
        $stmt = mysqli_prepare($this->conn, $sql);
        if (!$stmt) {
            return [];
        }

        $bind = [];
        $bind[] = $stmt;
        $bind[] = $types;

        for ($i = 0; $i < count($params); $i++) {
            $bind[] = &$params[$i];
        }

        call_user_func_array('mysqli_stmt_bind_param', $bind);

        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (!$result) {
            mysqli_stmt_close($stmt);
            return [];
        }

        $rows = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }

        mysqli_stmt_close($stmt);

        return $rows;
    }
}
