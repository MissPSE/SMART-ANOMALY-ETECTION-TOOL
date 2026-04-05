<?php
// hash_password.php - Run this once to generate password hashes
echo "Password hash for 'admin123': " . password_hash('admin123', PASSWORD_DEFAULT) . "\n";
echo "Password hash for 'user123': " . password_hash('user123', PASSWORD_DEFAULT) . "\n";
?>