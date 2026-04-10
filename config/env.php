<?php
/**
 * Environment Configuration Loader
 * Reads .env file and makes credentials available via env() helper.
 * Include this file once at the top of any script that needs credentials.
 */

// Define the project root
define('BASE_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR);

// Parse .env file
$envFile = BASE_PATH . '.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        // Skip comments
        if (strpos(trim($line), '#') === 0) continue;
        
        // Parse KEY=VALUE
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            
            // Only set if not already defined by server environment
            if (!getenv($key)) {
                putenv("$key=$value");
                $_ENV[$key] = $value;
            }
        }
    }
} else {
    error_log("WARNING: .env file not found at $envFile");
}

/**
 * Get an environment variable with optional default.
 */
function env(string $key, $default = null) {
    $value = getenv($key);
    if ($value === false) {
        return $default;
    }
    return $value;
}
