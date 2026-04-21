<?php
mysqli_report(MYSQLI_REPORT_OFF);
$passwords = ["", "root", "admin", "1234"];
foreach ($passwords as $p) {
    try {
        $conn = @mysqli_connect("localhost", "root", $p);
        if ($conn) {
            echo "Success with password: '$p'\n";
            exit;
        }
    } catch (Exception $e) {}
}
echo "Failed to guess password\n";
