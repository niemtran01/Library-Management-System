<?php

// class User
// {
//     private $connection;

//     public function __construct(mysqli $connection)
//     {
//         $this->connection = $connection;
//     }

//     public function emailExists(string $email): bool
//     {
//         $statement = $this->connection->prepare('SELECT UserID FROM users WHERE Email = ? LIMIT 1');
//         if (!$statement) {
//             throw new RuntimeException($this->connection->error, (int) $this->connection->errno);
//         }

//         try {
//             $statement->bind_param('s', $email);
//             if (!$statement->execute()) {
//                 throw new RuntimeException($statement->error, (int) $statement->errno);
//             }
//             $statement->store_result();

//             return $statement->num_rows > 0;
//         } finally {
//             $statement->close();
//         }
//     }

//     public function createMember(array $member, string $passwordHash): void
//     {
//         $usernameBase = strtolower(explode('@', $member['email'])[0]);
//         $usernameBase = preg_replace('/[^a-z0-9_-]/', '', $usernameBase);
//         $usernameBase = substr($usernameBase ?: 'member', 0, 50);
//         $username = $usernameBase;
//         $suffix = 1;

//         do {
//             $statement = $this->connection->prepare('SELECT UserID FROM users WHERE UserName = ? LIMIT 1');
//             if (!$statement) {
//                 throw new RuntimeException($this->connection->error, (int) $this->connection->errno);
//             }

//             try {
//                 $statement->bind_param('s', $username);
//                 if (!$statement->execute()) {
//                     throw new RuntimeException($statement->error, (int) $statement->errno);
//                 }
//                 $statement->store_result();
//                 $usernameExists = $statement->num_rows > 0;
//             } finally {
//                 $statement->close();
//             }

//             if ($usernameExists) {
//                 $suffixText = (string) $suffix++;
//                 $username = substr($usernameBase, 0, 50 - strlen($suffixText)) . $suffixText;
//             }
//         } while ($usernameExists);

//         $statement = $this->connection->prepare(
//             "INSERT INTO users (UserName, PasswordHash, Role, Status, FullName, Phone, Email, Address)
//              VALUES (?, ?, 'Member', 'Active', ?, ?, ?, ?)"
//         );
//         if (!$statement) {
//             throw new RuntimeException($this->connection->error, (int) $this->connection->errno);
//         }

//         try {
//             $statement->bind_param(
//                 'ssssss',
//                 $username,
//                 $passwordHash,
//                 $member['full_name'],
//                 $member['phone'],
//                 $member['email'],
//                 $member['address']
//             );

//             if (!$statement->execute()) {
//                 if ((int) $statement->errno === 1062) {
//                     throw new mysqli_sql_exception($statement->error, 1062);
//                 }

//                 throw new RuntimeException($statement->error, (int) $statement->errno);
//             }
//         } finally {
//             $statement->close();
//         }
//     }
// }
