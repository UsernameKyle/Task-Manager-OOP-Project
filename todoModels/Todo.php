<?php

class Todo {
    private $filename;

    public function __construct() {
        $this->filename = __DIR__ . "/../database/tasks.txt";
    }

    // sanitize text so it won't break "=" separated format in database
    private function sanitize($text) {
        $text = str_replace(["\r", "\n"], ' ', $text);
        $text = str_replace("=", "-", $text);
        return trim($text);
    }

    // Get all todos for a user
    public function getTodosByUser($userId) {
        $todos = [];

        if (!file_exists($this->filename)) {
            return $todos;
        }

        $fileLines = file($this->filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($fileLines as $currentLine) {
            $parts = explode("=", $currentLine);
            if (count($parts) < 5) {
                continue;
            }

            $task_id = (int)$parts[0];
            $storedUserId = $parts[1];
            $title = $parts[2];
            $priority = $parts[3];
            $status = $parts[4];

            if ((string)$storedUserId === (string)$userId) {
                // Normalize priority standard
                $priorityNorm = ucfirst(strtolower(trim($priority)));
                if ($priorityNorm === 'Na') $priorityNorm = 'NA';
                if ($priorityNorm === '') $priorityNorm = 'NA';

                $todos[] = [
                    "id" => $task_id,
                    "task" => $title,
                    "priority" => $priorityNorm,
                    "status" => $status
                ];
            }
        }

        // Sort by priority level: High (4) > Medium (3) > Low (2) > NA (1)
        usort($todos, function($firstTask, $secondTask) {
            $priorityRank = [
                "High" => 4,
                "Medium" => 3,
                "Low" => 2,
                "NA" => 1
            ];

            $firstPriority = $priorityRank[$firstTask['priority']] ?? 1;
            $secondPriority = $priorityRank[$secondTask['priority']] ?? 1;

            // If same priority, sort by id ascending (older first)
            if ($firstPriority === $secondPriority) {
                return $firstTask['id'] <=> $secondTask['id'];
            }

            // We want higher priority first → compare bp to ap for descending order
            return $secondPriority <=> $firstPriority;
        });

        return $todos;
    }


    // Add new todo with priority and default status pending (per-user ID)
    public function add($userId, $task, $priority = "NA") {
        $taskClean = $this->sanitize($task);
        $priorityClean = $this->sanitize($priority);
        $status = "Pending";

        $newTaskId = $this->getNextIdForUser($userId);

        $data = "$newTaskId=$userId=$taskClean=$priorityClean=$status" . PHP_EOL;

        return file_put_contents($this->filename, $data, FILE_APPEND);
    }

    // Delete todo (by per-user id and userId) and reindex that user's tasks
    public function delete($id, $userId) {
        if (!file_exists($this->filename)) {
            return false;
        }

        $lines = file($this->filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $kept = [];

        // Remove the matching line (matching both id and userId)
        foreach ($lines as $line) {
            $parts = explode("=", $line);
            if (count($parts) < 5) {
                $kept[] = $line; // keep malformed line as-is
                continue;
            }

            $todoId = (int)$parts[0];
            $todoUserId = $parts[1];

            if ($todoId === (int)$id && (string)$todoUserId === (string)$userId) {
                // skip (delete)
                continue;
            }

            $kept[] = $line;
        }

        // Reindex only that user's tasks so their IDs start at 1 and are sequential
        $reindexed = $this->reindexUserLines($kept, $userId);

        return file_put_contents($this->filename, implode(PHP_EOL, $reindexed) . PHP_EOL);
    }

    // Update title and priority for the per-user id
    public function update($id, $userId, $newTask, $newPriority = "NA") {
        if (!file_exists($this->filename)) {
            return false;
        }

        $lines = file($this->filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $newLines = [];

        foreach ($lines as $line) {
            $parts = explode("=", $line);
            if (count($parts) < 5) {
                $newLines[] = $line;
                continue;
            }

            $todoId = (int)$parts[0];
            $todoUserId = $parts[1];
            $title = $parts[2];
            $priority = $parts[3];
            $status = $parts[4];

            if ($todoId === (int)$id && (string)$todoUserId === (string)$userId) {
                $titleClean = $this->sanitize($newTask);
                $priorityClean = $this->sanitize($newPriority);
                $line = $todoId . "=" . $todoUserId . "=" . $titleClean . "=" . $priorityClean . "=" . $status;
            }

            $newLines[] = $line;
        }

        return file_put_contents($this->filename, implode(PHP_EOL, $newLines) . PHP_EOL);
    }

    // Toggle a todo status (Done <-> pending) by per-user id
    public function toggleStatus($id, $userId) {
        if (!file_exists($this->filename)) {
            return false;
        }

        $lines = file($this->filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $newLines = [];

        foreach ($lines as $line) {
            $parts = explode("=", $line);
            if (count($parts) < 5) {
                $newLines[] = $line;
                continue;
            }

            $todoId = (int)$parts[0];
            $todoUserId = $parts[1];
            $title = $parts[2];
            $priority = $parts[3];
            $status = $parts[4];

            if ($todoId === (int)$id && (string)$todoUserId === (string)$userId) {
                if (strtolower($status) === 'done') {
                    $status = "pending";
                } else {
                    $status = "Done";
                }
                $line = $todoId . "=" . $todoUserId . "=" . $title . "=" . $priority . "=" . $status;
            }

            $newLines[] = $line;
        }

        return file_put_contents($this->filename, implode(PHP_EOL, $newLines) . PHP_EOL);
    }

    // Helper: find next id for this user (per-user sequential id)
    private function getNextIdForUser($userId) {
        if (!file_exists($this->filename)) {
            return 1;
        }

        $lines = file($this->filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $max = 0;

        foreach ($lines as $line) {
            $parts = explode("=", $line);
            if (count($parts) < 5) continue;

            $task_id = (int)$parts[0];
            $todoUserId = $parts[1];

            if ((string)$todoUserId === (string)$userId) {
                if ($task_id > $max) $max = $task_id;
            }
        }
        return $max + 1;
    }

    // Get specific todo by per-user id and userId
    public function getTodoById($id, $userId) {
        if (!file_exists($this->filename)) {
            return null;
        }

        $lines = file($this->filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lines as $line) {
            $parts = explode("=", $line);
            if (count($parts) < 5) continue;

            $todoId = (int)$parts[0];
            $todoUserId = $parts[1];
            $title = $parts[2];
            $priority = $parts[3];
            $status = $parts[4];

            if ($todoId === (int)$id && (string)$todoUserId === (string)$userId) {
                return [
                    "id" => $todoId,
                    "task" => $title,
                    "priority" => $priority,
                    "status" => $status
                ];
            }
        }

        return null;
    }

    // Helper: reindex only the lines belonging to $userId
    // Input: array of lines (all users mixed)
    // Output: array of lines with this user's IDs reassigned sequentially
    private function reindexUserLines(array $allLines, $userId) {
        $result = [];
        $userLines = [];
        $otherLines = [];

        // First separate lines to preserve their original order relative to others.
        foreach ($allLines as $line) {
            $parts = explode("=", $line);
            if (count($parts) < 5) {
                // Malformed - keep in otherLines (preserve position)
                $otherLines[] = $line;
                continue;
            }

            $todoUserId = $parts[1];

            if ((string)$todoUserId === (string)$userId) {
                $userLines[] = $parts; // store parts for reindexing
            } else {
                $otherLines[] = $line;
            }
        }

        // Rebuild file lines but keep the original order
        // Loop through original $allLines and output either reindexed user lines in order
        // or the other lines as-is, to keep interleaving safe.
        $userCounter = 1;
        $userIndex = 0;

        foreach ($allLines as $line) {
            $parts = explode("=", $line);
            if (count($parts) < 5) {
                $result[] = $line;
                continue;
            }

            $todoUserId = $parts[1];

            if ((string)$todoUserId === (string)$userId) {
                // take next user line from $userLines and set id = $userCounter
                $cur = $userLines[$userIndex];

                // cur has structure: [oldId, userId, title, priority, status, ...maybe extra]
                // Rebuild with new sequential id (preserve rest)
                $newParts = $cur;
                $newParts[0] = $userCounter;

                // If there were extra "=" in title (unlikely because sanitized), we keep them as part of array,
                // but implode will join all parts with "=" which is same format.
                $result[] = implode("=", $newParts);
                $userCounter++;
                $userIndex++;
            } else {
                // other user line stays as-is
                $result[] = $line;
            }
        }

        return $result;
    }
    
}
