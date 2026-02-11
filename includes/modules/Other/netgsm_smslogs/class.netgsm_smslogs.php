<?php

/**
 * NetGSM SMS Logs Plugin for HostBill
 * 
 * Bu plugin, NetGSM SMS modülü tarafından gönderilen SMS'lerin
 * loglarını admin panelinde görüntülemeyi sağlar.
 *
 * @package HostBill
 * @subpackage Other
 * @version 1.0.0
 * @author Özkan Kutuk <ozkan@edsoft.net>
 * @copyright 2026 Özkan Kutuk
 * @license MIT
 */

class Netgsm_Smslogs extends OtherModule
{
    /**
     * Module version
     * @var string
     */
    protected $version = '1.0.0';

    /**
     * Module name, visible in admin portal
     * @var string
     */
    protected $modname = 'Gönderilen SMS\'ler';

    /**
     * Module description
     * @var string
     */
    protected $description = 'NetGSM SMS modülü ile gönderilen SMS\'lerin loglarını görüntüler.';

    /**
     * Module info array
     * @var array
     */
    protected $info = [
        'haveadmin' => true,
        'haveuser' => false,
        'havetpl' => true,
        'haveapi' => false,
        'havecron' => false,
        'isobserver' => false,
        'extras_menu' => true
    ];

    /**
     * Database connection
     * @var PDO
     */
    protected $db;

    /**
     * Log table name
     * @var string
     */
    private $logTable = 'hb_netgsm_sms_logs';

    /**
     * Install module
     */
    public function install()
    {
        // Log tablosu NetGSM notification modülü tarafından oluşturuluyor
    }

    /**
     * Uninstall module
     */
    public function uninstall()
    {
        // Log tablosunu silme, notification modülü tarafından yönetiliyor
    }

    /**
     * Get SMS logs with pagination
     * 
     * @param int $limit
     * @param int $offset
     * @param array $filters
     * @return array
     */
    public function getSmsLogs($limit = 50, $offset = 0, $filters = [])
    {
        $tableName = $this->logTable;
        
        $where = [];
        $params = [];
        
        if (!empty($filters['type'])) {
            $where[] = '`type` = :type';
            $params[':type'] = $filters['type'];
        }
        
        if (!empty($filters['status'])) {
            $where[] = '`status` = :status';
            $params[':status'] = $filters['status'];
        }
        
        if (!empty($filters['date_from'])) {
            $where[] = '`date` >= :date_from';
            $params[':date_from'] = $filters['date_from'] . ' 00:00:00';
        }
        
        if (!empty($filters['date_to'])) {
            $where[] = '`date` <= :date_to';
            $params[':date_to'] = $filters['date_to'] . ' 23:59:59';
        }
        
        if (!empty($filters['phone'])) {
            $where[] = '`phone` LIKE :phone';
            $params[':phone'] = '%' . $filters['phone'] . '%';
        }
        
        $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
        
        $sql = "SELECT * FROM `{$tableName}` {$whereClause} ORDER BY `date` DESC LIMIT :limit OFFSET :offset";
        
        try {
            $stmt = $this->db->prepare($sql);
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Get total count of SMS logs
     * 
     * @param array $filters
     * @return int
     */
    public function getSmsLogsCount($filters = [])
    {
        $tableName = $this->logTable;
        
        $where = [];
        $params = [];
        
        if (!empty($filters['type'])) {
            $where[] = '`type` = :type';
            $params[':type'] = $filters['type'];
        }
        
        if (!empty($filters['status'])) {
            $where[] = '`status` = :status';
            $params[':status'] = $filters['status'];
        }
        
        if (!empty($filters['date_from'])) {
            $where[] = '`date` >= :date_from';
            $params[':date_from'] = $filters['date_from'] . ' 00:00:00';
        }
        
        if (!empty($filters['date_to'])) {
            $where[] = '`date` <= :date_to';
            $params[':date_to'] = $filters['date_to'] . ' 23:59:59';
        }
        
        if (!empty($filters['phone'])) {
            $where[] = '`phone` LIKE :phone';
            $params[':phone'] = '%' . $filters['phone'] . '%';
        }
        
        $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
        
        $sql = "SELECT COUNT(*) FROM `{$tableName}` {$whereClause}";
        
        try {
            $stmt = $this->db->prepare($sql);
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            $stmt->execute();
            return (int) $stmt->fetchColumn();
        } catch (PDOException $e) {
            return 0;
        }
    }

    /**
     * Get statistics grouped by type
     * 
     * @return array
     */
    public function getStatistics()
    {
        $tableName = $this->logTable;
        $today = date('Y-m-d');
        
        // Tip'e göre gruplanmış istatistikler
        $stats = [
            'admin' => [
                'total' => 0,
                'success' => 0,
                'failed' => 0,
                'today' => 0,
                'today_success' => 0,
                'today_failed' => 0
            ],
            'client' => [
                'total' => 0,
                'success' => 0,
                'failed' => 0,
                'today' => 0,
                'today_success' => 0,
                'today_failed' => 0
            ],
            'overall' => [
                'total' => 0,
                'success' => 0,
                'failed' => 0,
                'today' => 0,
                'today_success' => 0,
                'today_failed' => 0
            ]
        ];
        
        try {
            // Tip'e göre gruplanmış genel istatistikler
            $sql = "SELECT 
                        `type`,
                        COUNT(*) as total,
                        SUM(CASE WHEN `status` = 'success' THEN 1 ELSE 0 END) as success,
                        SUM(CASE WHEN `status` = 'failed' THEN 1 ELSE 0 END) as failed
                    FROM `{$tableName}`
                    GROUP BY `type`";
            $stmt = $this->db->query($sql);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $type = $row['type'] ?? 'other';
                if (isset($stats[$type])) {
                    $stats[$type]['total'] = (int) $row['total'];
                    $stats[$type]['success'] = (int) $row['success'];
                    $stats[$type]['failed'] = (int) $row['failed'];
                }
            }
            
            // Tip'e göre gruplanmış bugünkü istatistikler
            $sql = "SELECT 
                        `type`,
                        COUNT(*) as today,
                        SUM(CASE WHEN `status` = 'success' THEN 1 ELSE 0 END) as today_success,
                        SUM(CASE WHEN `status` = 'failed' THEN 1 ELSE 0 END) as today_failed
                    FROM `{$tableName}`
                    WHERE DATE(`date`) = :today
                    GROUP BY `type`";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':today' => $today]);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $type = $row['type'] ?? 'other';
                if (isset($stats[$type])) {
                    $stats[$type]['today'] = (int) $row['today'];
                    $stats[$type]['today_success'] = (int) $row['today_success'];
                    $stats[$type]['today_failed'] = (int) $row['today_failed'];
                }
            }
            
            // Genel toplamları hesapla
            foreach (['admin', 'client'] as $type) {
                $stats['overall']['total'] += $stats[$type]['total'];
                $stats['overall']['success'] += $stats[$type]['success'];
                $stats['overall']['failed'] += $stats[$type]['failed'];
                $stats['overall']['today'] += $stats[$type]['today'];
                $stats['overall']['today_success'] += $stats[$type]['today_success'];
                $stats['overall']['today_failed'] += $stats[$type]['today_failed'];
            }
            
        } catch (PDOException $e) {
            // Ignore errors
        }
        
        return $stats;
    }

    /**
     * Delete old logs
     * 
     * @param int $days Days to keep
     * @return int Number of deleted rows
     */
    public function deleteOldLogs($days = 90)
    {
        $tableName = $this->logTable;
        $cutoffDate = date('Y-m-d H:i:s', strtotime("-{$days} days"));
        
        try {
            $stmt = $this->db->prepare("DELETE FROM `{$tableName}` WHERE `date` < :cutoff");
            $stmt->execute([':cutoff' => $cutoffDate]);
            return $stmt->rowCount();
        } catch (PDOException $e) {
            return 0;
        }
    }
}
