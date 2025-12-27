<?php

namespace app\widgets\HistoryList\services;

/**
 * CSV writer that streams to HTTP output.
 * Handles HTTP headers and buffering for large downloads.
 */
class HttpCsvWriter implements ExportWriterInterface
{
    /**
     * @var resource|null
     */
    private $handle;

    /**
     * @inheritdoc
     */
    public function open(string $filename): void
    {
        $this->setHttpHeaders($filename);

        $this->handle = fopen('php://output', 'w');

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
        if (ob_get_level() > 0) {
            ob_flush();
        }
        flush();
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
     * Set HTTP headers for CSV download.
     *
     * @param string $filename
     * @return void
     */
    private function setHttpHeaders(string $filename): void
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');
        header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    }
}

