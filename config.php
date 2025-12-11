<?php
// config.php

// ----------------------------------------
// Database Connection Settings
// ----------------------------------------
$servername = "localhost";
$username = "root";       // ត្រូវប្តូរតាម MySQL username របស់អ្នក
$password = "";           // ត្រូវប្តូរតាម MySQL password របស់អ្នក
$dbname = "student_php.";      // ត្រូវប្តូរតាម database name របស់អ្នក

// ******* ការតភ្ជាប់ Database ត្រូវធ្វើតែម្តងប៉ុណ្ណោះ *******
// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    // ប្រើ die() ដើម្បីបញ្ឈប់ script ប្រសិនបើការតភ្ជាប់បរាជ័យ
    die("Connection failed: " . $conn->connect_error);
}
// ******************************************************


/**
 * Function to fetch total student count.
 * @param mysqli $conn The database connection object.
 * @return int Total number of students.
 */
function getTotalStudents($conn)
{
    // Ensure $count_sql is defined INSIDE the function
    $count_sql = "SELECT COUNT(*) AS total FROM students";

    // Execute the query
    $count_result = $conn->query($count_sql);

    // Check if the query execution was successful
    if ($count_result) {
        // ប្រើព័ត៌មានភ្ជាប់ដែលមានស្រាប់ ($conn) ដែលត្រូវបានបង្កើតឡើងខាងលើ
        return $count_result->fetch_assoc()['total'];
    }
    // Return 0 if the query failed or no result was found
    return 0;
}
// ******************************************************

/**
 * Function to fetch student count grouped by Major.
 * @param mysqli $conn The database connection object.
 * @return array List of Majors and their corresponding student count.
 */
function getMajorDistribution($conn)
{
    $report_sql = "SELECT major, COUNT(id) AS major_count 
                   FROM students 
                   WHERE major IS NOT NULL AND major != ''
                   GROUP BY major 
                   ORDER BY major_count DESC";

    $result = $conn->query($report_sql);
    $data = [];

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    return $data;
}

// ----------------------------------------
// Optionally: Close the connection
// Note: It's often better practice to close the connection 
// only after all database operations are complete (e.g., at the 
// end of your main script like index.php).
// ----------------------------------------
// $conn->close();
