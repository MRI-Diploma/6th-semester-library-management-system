<?php

require_once __DIR__ . '/../includes/passwords.php';

$hash = libraryHashPassword('new-test-password');
if (!libraryVerifyPassword('new-test-password', $hash)) {
    fwrite(STDERR, "Modern password hash test failed.\n");
    exit(1);
}

if (libraryVerifyPassword('wrong-password', $hash)) {
    fwrite(STDERR, "Password verification rejected the wrong password.\n");
    exit(1);
}

echo "Password compatibility checks passed.\n";
