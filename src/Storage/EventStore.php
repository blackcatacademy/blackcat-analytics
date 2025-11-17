<?php
declare(strict_types=1);

namespace BlackCat\Analytics\Storage;

final class EventStore
{
    private string $path;

    public function __construct(string $storageDir)
    {
        if (!is_dir($storageDir) && !@mkdir($storageDir, 0775, true) && !is_dir($storageDir)) {
            throw new \RuntimeException("Unable to create storage dir {$storageDir}");
        }
        $this->path = rtrim($storageDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'events.ndjson';
    }

    /**
     * @param array<string,mixed> $event
     */
    public function append(array $event): void
    {
        $event['timestamp'] = $event['timestamp'] ?? time();
        file_put_contents($this->path, json_encode($event, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL, FILE_APPEND);
    }

    /**
     * @return array<int,array<string,mixed>>
     */
    public function all(): array
    {
        if (!is_file($this->path)) {
            return [];
        }
        $events = [];
        foreach (file($this->path, FILE_IGNORE_NEW_LINES) as $line) {
            $decoded = json_decode($line, true);
            if (is_array($decoded)) {
                $events[] = $decoded;
            }
        }
        return $events;
    }
}
