<?php

namespace app\widgets\HistoryList\services;

/**
 * Interface for writing export data.
 * Allows different output strategies (file, HTTP stream, memory).
 */
interface ExportWriterInterface
{
    /**
     * Open the writer for output.
     *
     * @param string $filename
     * @return void
     */
    public function open(string $filename): void;

    /**
     * Write a single row of data.
     *
     * @param array $row
     * @return void
     */
    public function writeRow(array $row): void;

    /**
     * Flush buffered data.
     *
     * @return void
     */
    public function flush(): void;

    /**
     * Close the writer.
     *
     * @return void
     */
    public function close(): void;
}

