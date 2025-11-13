<?php

// Set content type to JSON
header('Content-Type: application/json');

// Handle errors properly
function returnJsonError($message) {
    echo json_encode(['status' => 'error', 'message' => $message]);
    exit;
}

// Process request
if (!isset($_POST['scaffolding_state'])) {
    returnJsonError('No scaffolding_state provided');
}

$scaffolding_state = $_POST['scaffolding_state'];

// Handle different actions
if ($_POST['action'] == 'update' && isset($_POST['draw_json'])) {
    $draw_json = $_POST['draw_json'];
    $field = isset($_POST['field']) ? $_POST['field'] : 'draw_json';
    $scaffolding = new scaffolding($scaffolding_state);
    $result = $scaffolding->update($draw_json, $field);
    
    if ($result == 1) {
        echo json_encode(['status' => 'success', 'message' => 'Data saved successfully']);
    } else {
        returnJsonError('Update failed');
    }
} elseif ($_POST['action'] == 'get_json') {
    $field = isset($_POST['field']) ? $_POST['field'] : 'draw_json';
    $scaffolding = new scaffolding($scaffolding_state);
    echo $scaffolding->get_json_auto();
} else {
    returnJsonError('Invalid action or missing parameters');
}

class scaffolding
{
    private $scaffolding_state;
    private $pdo;

    public function __construct($scaffolding_state)
    {
        if ($this->connect() == 0) {
            returnJsonError('Database connection failed');
        }
        
        try {
            $sql = "SELECT 1 FROM scf.scaffolding_state WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $scaffolding_state]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$result) {
                returnJsonError('Scaffolding state not found: ' . $scaffolding_state);
            } else {
                $this->scaffolding_state = $scaffolding_state;
            }
        } catch (PDOException $e) {
            returnJsonError('Database error: ' . $e->getMessage());
        }
    }

    private function connect()
    {
        try {
            // Include il file db.php per ottenere la connessione PDO
            include_once dirname(__FILE__) . '/../db.php';
            
            // Utilizza la connessione $pdo già creata in db.php
            if (!isset($pdo) || !($pdo instanceof PDO)) {
                return 0;
            }
            
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo = $pdo;
            return 1;
        } catch (PDOException $e) {
            return 0;
        }
    }

    // Nel metodo update()
public function update($draw_json, $field = 'draw_json')
{
    try {
        $this->pdo->beginTransaction();
        
        $sql = "UPDATE scf.scaffolding_state SET {$field} = :draw_json WHERE id = :scaffolding_state";
        $stmt = $this->pdo->prepare($sql);
        $result = $stmt->execute([
            ':draw_json' => $draw_json,
            ':scaffolding_state' => $this->scaffolding_state
        ]);
        
        if (!$result) {
            $this->pdo->rollBack();
            return 0;
        }
        
        $this->pdo->commit();
        return 1;
    } catch (PDOException $e) {
        $this->pdo->rollBack();
        error_log("Update exception: " . $e->getMessage());
        return 0;
    }
}

// Nel metodo get_json()
public function get_json_auto()
{
    try {
        // Prova prima con il nuovo formato 3D
        $sql = "SELECT draw_json FROM scf.scaffolding_state WHERE id = :scaffolding_state";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':scaffolding_state' => $this->scaffolding_state]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        $jsonData = null;
        
        if ($result && isset($result['draw_json']) && $result['draw_json'] !== null && $result['draw_json'] !== '') {
            $jsonData = json_decode($result['draw_json'], true);
        }
        
        if ($jsonData) {
            return json_encode([
                'status' => 'success', 
                'id' => $this->scaffolding_state,
                'data' => $jsonData
            ]);
        } else {
            return json_encode(['status' => 'error', 'id' => $this->scaffolding_state, 'message' => 'No data found']);
        }
    } catch (Exception $e) {
        return json_encode(['status' => 'error', 'message' => 'Error fetching data: ' . $e->getMessage()]);
    }
}
}
