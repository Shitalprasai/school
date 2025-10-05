<?php
/**
 * Setup Script for Enhanced Admin Features
 *
 * This script creates the necessary database tables and sample data
 * for the enhanced admin panel features.
 */

require_once 'config/database.php';

echo "<h2>Enhanced Admin Panel Setup</h2>";
echo "<p>Setting up the enhanced database schema and sample data...</p>";

try {
    $conn = getDBConnection();

    // Read and execute the enhanced schema
    $schema_file = 'config/enhanced-schema.sql';
    if (file_exists($schema_file)) {
        $sql = file_get_contents($schema_file);

        // Split the SQL into individual queries
        $queries = explode(';', $sql);

        foreach ($queries as $query) {
            $query = trim($query);
            if (!empty($query)) {
                try {
                    $conn->exec($query);
                    echo "<p style='color: green;'>✓ Executed: " . substr($query, 0, 50) . "...</p>";
                } catch (Exception $e) {
                    echo "<p style='color: orange;'>⚠ Warning: " . substr($query, 0, 50) . "... - " . $e->getMessage() . "</p>";
                }
            }
        }

        echo "<h3 style='color: green;'>✅ Setup Complete!</h3>";
        echo "<p>The enhanced admin features are now ready to use:</p>";
        echo "<ul>";
        echo "<li><strong>Site Settings:</strong> <a href='site-settings.php'>site-settings.php</a></li>";
        echo "<li><strong>Fees Management:</strong> <a href='fees-management.php'>fees-management.php</a></li>";
        echo "<li><strong>Enhanced Results:</strong> <a href='enhanced-results.php'>enhanced-results.php</a></li>";
        echo "</ul>";

        echo "<h3>Features Included:</h3>";
        echo "<ul>";
        echo "<li>✅ Site Settings Management with CRUD operations</li>";
        echo "<li>✅ Fees Management with advanced filtering and bulk operations</li>";
        echo "<li>✅ Enhanced Results Management with performance analytics</li>";
        echo "<li>✅ Student management and tracking</li>";
        echo "<li>✅ Exam scheduling and management</li>";
        echo "<li>✅ Top performers tracking</li>";
        echo "<li>✅ Historical performance analysis</li>";
        echo "<li>✅ Interactive charts and visualizations</li>";
        echo "<li>✅ Modern responsive UI</li>";
        echo "</ul>";

    } else {
        echo "<p style='color: red;'>❌ Error: Schema file not found!</p>";
    }

} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Database Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='dashboard.php'>← Back to Dashboard</a></p>";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enhanced Admin Setup</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        h2 { color: #333; }
        ul { margin: 10px 0; }
        li { margin: 5px 0; }
    </style>
</head>
<body>
</body>
</html>
