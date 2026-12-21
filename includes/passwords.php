<?php

function libraryVerifyPassword(string $password, string $storedHash): bool
{
    return password_verify($password, $storedHash);
}

function libraryHashPassword(string $password): string
{
    $hash = password_hash($password, PASSWORD_DEFAULT);

    if ($hash === false) {
        throw new RuntimeException('Unable to securely hash the password.');
    }

    return $hash;
}
