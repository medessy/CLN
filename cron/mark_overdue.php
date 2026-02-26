<?php
require_once __DIR__ . '/../includes/functions.php';

$stmt = db()->prepare("UPDATE invoices SET status='overdue' WHERE status IN ('sent','partially_paid') AND due_date < CURDATE()");
$stmt->execute();
echo "Overdue update complete\n";
