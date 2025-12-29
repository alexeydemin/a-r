<?php

namespace app\services;

use yii\db\QueryInterface;

class CsvExportService
{
    const BATCH_SIZE = 1000;

    /** @var string */
    private $filename;

    /** @var array */
    private $columns;

    /** @var QueryInterface */
    private $query;

    /**
     * @param QueryInterface $query
     * @param array $columns
     * @param string $filename
     */
    public function __construct(QueryInterface $query, array $columns, $filename = 'export')
    {
        $this->query = $query;
        $this->columns = $columns;
        $this->filename = $filename;
    }

    public function export()
    {
        $this->sendHeaders();
        $output = fopen('php://output', 'w');

        fputcsv($output, $this->getHeaderRow());

        foreach ($this->query->batch(self::BATCH_SIZE) as $batch) {
            foreach ($batch as $model) {
                fputcsv($output, $this->getDataRow($model));
            }
        }

        fclose($output);
    }

    /**
     * @return array
     */
    private function getHeaderRow()
    {
        $headers = [];
        foreach ($this->columns as $column) {
            $headers[] = $column['label'] ?? $column['attribute'] ?? '';
        }
        return $headers;
    }

    /**
     * @param mixed $model
     * @return array
     */
    private function getDataRow($model)
    {
        $row = [];
        foreach ($this->columns as $column) {
            if (isset($column['value']) && is_callable($column['value'])) {
                $row[] = call_user_func($column['value'], $model);
            } elseif (isset($column['attribute'])) {
                $value = $model->{$column['attribute']};
                if (isset($column['format']) && $column['format'] === 'datetime') {
                    $value = \Yii::$app->formatter->asDatetime($value);
                }
                $row[] = $value;
            } else {
                $row[] = '';
            }
        }
        return $row;
    }

    private function sendHeaders()
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $this->filename . '.csv"');
        header('Pragma: no-cache');
        header('Expires: 0');
    }
}

