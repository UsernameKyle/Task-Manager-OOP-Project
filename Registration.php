<?php

class Registration {
    private $filename = "database/users.txt";

    public function register($name, $username, $password, $confirmPassword) {
        if (empty($name) || empty($username) || empty($password) || empty($confirmPassword)) {
            return [
                "result" => false,
                "message" => "All fields are required!"
            ];
        }

        if ($password !== $confirmPassword) {
            return [
                "result" => false,
                "message" => "Passwords don't match!"
            ];
        }

        if (!$this->isUserAlreadyExist($username)) {
            $newId = $this->generateId();
            // format: id=name=username=password
            $data = $newId . "=" . $name . "=" . $username . "=" . $password . PHP_EOL;

            if ($this->saveToFile($data)) {
                return [
                    "result" => true,
                    "message" => "Registration Success!"
                ];
            } else {
                return [
                    "result" => false,
                    "message" => "Error in registering the account!"
                ];
            }
        } else {
            return [
                "result" => false,
                "message" => "User already exists",
            ];
        }
    }

    // If text file is empty then returns 1, else counts all lines and adds one for the new user
    private function generateId() {
        if (!file_exists($this->filename)) {
            return 1;
        }

        $lines = file($this->filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        return count($lines) + 1;
    }

    public function saveToFile($data) {
        $file = fopen($this->filename, "a");
        if ($file) {
            fwrite($file, $data);
            fclose($file);
            return true;
        }
        return false;
    }

    // same logic as login but used for if condition and only checking for user
    public function isUserAlreadyExist($username) {
        if (!file_exists($this->filename)) {
            return false;
        }

        $handle = fopen($this->filename, "r");
        if ($handle === false) {
            return false;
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

            list($id, $savedName, $savedUsername, $savedPass) = $parts;

            if ($savedUsername === $username) {
                fclose($handle);
                return true;
            }
        }

        fclose($handle);
        return false;
    }
}