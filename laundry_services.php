<?php
header('Content-Type: application/json');
require_once '../config.php';

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            if (isset($_GET['id'])) {
                $stmt = $pdo->prepare("SELECT * FROM laundry_services WHERE id = ?");
                $stmt->execute([$_GET['id']]);
                $service = $stmt->fetch();
                echo json_encode(['success' => true, 'data' => $service]);
            } else {
                $stmt = $pdo->query("SELECT * FROM laundry_services ORDER BY id DESC");
                $services = $stmt->fetchAll();
                echo json_encode(['success' => true, 'data' => $services]);
            }
            break;
            
        case 'POST':
            $data = $_POST;
            
            if (empty($data['service_name']) || empty($data['price_per_kg'])) {
                echo json_encode(['success' => false, 'message' => 'Service name and price are required']);
                exit;
            }
            
            $stmt = $pdo->prepare("INSERT INTO laundry_services (service_name, description, price_per_kg, is_active) VALUES (?, ?, ?, 1)");
            $stmt->execute([$data['service_name'], $data['description'] ?? '', $data['price_per_kg']]);
            
            echo json_encode(['success' => true, 'message' => 'Service added successfully']);
            break;
            
        case 'PUT':
            parse_str(file_get_contents("php://input"), $data);
            
            if (empty($data['id'])) {
                echo json_encode(['success' => false, 'message' => 'Service ID is required']);
                exit;
            }
            
            $stmt = $pdo->prepare("UPDATE laundry_services SET service_name = ?, description = ?, price_per_kg = ?, is_active = ? WHERE id = ?");
            $stmt->execute([$data['service_name'], $data['description'] ?? '', $data['price_per_kg'], $data['is_active'] ?? 1, $data['id']]);
            
            echo json_encode(['success' => true, 'message' => 'Service updated successfully']);
            break;
            
        case 'DELETE':
            $id = $_GET['id'] ?? null;
            
            if (!$id) {
                echo json_encode(['success' => false, 'message' => 'Service ID is required']);
                exit;
            }
            
            $stmt = $pdo->prepare("DELETE FROM laundry_services WHERE id = ?");
            $stmt->execute([$id]);
            
            echo json_encode(['success' => true, 'message' => 'Service deleted successfully']);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>