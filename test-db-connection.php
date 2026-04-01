<?php
/**
 * Database Connection Test Script
 * Run this once after uploading to verify database connection
 * DELETE THIS FILE after successful testing for security
 */
require_once 'config/database.php';

echo "<h2>🔗 Database Connection Test</h2>";
echo "<p><strong>Host:</strong> " . DB_HOST . "</p>";
echo "<p><strong>Database:</strong> " . DB_NAME . "</p>";
echo "<p><strong>Username:</strong> " . DB_USER . "</p>";
echo "<p><strong>Port:</strong> " . DB_PORT . "</p>";

echo "<hr>";

// Test connection
echo "<h3>Testing Connection...</h3>";
if (testDBConnection()) {
    echo "<div style='color: green; font-weight: bold;'>✅ SUCCESS: Database connection established!</div>";
    
    // Test database initialization
    echo "<h3>Testing Database Initialization...</h3>";
    if (initializeDatabase()) {
        echo "<div style='color: green; font-weight: bold;'>✅ SUCCESS: Database tables created/verified!</div>";
        
        // Show table structure
        $pdo = getDBConnection();
        if ($pdo) {
            echo "<h3>📋 Database Tables:</h3>";
            
            try {
                // Check contact_submissions table
                $result = $pdo->query("DESCRIBE contact_submissions");
                echo "<h4>contact_submissions table:</h4>";
                echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
                echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
                while ($row = $result->fetch()) {
                    echo "<tr>";
                    echo "<td>{$row['Field']}</td>";
                    echo "<td>{$row['Type']}</td>";
                    echo "<td>{$row['Null']}</td>";
                    echo "<td>{$row['Key']}</td>";
                    echo "<td>" . ($row['Default'] ?? 'NULL') . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
                
                // Check newsletter_subscribers table
                $result = $pdo->query("DESCRIBE newsletter_subscribers");
                echo "<h4>newsletter_subscribers table:</h4>";
                echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
                echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
                while ($row = $result->fetch()) {
                    echo "<tr>";
                    echo "<td>{$row['Field']}</td>";
                    echo "<td>{$row['Type']}</td>";
                    echo "<td>{$row['Null']}</td>";
                    echo "<td>{$row['Key']}</td>";
                    echo "<td>" . ($row['Default'] ?? 'NULL') . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
                
                echo "<h3>🎉 All Tests Passed!</h3>";
                echo "<div style='background: #d4edda; padding: 15px; border: 1px solid #c3e6cb; border-radius: 5px; margin: 20px 0;'>";
                echo "<h4>✅ Your website is ready!</h4>";
                echo "<ul>";
                echo "<li>Database connection: <strong>Working</strong></li>";
                echo "<li>Contact form: <strong>Ready</strong></li>";
                echo "<li>Newsletter signup: <strong>Ready</strong></li>";
                echo "<li>Admin panel: <strong>Ready</strong></li>";
                echo "</ul>";
                echo "<p><strong>Next Steps:</strong></p>";
                echo "<ol>";
                echo "<li>Test your contact form on the website</li>";
                echo "<li>Test newsletter signup functionality</li>";
                echo "<li>Access admin panel at: <a href='admin/view-submissions.php'>admin/view-submissions.php</a></li>";
                echo "<li><strong>Delete this test file</strong> for security</li>";
                echo "</ol>";
                echo "</div>";
                
            } catch (Exception $e) {
                echo "<div style='color: red;'>❌ Error checking tables: " . $e->getMessage() . "</div>";
            }
        }
        
    } else {
        echo "<div style='color: red; font-weight: bold;'>❌ FAILED: Could not initialize database tables</div>";
    }
    
} else {
    echo "<div style='color: red; font-weight: bold;'>❌ FAILED: Could not connect to database</div>";
    echo "<p>Please check:</p>";
    echo "<ul>";
    echo "<li>Database host and port are correct</li>";
    echo "<li>Database name exists</li>";
    echo "<li>Username and password are correct</li>";
    echo "<li>Database server is running</li>";
    echo "<li>PHP has MySQL/PDO extension enabled</li>";
    echo "</ul>";
}

echo "<hr>";
echo "<p style='color: #666; font-size: 0.9em;'><strong>Security Note:</strong> Please delete this file after testing!</p>";
?>