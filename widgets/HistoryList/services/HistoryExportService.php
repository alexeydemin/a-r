<?php

namespace app\widgets\HistoryList\services;

use app\models\History;
use app\widgets\HistoryList\handlers\HistoryEventRegistry;
use yii\db\ActiveQuery;
use Yii;

/**
 * Streaming export service for large datasets.
 * Uses ExportWriterInterface for output strategy (HTTP, file, etc.).
 *
 * Solves the problem of exporting millions of records without memory overflow.
 *
 * Design decisions:
 * - Batch processing (configurable size) to limit memory usage
 * - Writer abstraction for testability and flexibility
 * - Column configuration for customizable output
 */
class HistoryExportService
{
    /**
     * @var int Number of records to process per batch
     */
    private $batchSize;

    /**
     * @var HistoryEventRegistry
     */
    private $registry;

    /**
     * @var ExportWriterInterface
     */
    private $writer;

    /**
     * @var array Column configuration for export
     */
    private $columns = [];

    /**
     * @param HistoryEventRegistry $registry
     * @param ExportWriterInterface|null $writer Defaults to HttpCsvWriter
     * @param int $batchSize
     */
    public function __construct(
        HistoryEventRegistry $registry,
        ?ExportWriterInterface $writer = null,
        int $batchSize = 1000
    ) {
        $this->registry = $registry;
        $this->writer = $writer ?? new HttpCsvWriter();
        $this->batchSize = $batchSize;
    }

    /**
     * Set custom writer (for testing or different output targets).
     *
     * @param ExportWriterInterface $writer
     * @return self
     */
    public function setWriter(ExportWriterInterface $writer): self
    {
        $this->writer = $writer;
        return $this;
    }

    /**
     * Set custom columns for export.
     *
     * @param array $columns
     * @return self
     */
    public function setColumns(array $columns): self
    {
        $this->columns = $columns;
        return $this;
    }

    /**
     * Export data to CSV using streaming.
     *
     * @param ActiveQuery $query
     * @param string $filename
     * @return void
     */
    public function exportToCsv(ActiveQuery $query, string $filename = 'export.csv'): void
    {
        $this->writer->open($filename);

        try {
            // Write header row
            $this->writer->writeRow($this->getHeaderRow());

            // Process in batches to save memory
            $batchCount = 0;
            foreach ($query->batch($this->batchSize) as $batch) {
                foreach ($batch as $model) {
                    $this->writer->writeRow($this->getDataRow($model));
                }

                // Flush periodically
                $batchCount++;
                if ($batchCount % 5 === 0) {
                    $this->writer->flush();
                }
            }
        } finally {
            $this->writer->close();
        }
    }

    /**
     * Get header row for CSV.
     *
     * @return array
     */
    private function getHeaderRow(): array
    {
        if (!empty($this->columns)) {
            return array_map(function ($col) {
                return $col['label'] ?? $col['attribute'] ?? '';
            }, $this->columns);
        }

        return [
            Yii::t('app', 'Date'),
            Yii::t('app', 'User'),
            Yii::t('app', 'Type'),
            Yii::t('app', 'Event'),
            Yii::t('app', 'Message'),
        ];
    }

    /**
     * Get data row for a single history record.
     *
     * @param History $model
     * @return array
     */
    private function getDataRow(History $model): array
    {
        $exportData = $this->registry->getExportData($model);

        if (!empty($this->columns)) {
            return $this->getCustomDataRow($model, $exportData);
        }

        return [
            $exportData['date'],
            $exportData['user'],
            $exportData['type'],
            $exportData['event'],
            $exportData['message'],
        ];
    }

    /**
     * Get custom data row based on column configuration.
     *
     * @param History $model
     * @param array $exportData
     * @return array
     */
    private function getCustomDataRow(History $model, array $exportData): array
    {
        $row = [];
        foreach ($this->columns as $column) {
            if (isset($column['value']) && is_callable($column['value'])) {
                $row[] = call_user_func($column['value'], $model, $exportData);
            } elseif (isset($column['attribute'])) {
                $row[] = $exportData[$column['attribute']] ?? $model->{$column['attribute']} ?? '';
            } else {
                $row[] = '';
            }
        }
        return $row;
    }
}

