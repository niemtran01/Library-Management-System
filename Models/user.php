<?php

class User
{
    private $connection;

    public function __construct(mysqli $connection)
    {
        $this->connection = $connection;
    }

    public function verifyUser(string $email, string $password): ?array
    {
        $statement = $this->connection->prepare(
            'SELECT UserID, UserName, PasswordHash, Role, Status, FullName, Phone, Email, CreatedAt
             FROM users
             WHERE Email = ?
             LIMIT 1'
        );

        if ($statement === false) {
            throw new RuntimeException('Unable to prepare the user lookup.');
        }

        $statement->bind_param('s', $email);
        if (!$statement->execute()) {
            $error = $statement->error;
            $statement->close();
            throw new RuntimeException('User lookup failed: ' . $error);
        }

        $result = $statement->get_result();
        if ($result === false) {
            $statement->close();
            throw new RuntimeException('Unable to read the user lookup result.');
        }

        $user = $result->fetch_assoc();
        $statement->close();

        if ($user === null || $user['Status'] !== 'Active') {
            return null;
        }

        $storedPassword = $user['PasswordHash'];
        $passwordMatches = password_verify($password, $storedPassword);

        if (!$passwordMatches && password_get_info($storedPassword)['algo'] === null) {
            $passwordMatches = hash_equals($storedPassword, $password);

            if ($passwordMatches) {
                $this->upgradeLegacyPassword((int) $user['UserID'], $password);
            }
        }

        if (!$passwordMatches) {
            return null;
        }

        unset($user['PasswordHash']);
        return $user;
    }

    private function upgradeLegacyPassword(int $userId, string $password): void
    {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $statement = $this->connection->prepare(
            'UPDATE users SET PasswordHash = ? WHERE UserID = ?'
        );

        if ($statement === false) {
            throw new RuntimeException('Unable to prepare the password update.');
        }

        $statement->bind_param('si', $passwordHash, $userId);
        if (!$statement->execute()) {
            $error = $statement->error;
            $statement->close();
            throw new RuntimeException('Password update failed: ' . $error);
        }

        $statement->close();
    }
}