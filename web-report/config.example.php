<?php
/**
 * K4-Zenith Year-End Report - Database Configuration
 * 
 * Copy this file to config.php and fill in your database credentials
 */

return [
    'database' => [
        'host' => 'localhost',
        'port' => 3306,
        'database' => 'your_database_name',
        'username' => 'your_username',
        'password' => 'your_password',
        'charset' => 'utf8mb4'
    ],
    
    // Year for the report (set to current year by default)
    'report_year' => date('Y'),
    
    // Enable/disable debug mode
    'debug' => false,
    
    // CORS settings (if you need to access from different domain)
    'cors_enabled' => false,
    'cors_origin' => '*'
];
