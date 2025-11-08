
<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../security.php';

header('Content-Type: application/json');

try {
    // Validate CSRF token from headers
    if (!isset($_SERVER['HTTP_X_CSRF_TOKEN']) || !Security::validateCSRFToken($_SERVER['HTTP_X_CSRF_TOKEN'])) {
        throw new Exception('Invalid CSRF token', 403);
    }

    // Get optional pagination parameters
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $perPage = isset($_GET['per_page']) ? (int)$_GET['per_page'] : 10;
    $offset = ($page - 1) * $perPage;

    // Prepare and execute query with pagination
    $stmt = $conn->prepare("SELECT SQL_CALC_FOUND_ROWS * FROM t_member ORDER BY account_id DESC LIMIT ? OFFSET ?");
    $stmt->bind_param("ii", $perPage, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Get total count
    $totalResult = $conn->query("SELECT FOUND_ROWS()");
    $total = $totalResult->fetch_row()[0];

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = [
            'id' => $row['account_id'],
            'nis' => htmlspecialchars($row['nis']),
            'name' => htmlspecialchars($row['name']),
            'kelas' => htmlspecialchars($row['kelas']),
            'kelamin' => htmlspecialchars($row['kelamin']),
            'tgl_lahir' => $row['tgl_lahir'],
            'address' => htmlspecialchars($row['address']),
            'phone' => htmlspecialchars($row['phone']),
            'status' => $row['status'],
            'actions' => [
                'edit' => "?edit={$row['account_id']}",
                'delete' => "?hapus={$row['account_id']}",
                'confirm' => ($row['status'] == 'non aktif') ? "?konfirmasi={$row['account_id']}" : null
            ]
        ];
    }

    echo json_encode([
        'success' => true,
        'data' => $data,
        'pagination' => [
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => ceil($total / $perPage)
        ],
        'csrf_token' => Security::generateCSRFToken()
    ]);
    
} catch (Exception $e) {
    http_response_code($e->getCode() ?: 500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'csrf_token' => Security::generateCSRFToken()
    ]);
}
?>
