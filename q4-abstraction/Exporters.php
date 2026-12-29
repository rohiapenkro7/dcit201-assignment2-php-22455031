<?php

declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: $count. " . $this->stamp($this->date);
    }

   
    final public function export(array $rows): string
    {
        $lines = [];

        
        if ($rows !== []) {
            $lines[] = $this->formatHeader(array_keys($rows[array_key_first($rows)]));
        }

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

       
        $lines[] = '';
        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines) . "\n";
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->formatRow($columns);
    }

    protected function formatRow(array $row): string
    {
       
        $values = array_map(function ($value): string {
            $text = (string) $value;

            if (strpbrk($text, ",\"\r\n") !== false) {
                return '"' . str_replace('"', '""', $text) . '"';
            }

            return $text;
        }, $row);

        return implode(',', $values);
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $divider = array_fill(0, count($columns), '---');

        return "# {$this->title}\n\n"
            . $this->formatRow($columns) . "\n"
            . $this->formatRow($divider);
    }

    protected function formatRow(array $row): string
    {
      
        $values = array_map(
            fn ($value): string => str_replace('|', '\|', (string) $value),
            $row
        );

        return '| ' . implode(' | ', $values) . ' |';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = __DIR__ . '/output';

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $path = "$folder/$basename." . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));

    return $path;
}
