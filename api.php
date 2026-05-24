
<?php
header('Content-Type: application/json');

$employees = [
    ["id" => 1, "name" => "Ashwini Kumar", "role" => "PHP Developer"],
    ["id" => 2, "name" => "John Doe", "role" => "Laravel Developer"]
];

echo json_encode([
    "status" => true,
    "data" => $employees
]);
?>
