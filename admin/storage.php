<?php
// ===================================
// STORAGE ABSTRACTION LAYER
// ===================================
// Handles both Vercel KV (Redis) and local JSON file storage
// Automatically detects which storage backend to use based on environment

class StorageManager {
    private static $useKV = null;
    private static $kvUrl = null;
    private static $kvToken = null;
    
    /**
     * Initialize and detect storage backend
     */
    private static function init() {
        if (self::$useKV !== null) {
            return; // Already initialized
        }
        
        // Check if Vercel KV environment variables are set
        self::$kvUrl = getenv('KV_REST_API_URL') ?: null;
        self::$kvToken = getenv('KV_REST_API_TOKEN') ?: null;
        
        // Use KV if both URL and token are available
        self::$useKV = !empty(self::$kvUrl) && !empty(self::$kvToken);
        
        // Log which storage backend is being used
        error_log('[StorageManager] Using ' . (self::$useKV ? 'Vercel KV' : 'JSON files') . ' for storage');
    }
    
    /**
     * Get data from storage
     * @param string $key The storage key ('admin_config' or 'content_config')
     * @return array|null The data or null if not found
     */
    public static function get($key) {
        self::init();
        
        if (self::$useKV) {
            return self::getFromKV($key);
        } else {
            return self::getFromFile($key);
        }
    }
    
    /**
     * Set data in storage
     * @param string $key The storage key ('admin_config' or 'content_config')
     * @param array $data The data to store
     * @return bool Success status
     */
    public static function set($key, $data) {
        self::init();
        
        if (self::$useKV) {
            return self::setInKV($key, $data);
        } else {
            return self::setInFile($key, $data);
        }
    }
    
    /**
     * Check if using Vercel KV
     * @return bool
     */
    public static function isUsingKV() {
        self::init();
        return self::$useKV;
    }
    
    /**
     * Get data from Vercel KV
     */
    private static function getFromKV($key) {
        try {
            $url = self::$kvUrl . '/get/' . urlencode($key);
            
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . self::$kvToken
            ]);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($httpCode === 200) {
                $result = json_decode($response, true);
                if (isset($result['result'])) {
                    // KV returns the value in 'result' field
                    // The value is already a JSON string, so decode it
                    if (is_string($result['result'])) {
                        return json_decode($result['result'], true);
                    }
                    return $result['result'];
                }
            } elseif ($httpCode === 404) {
                // Key not found
                return null;
            }
            
            error_log('[StorageManager] KV GET failed: HTTP ' . $httpCode . ' - ' . $response);
            return null;
        } catch (Exception $e) {
            error_log('[StorageManager] KV GET error: ' . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Set data in Vercel KV
     */
    private static function setInKV($key, $data) {
        try {
            $url = self::$kvUrl . '/set/' . urlencode($key);
            
            // Encode data as JSON string
            $jsonData = json_encode($data, JSON_UNESCAPED_UNICODE);
            
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . self::$kvToken,
                'Content-Type: text/plain'
            ]);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($httpCode === 200) {
                return true;
            }
            
            error_log('[StorageManager] KV SET failed: HTTP ' . $httpCode . ' - ' . $response);
            return false;
        } catch (Exception $e) {
            error_log('[StorageManager] KV SET error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get data from JSON file
     */
    private static function getFromFile($key) {
        $filepath = self::keyToFilePath($key);
        
        if (!file_exists($filepath)) {
            return null;
        }
        
        $content = file_get_contents($filepath);
        return json_decode($content, true);
    }
    
    /**
     * Set data in JSON file
     */
    private static function setInFile($key, $data) {
        $filepath = self::keyToFilePath($key);
        
        // Ensure directory exists
        $dir = dirname($filepath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        return file_put_contents($filepath, $json) !== false;
    }
    
    /**
     * Convert storage key to file path
     */
    private static function keyToFilePath($key) {
        $dataDir = __DIR__ . '/data/';
        
        switch ($key) {
            case 'admin_config':
                return $dataDir . 'admin.json';
            case 'content_config':
                return $dataDir . 'content.json';
            default:
                throw new Exception('Invalid storage key: ' . $key);
        }
    }
    
    /**
     * Convert file path to storage key
     */
    public static function filePathToKey($filepath) {
        // Normalize path separators
        $filepath = str_replace('\\', '/', $filepath);
        
        if (strpos($filepath, 'admin.json') !== false) {
            return 'admin_config';
        } elseif (strpos($filepath, 'content.json') !== false) {
            return 'content_config';
        }
        
        return null;
    }
}
?>
