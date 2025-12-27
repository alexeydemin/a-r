<?php

namespace app\widgets\HistoryList\services;

use app\models\History;
use app\widgets\HistoryList\handlers\HistoryEventRegistry;
use yii\db\ActiveQuery;
use Yii;

/**
 * Streaming export service for large datasets.
 * Writes directly to php://output in chunks to avoid memory issues.
 *
 * Solves the problem of exporting millions of records without memory overflow.
 */
class HistoryExportService
{
    /**
     * @var int Number of records to process per batch
     */
    private $batchSize = 1000;

    /**
     * @var HistoryEventRegistry
     */
    private $registry;

    /**
     * @var array Column configuration for export
     */
    private $columns = [];

    /**
     * @param HistoryEventRegistry $registry
     * @param int $batchSize
     */
    public function __construct(HistoryEventRegistry $registry, int $batchSize = 1000)
    {
        $this->registry = $registry;
        $this->batchSize = $batchSize;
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
     * Writes directly to php://output to handle large datasets.
     *
     * @param ActiveQuery $query
     * @param string $filename
     * @return void
     */
    public function exportToCsv(ActiveQuery $query, string $filename = 'export.csv'): void
    {
        $this->setHeaders($filename, 'text/csv');

        $output = fopen('php://output', 'w');

        // Write UTF-8 BOM for Excel compatibility
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        // Write header row
        fputcsv($output, $this->getHeaderRow());

        // Process in batches to save memory
        foreach ($query->batch($this->batchSize) as $batch) {
            foreach ($batch as $model) {
                fputcsv($output, $this->getDataRow($model));
            }

            // Flush output buffer periodically
            if (ob_get_level() > 0) {
                ob_flush();
            }
            flush();
        }

        fclose($output);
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

    /**
     * Set HTTP headers for file download.
     *
     * @param string $filename
     * @param string $contentType
     * @return void
     */
    private function setHeaders(string $filename, string $contentType): void
    {
        header('Content-Type: ' . $contentType . '; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');
        header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    }
}

