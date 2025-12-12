<?php

class Login {
    private $filename;

    public function __construct() {
        $this->filename = __DIR__ . '/database/users.txt';
    }

    public function login($username, $password) {
        $check = $this->isUserAlreadyExist($username, $password);

        if ($check["result"]) {
            return [
                "result" => true,
                "message" => "Login successfully!",
                "user_id" => $check["user_id"],
                "name" => $check["name"],
            ];
        } else {
            return [
                "result" => false,
                "message" => "Invalid username or password!",
            ];
        }
    }

    // Checks username and password in the file and returns user details if matched
    public function isUserAlreadyExist($username, $password) {
        if (!file_exists($this->filename)) {
            return ["result" => false];
        }

        $handle = fopen($this->filename, "r");
        if ($handle === false) {
            return ["result" => false];
        }

        while (($line = fgets($handle)) !== false) {
            $line = trim($line);
            if ($line === "") {
                continue;
            }

            $parts = explode("=", $line);
            if (count($parts) !== 4) {
                continue;
            }

            list($userId, $savedName, $savedUsername, $savedPass) = $parts;

            if ($savedUsername === $username && $savedPass === $password) {
                fclose($handle);
                return [
                    "result" => true,
                    "user_id" => (int)$userId,
                    "name" => $savedName
                ];
            }
        }

        fclose($handle);
        return ["result" => false];
    }
}