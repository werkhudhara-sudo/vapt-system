<?php
class ApiController {
    public function submitQuestionnaire() {
        // Set proper headers first
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: POST');
        header('Access-Control-Allow-Headers: Content-Type');
        
        // Handle preflight requests
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit;
        }
        
        // Only accept POST requests
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }
        
        // Get JSON input
        $json = file_get_contents('php://input');
        $input = json_decode($json, true);
        
        // Debug logging
        error_log("API Request received: " . $json);
        
        if (!$input || json_last_error() !== JSON_ERROR_NONE) {
            http_response_code(400);
            echo json_encode([
                'success' => false, 
                'message' => 'Invalid JSON data: ' . json_last_error_msg(),
                'received' => $json
            ]);
            return;
        }
        
        // Basic validation
        $required = ['company_name', 'contact_person', 'email'];
        foreach ($required as $field) {
            if (empty($input[$field])) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => "Missing required field: $field"]);
                return;
            }
        }
        
        try {
            $db = Database::getInstance();
            $conn = $db->getConnection();
            
            // Check if table exists, create if not
            $tableCheck = $conn->query("SHOW TABLES LIKE 'questionnaire_submissions'");
            if ($tableCheck->num_rows === 0) {
                $this->createQuestionnaireTable($conn);
            }
            
            // Prepare submission data
            $submissionData = [
                'company_name' => $this->sanitize($input['company_name']),
                'contact_person' => $this->sanitize($input['contact_person']),
                'email' => $this->sanitize($input['email']),
                'phone' => $this->sanitize($input['phone'] ?? ''),
                'job_title' => $this->sanitize($input['job_title'] ?? ''),
                'address' => $this->sanitize($input['address'] ?? ''),
                'scope' => is_array($input['scope'] ?? []) ? $input['scope'] : [],
                'methodology' => $this->sanitize($input['methodology'] ?? ''),
                'requirements' => $this->sanitize($input['requirements'] ?? ''),
                'timeline' => $this->sanitize($input['timeline'] ?? ''),
                'submitted_at' => date('Y-m-d H:i:s'),
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? ''
            ];
            
            // Insert into database
            $sql = "INSERT INTO questionnaire_submissions (submission_data, source, status) VALUES (?, 'website', 'new')";
            $stmt = $conn->prepare($sql);
            
            if (!$stmt) {
                throw new Exception("Prepare failed: " . $conn->error);
            }
            
            $jsonData = json_encode($submissionData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $stmt->bind_param("s", $jsonData);
            
            if ($stmt->execute()) {
                $id = $conn->insert_id;
                
                // Also create a client record
                $this->createOrUpdateClient($submissionData);
                
                http_response_code(201);
                echo json_encode([
                    'success' => true,
                    'message' => 'Questionnaire submitted successfully',
                    'reference_id' => 'Q-' . str_pad($id, 6, '0', STR_PAD_LEFT),
                    'submission_id' => $id,
                    'data' => $submissionData
                ]);
            } else {
                throw new Exception("Execute failed: " . $stmt->error);
            }
            
            $stmt->close();
            
        } catch (Exception $e) {
            error_log("API Error: " . $e->getMessage());
            http_response_code(500);
            echo json_encode([
                'success' => false, 
                'message' => 'Server error occurred',
                'error' => $e->getMessage()
            ]);
        }
    }
    
    public function getSubmission($id) {
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        
        try {
            $db = Database::getInstance();
            $conn = $db->getConnection();
            
            $sql = "SELECT * FROM questionnaire_submissions WHERE id = ?";
            $stmt = $conn->prepare($sql);
            
            if (!$stmt) {
                throw new Exception("Prepare failed: " . $conn->error);
            }
            
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 1) {
                $submission = $result->fetch_assoc();
                echo json_encode([
                    'success' => true,
                    'data' => $submission
                ]);
            } else {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Submission not found'
                ]);
            }
            
            $stmt->close();
            
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage()
            ]);
        }
    }
    
    private function createQuestionnaireTable($conn) {
        $sql = "CREATE TABLE IF NOT EXISTS questionnaire_submissions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            client_id INT NULL,
            submission_data JSON NOT NULL,
            source ENUM('website', 'google_form', 'printed') NOT NULL DEFAULT 'website',
            status ENUM('new', 'reviewed', 'converted', 'rejected') DEFAULT 'new',
            submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            reviewed_at TIMESTAMP NULL,
            reviewed_by INT NULL,
            INDEX idx_status (status),
            INDEX idx_submitted_at (submitted_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        if (!$conn->query($sql)) {
            throw new Exception("Failed to create table: " . $conn->error);
        }
    }
    
    private function createOrUpdateClient($data) {
        try {
            $db = Database::getInstance();
            $conn = $db->getConnection();
            
            // Check if client exists by email
            $checkSql = "SELECT id FROM clients WHERE email = ?";
            $stmt = $conn->prepare($checkSql);
            $stmt->bind_param("s", $data['email']);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 0) {
                // Create new client
                $insertSql = "INSERT INTO clients (company_name, contact_person, email, phone, address) 
                             VALUES (?, ?, ?, ?, ?)";
                $stmt2 = $conn->prepare($insertSql);
                
                $stmt2->bind_param("sssss", 
                    $data['company_name'],
                    $data['contact_person'],
                    $data['email'],
                    $data['phone'],
                    $data['address']
                );
                
                $stmt2->execute();
                $clientId = $conn->insert_id;
                
                // Update questionnaire submission with client_id
                $updateSql = "UPDATE questionnaire_submissions SET client_id = ? WHERE id = ?";
                $stmt3 = $conn->prepare($updateSql);
                $stmt3->bind_param("ii", $clientId, $this->getLastSubmissionId($conn));
                $stmt3->execute();
                $stmt3->close();
                
                $stmt2->close();
            }
            
            $stmt->close();
            
        } catch (Exception $e) {
            // Silently fail - client creation is optional
            error_log("Client creation error: " . $e->getMessage());
        }
    }
    
    private function getLastSubmissionId($conn) {
        $result = $conn->query("SELECT LAST_INSERT_ID() as id");
        if ($row = $result->fetch_assoc()) {
            return $row['id'];
        }
        return 0;
    }
    
    private function sanitize($input) {
        if (is_array($input)) {
            return array_map([$this, 'sanitize'], $input);
        }
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
    
    // Simple test endpoint
    public function test() {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'message' => 'API is working',
            'timestamp' => date('Y-m-d H:i:s'),
            'method' => $_SERVER['REQUEST_METHOD']
        ]);
    }
}
