<?php

declare(strict_types=1);

namespace Gotenberg\Modules;

use function array_values;
use function json_encode;

use const JSON_THROW_ON_ERROR;

/**
 * The options the document conversions share. Requires
 * MultipartFormDataModule.
 */
trait DocumentModule
{
    /**
     * Sets the margins, using various units such as 72pt, 96px, 1in, 25.4mm,
     * 2.54cm, or 6pc. The default unit is inches when not specified. A side left
     * to null keeps its default: the document's own margin, or 0.39 for a page, an
     * email or a book.
     */
    public function margins(
        float|string|null $top = null,
        float|string|null $bottom = null,
        float|string|null $left = null,
        float|string|null $right = null,
    ): static {
        $margins = ['marginTop' => $top, 'marginBottom' => $bottom, 'marginLeft' => $left, 'marginRight' => $right];

        foreach ($margins as $name => $margin) {
            if ($margin === null) {
                continue;
            }

            $this->formValue($name, $margin);
        }

        return $this;
    }

    /**
     * Sets the sheets of a workbook to print, by name, or by number from 1, hidden
     * sheets counted. A hidden sheet you name prints.
     */
    public function sheets(string|int ...$sheets): static
    {
        $this->formValue('sheets', json_encode(array_values($sheets), JSON_THROW_ON_ERROR));

        return $this;
    }

    /**
     * Prints the hidden sheets of a workbook too.
     */
    public function exportHiddenSheets(bool $export = true): static
    {
        $this->formValue('exportHiddenSheets', $export);

        return $this;
    }

    /**
     * Shrinks each sheet of a spreadsheet to at most the given number of pages
     * across.
     */
    public function fitToPagesWide(int $pages): static
    {
        $this->formValue('fitToPagesWide', $pages);

        return $this;
    }

    /**
     * Shrinks each sheet of a spreadsheet to at most the given number of pages
     * down.
     */
    public function fitToPagesTall(int $pages): static
    {
        $this->formValue('fitToPagesTall', $pages);

        return $this;
    }

    /**
     * Repeats the given number of rows, from the first one, at the top of every
     * page of each sheet.
     */
    public function repeatRows(int $rows): static
    {
        $this->formValue('repeatRows', $rows);

        return $this;
    }

    /**
     * Specifies whether the lines between the cells print. Without it, each sheet
     * follows the workbook.
     */
    public function printGridlines(bool $print = true): static
    {
        $this->formValue('printGridlines', $print);

        return $this;
    }

    /**
     * Specifies whether the letters of the columns and the numbers of the rows
     * print. Without it, each sheet follows the workbook.
     */
    public function printHeadings(bool $print = true): static
    {
        $this->formValue('printHeadings', $print);

        return $this;
    }

    /**
     * Computes the formulas again, instead of printing the results the workbook
     * stores.
     */
    public function recalculate(bool $recalculate = true): static
    {
        $this->formValue('recalculate', $recalculate);

        return $this;
    }

    /**
     * Sets the characters that separate the fields of a CSV or TSV file, all of
     * them at once, such as ";" or "\t".
     */
    public function csvSeparators(string $separators): static
    {
        $this->formValue('csvSeparators', $separators);

        return $this;
    }

    /**
     * Specifies whether the cells of a CSV or TSV file that look like numbers,
     * dates or formulas are read as such. With false, "00123" keeps its zeros.
     */
    public function csvDetectTypes(bool $detect = true): static
    {
        $this->formValue('csvDetectTypes', $detect);

        return $this;
    }

    abstract protected function formValue(string $name, string|int|float|bool $value): void;
}
