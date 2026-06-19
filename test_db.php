<?php
$c = @new mysqli('localhost', 'root', '', 'freshfold_laundry');
if ($c->connect_error) die("CONNECT ERROR: " . $c->connect_error);

echo "=== customers table ===\n";
$r = $c->query("SELECT id, username, email, first_name, last_name FROM customers ORDER BY id ASC");
if ($r) {
    $n = $r->num_rows;
    echo "Rows: $n\n";
    while ($row = $r->fetch_assoc()) {
        echo sprintf("  id=%-4s %-20s %-30s %s %s\n", $row['id'], $row['username'], $row['email'], $row['first_name'], $row['last_name']);
    }
} else { echo "ERROR: " . $c->error . "\n"; }

echo "\n=== Stock reset (after truncate) ===\n";
$u = $c->query("DELETE FROM orders");
$u2 = $c->query("ALTER TABLE orders AUTO_INCREMENT = 1");
$n2 = $c->query("DELETE FROM customers");
$n3 = $c->query("ALTER TABLE customers AUTO_INCREMENT = 1");

if ($n2 === false) echo "DELETE customers ERROR: " . $c->error . "\n";
else echo "Deleted rows (customers): " . $c->affected_rows . "\n";

if ($n3 === false) echo "AUTO_INCREMENT customers ERROR: " . $c->error . "\n";
else echo "AUTO_INCREMENT customers reset to 1\n";

$c->close();

echo "\n=== users table (staff/admin) ===\n";
$c2 = @new mysqli('localhost', 'root', '', 'freshfold_laundry');
$u4 = $c2->query("SELECT id, username, role, email FROM users ORDER BY id ASC");
if ($u4) {
    while ($row = $u4->fetch_assoc()) {
        echo sprintf("  id=%-4s %-20s role=%-8s email=%s\n", $row['id'], $row['username'], $row['role'], $row['email']);
    }
} else { echo "ERROR: " . $c2->error; }
$c2->close();