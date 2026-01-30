<?php
/**
 * app/oop/Repositories/SettingRepository.php
 * ---------------------------------------------------------
 * Repository untuk mengambil setting dari tabel settings.
 * Support:
 * - Global setting (company_id NULL)
 * - Company-specific setting (company_id tertentu)
 * ---------------------------------------------------------
 */

class SettingRepository
{
    /**
     * @var Database
     */
    private $db;

    /**
     * @param Database $db
     */
    public function __construct($db)
    {
        $this->db = $db;
    }

    /**
     * Ambil nilai setting.
     * Prioritas:
     * 1) setting per company (company_id = ?)
     * 2) setting global (company_id IS NULL)
     *
     * @param string $key
     * @param int|null $companyId
     * @return string|null
     */
    public function get($key, $companyId = null)
    {
        if ($companyId !== null) {
            $sql = "SELECT `value`
                    FROM settings
                    WHERE company_id = ?
                      AND `key` = ?
                    LIMIT 1";

            $row = $this->db->fetchOne($sql, 'is', [$companyId, $key]);

            if ($row && isset($row['value'])) {
                return $row['value'];
            }
        }

        // fallback global
        $sql = "SELECT `value`
                FROM settings
                WHERE company_id IS NULL
                  AND `key` = ?
                LIMIT 1";

        $row = $this->db->fetchOne($sql, 's', [$key]);

        return ($row && isset($row['value'])) ? $row['value'] : null;
    }
}
