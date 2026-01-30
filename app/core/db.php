<?php
/**
 * app/core/db.php
 * ---------------------------------------------------------
 * Helper fungsi database (mysqli prosedural).
 * Tujuan:
 * - Biar query lebih rapi
 * - Mengurangi duplikasi kode
 * ---------------------------------------------------------
 */

/**
 * Ambil 1 baris data (assoc) dengan prepared statement.
 * Aman dari SQL Injection.
 *
 * @param mysqli $conn
 * @param string $sql    Query dengan placeholder (?) mis: WHERE email = ?
 * @param array  $types  Tipe binding, contoh: ['s'] untuk string, ['i'] untuk int
 * @param array  $params Nilai parameter
 * @return array|null
 */
function db_fetch_one($conn, $sql, $types, $params)
{
    // Siapkan statement
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return null;
    }

    /**
     * mysqli_stmt_bind_param butuh argumen by reference,
     * jadi kita susun agar kompatibel untuk jumlah parameter dinamis.
     */
    $type_string = implode('', $types);

    // Buat array referensi untuk bind_param
    $bind_params = [];
    $bind_params[] = $stmt;
    $bind_params[] = $type_string;

    for ($i = 0; $i < count($params); $i++) {
        $bind_params[] = &$params[$i];
    }

    // Bind parameter
    call_user_func_array('mysqli_stmt_bind_param', $bind_params);

    // Eksekusi query
    mysqli_stmt_execute($stmt);

    // Ambil hasil
    $result = mysqli_stmt_get_result($stmt);
    if (!$result) {
        mysqli_stmt_close($stmt);
        return null;
    }

    $row = mysqli_fetch_assoc($result);

    // Tutup statement
    mysqli_stmt_close($stmt);

    return $row ? $row : null;
}
