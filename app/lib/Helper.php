<?php
class Helper {
    public static function redirect($url) {
        header("Location: $url");
        exit;
    }
    
    public static function showError($message, $code = 500) {
        http_response_code($code);
        // Use correct path
        include dirname(__DIR__) . '/views/error.php';
        exit;
    }
    
    public static function generateCSRFToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    public static function validateCSRFToken($token) {
        if (empty($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
            return false;
        }
        return true;
    }
    
    public static function formatCurrency($amount, $currency = 'IDR') {
        $formats = [
            'IDR' => 'Rp %s',
            'USD' => '$%s',
            'EUR' => '€%s'
        ];
        
        $format = $formats[$currency] ?? '%s';
        
        if ($currency === 'IDR') {
            $amount = number_format($amount, 0, ',', '.');
        } else {
            $amount = number_format($amount, 2, '.', ',');
        }
        
        return sprintf($format, $amount);
    }
    
    public static function formatDate($date, $format = 'd M Y') {
        if (empty($date)) return '';
        $timestamp = strtotime($date);
        return date($format, $timestamp);
    }
    
    public static function sanitize($input) {
        if (is_array($input)) {
            foreach ($input as $key => $value) {
                $input[$key] = self::sanitize($value);
            }
            return $input;
        }
        
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
    
    public static function generateProposalNumber() {
        $year = date('Y');
        $month = date('m');
        $prefix = "PROP-$year-$month-";
        
        $db = Database::getInstance();
        $sql = "SELECT COUNT(*) as count FROM proposals WHERE proposal_number LIKE ?";
        $stmt = $db->query($sql, [$prefix . '%']);
        if ($stmt) {
            $result = $stmt->get_result()->fetch_assoc();
            $count = $result['count'] + 1;
            return $prefix . str_pad($count, 3, '0', STR_PAD_LEFT);
        }
        return $prefix . '001';
    }
}
