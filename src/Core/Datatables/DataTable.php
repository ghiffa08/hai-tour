<?php

namespace App\Core\Datatables;

use App\Core\Model;
use PDO;

class DataTable {
    protected $db;
    protected $table;
    protected $columns;
    protected $request;

    public function __construct($table, $columns) {
        $this->db = (new Model())->getDb();
        $this->table = $table;
        $this->columns = $columns;
        $this->request = $_GET;
    }

    public function getResponse() {
        $start = $this->request['start'] ?? 0;
        $length = $this->request['length'] ?? 10;
        $draw = $this->request['draw'] ?? 1;
        $search = $this->request['search']['value'] ?? '';
        $order = $this->request['order'][0] ?? [];

        // Base Query
        $sql = "SELECT " . implode(', ', $this->columns) . " FROM {$this->table}";
        
        // Searching
        $where = "";
        if (!empty($search)) {
            $whereParts = [];
            foreach ($this->columns as $col) {
                // Avoid searching alias columns or complex ones if simpler
                // For now simple search
                $whereParts[] = "$col LIKE :search";
            }
            $where = " WHERE " . implode(' OR ', $whereParts);
        }

        // Total Records
        $stmtTotal = $this->db->query("SELECT count(*) FROM {$this->table}");
        $recordsTotal = $stmtTotal->fetchColumn();

        // Total Filtered
        $sqlFiltered = "SELECT count(*) FROM {$this->table}" . $where;
        $stmtFiltered = $this->db->prepare($sqlFiltered);
        if (!empty($search)) {
            $stmtFiltered->bindValue(':search', "%$search%");
        }
        $stmtFiltered->execute();
        $recordsFiltered = $stmtFiltered->fetchColumn();

        // Ordering
        $orderBy = "";
        if (!empty($order)) {
            $colIdx = $order['column'];
            $dir = $order['dir'] === 'desc' ? 'DESC' : 'ASC';
            $colName = $this->columns[$colIdx] ?? $this->columns[0];
            $orderBy = " ORDER BY $colName $dir";
        }

        // Final Query
        $sqlFinal = "SELECT " . implode(', ', $this->columns) . " FROM {$this->table} $where $orderBy LIMIT $start, $length";
        $stmt = $this->db->prepare($sqlFinal);
        if (!empty($search)) {
            $stmt->bindValue(':search', "%$search%");
        }
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'draw' => (int) $draw,
            'recordsTotal' => (int) $recordsTotal,
            'recordsFiltered' => (int) $recordsFiltered,
            'data' => $data
        ];
    }
}
