<?php
// report.php (legacy)
// Run: php php/report.php

$orders = [
    ["id" => 1, "user" => "Ivan", "amount" => 100, "status" => "paid"],
    ["id" => 2, "user" => "Oksana", "amount" => -50, "status" => "paid"],
    ["id" => 3, "user" => "Ivan", "amount" => 200, "status" => "pending"],
    ["id" => 4, "user" => "Petro", "amount" => 300, "status" => "paid"],
];

function totalPaid($orders)
{
    $sum = 0;

    foreach ($orders as $order) {
        if ($order["status"] === "paid") {
            $sum += $order["amount"];
        }
    }

    return $sum;
}

function writeReport($file, $orders)
{
    $total = totalPaid($orders);
    $text = "Total paid = " . $total . PHP_EOL;

    file_put_contents($file, $text);

    echo "Report saved to $file\n";
}

writeReport("report.txt", $orders);