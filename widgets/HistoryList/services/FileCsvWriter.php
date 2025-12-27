<?php

namespace app\widgets\HistoryList\services;

/**
 * CSV writer that writes to a file on disk.
 * Useful for testing, background jobs, or saving exports.
 */
class FileCsvWriter implements ExportWriterInterface
{
    /**
     * @var resource|null
     */
    private $handle;

    /**
     * @var string
     */
    private $directory;

    /**
     * @var string|null Full path to written file
     */
    private $filePath;

    /**
     * @param string $directory Directory to write files to
     */
    public function __construct(string $directory = '/tmp')
    {
        $this->directory = rtrim($directory, '/');
    }

    /**
     * @inheritdoc
     */
    public function open(string $filename): void
    {
        $this->filePath = $this->directory . '/' . $filename;
        $this->handle = fopen($this->filePath, 'w');

        if ($this->handle === false) {
            throw new \RuntimeException("Cannot open file: {$this->filePath}");
        }

        // Write UTF-8 BOM for Excel compatibility
        fwrite($this->handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
    }

    /**
     * @inheritdoc
     */
    public function writeRow(array $row): void
    {
        if ($this->handle === null) {
            throw new \RuntimeException('Writer not opened. Call open() first.');
        }

        fputcsv($this->handle, $row);
    }

    /**
     * @inheritdoc
     */
    public function flush(): void
    {
        if ($this->handle !== null) {
            fflush($this->handle);
        }
    }

    /**
     * @inheritdoc
     */
    public function close(): void
    {
        if ($this->handle !== null) {
            fclose($this->handle);
            $this->handle = null;
        }
    }

    /**
     * Get the full path to the written file.
     *
     * @return string|null
     */
    public function getFilePath(): ?string
    {
        return $this->filePath;
    }
}

