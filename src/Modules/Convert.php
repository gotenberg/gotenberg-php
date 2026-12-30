<?php

declare(strict_types=1);

namespace Gotenberg\Modules;

use Gotenberg\EmailAttachments;
use Gotenberg\MultipartFormDataModule;
use Gotenberg\Pages;
use Gotenberg\PaperSize;
use Gotenberg\StagesModule;
use Gotenberg\Stream;
use Psr\Http\Message\RequestInterface;

use function array_values;
use function json_encode;

use const JSON_THROW_ON_ERROR;

/**
 * Converts without Chromium or LibreOffice. An option for one kind of input
 * says so; Gotenberg answers 400 when the request has no such input.
 */
class Convert
{
    use DocumentModule;
    use MultipartFormDataModule;
    use StagesModule;

    /**
     * Sets the paper size of every page. Without it, a document keeps its own page
     * size, and a page follows its CSS.
     */
    public function paperSize(PaperSize $size): static
    {
        $this->formValue('paperSize', $size->value);

        return $this;
    }

    /**
     * Overrides the paper width and height, using various units such as 72pt,
     * 96px, 1in, 25.4mm, 2.54cm, or 6pc. The default unit is inches when not
     * specified.
     */
    public function paperDimensions(float|string $width, float|string $height): static
    {
        $this->formValue('paperWidth', $width);
        $this->formValue('paperHeight', $height);

        return $this;
    }

    /**
     * Turns every page to landscape. With paperSize() and false, turns every page
     * to portrait. Without it, each page keeps its orientation.
     */
    public function landscape(bool $landscape = true): static
    {
        $this->formValue('landscape', $landscape);

        return $this;
    }

    /**
     * Sets the pages to keep, in the order you list them: "1-3,8", "!2", or a
     * Pages keyword.
     */
    public function pages(string|Pages $pages): static
    {
        $this->formValue('pages', $pages instanceof Pages ? $pages->value : $pages);

        return $this;
    }

    /**
     * Puts each sheet of a spreadsheet, or the whole text document, email or page,
     * on one page, as tall as its content.
     */
    public function singlePage(): static
    {
        $this->formValue('singlePage', true);

        return $this;
    }

    /**
     * Specifies whether the PDF gets bookmarks from the headings, the sheets or the
     * slides.
     */
    public function bookmarks(bool $export = true): static
    {
        $this->formValue('bookmarks', $export);

        return $this;
    }

    /**
     * Sets the language of a document that names none, such as en or pt-BR.
     */
    public function language(string $language): static
    {
        $this->formValue('language', $language);

        return $this;
    }

    /**
     * Fails the conversion with a 409 when the document uses fonts the server
     * lacks. Without it, Gotenberg converts with replacement fonts, and the
     * Gotenberg-Warnings header says so.
     */
    public function failOnMissingFonts(bool $fail = true): static
    {
        $this->formValue('failOnMissingFonts', $fail);

        return $this;
    }

    /**
     * Fails the conversion with a 422 rather than reduce a picture, or simplify a
     * drawing, past a limit. Without it, the Gotenberg-Warnings header says so.
     */
    public function failOnLimitReached(bool $fail = true): static
    {
        $this->formValue('failOnLimitReached', $fail);

        return $this;
    }

    /**
     * Documents: sets the password that opens them.
     */
    public function password(string $password): static
    {
        $this->formValue('password', $password);

        return $this;
    }

    /**
     * Documents: formats the dates, numbers and currencies that follow the reader's
     * locale, with a BCP 47 language tag such as de-DE. It also picks the paper of
     * a document that names no size.
     */
    public function locale(string $locale): static
    {
        $this->formValue('locale', $locale);

        return $this;
    }

    /**
     * Documents: specifies whether form controls become PDF form fields, or only
     * print.
     */
    public function exportFormFields(bool $export = true): static
    {
        $this->formValue('exportFormFields', $export);

        return $this;
    }

    /**
     * Text documents: shows the tracked changes marked up. Without it, they print as
     * if they were accepted.
     */
    public function showTrackedChanges(bool $show = true): static
    {
        $this->formValue('showTrackedChanges', $show);

        return $this;
    }

    /**
     * Text documents: specifies whether the tables of contents are updated before
     * the conversion.
     */
    public function updateIndexes(bool $update = true): static
    {
        $this->formValue('updateIndexes', $update);

        return $this;
    }

    /**
     * Text documents: leaves out the blank pages Word adds so that a section starts
     * on an odd or an even page.
     */
    public function skipEmptyPages(): static
    {
        $this->formValue('skipEmptyPages', true);

        return $this;
    }

    /**
     * Documents: exports the comments as PDF annotations.
     */
    public function exportNotes(): static
    {
        $this->formValue('exportNotes', true);

        return $this;
    }

    /**
     * Text documents: prints the comments in the margin.
     */
    public function exportNotesInMargin(): static
    {
        $this->formValue('exportNotesInMargin', true);

        return $this;
    }

    /**
     * Presentations: prints the hidden slides too.
     */
    public function exportHiddenSlides(): static
    {
        $this->formValue('exportHiddenSlides', true);

        return $this;
    }

    /**
     * Presentations: adds the pages of speaker notes after the slides.
     */
    public function exportNotesPages(): static
    {
        $this->formValue('exportNotesPages', true);

        return $this;
    }

    /**
     * Presentations: prints only the pages of speaker notes.
     */
    public function exportOnlyNotesPages(): static
    {
        $this->formValue('exportOnlyNotesPages', true);

        return $this;
    }

    /**
     * Presentations: prints handouts of 1, 2, 3, 4, 6 or 9 slides per page.
     */
    public function slidesPerPage(int $slides): static
    {
        $this->formValue('slidesPerPage', $slides);

        return $this;
    }

    /**
     * Emails: attaches the attached files to the PDF, only lists them, or merges
     * their pages after the email. A file Gotenberg can't merge stays attached, and
     * the Gotenberg-Warnings header says so.
     */
    public function emailAttachments(EmailAttachments $attachments): static
    {
        $this->formValue('emailAttachments', $attachments->value);

        return $this;
    }

    /**
     * HTML and Markdown: prefers the page size CSS defines over the paper size.
     */
    public function preferCssPageSize(): static
    {
        $this->formValue('preferCssPageSize', true);

        return $this;
    }

    /**
     * HTML and Markdown: scales the rendering, from 0.1 to 2.
     */
    public function scale(float $scale): static
    {
        $this->formValue('scale', $scale);

        return $this;
    }

    /**
     * HTML and Markdown: prints the background of the page.
     */
    public function printBackground(): static
    {
        $this->formValue('printBackground', true);

        return $this;
    }

    /**
     * HTML and Markdown: emulates the media type "print", the default.
     */
    public function emulatePrintMediaType(): static
    {
        $this->formValue('emulatedMediaType', 'print');

        return $this;
    }

    /**
     * HTML and Markdown: emulates the media type "screen".
     */
    public function emulateScreenMediaType(): static
    {
        $this->formValue('emulatedMediaType', 'screen');

        return $this;
    }

    /**
     * HTML and Markdown: overrides CSS media features, such as
     * ['prefers-color-scheme' => 'dark'].
     *
     * @param array<string,string> $features
     */
    public function emulatedMediaFeatures(array $features): static
    {
        $this->formValue('emulatedMediaFeatures', json_encode($features, JSON_THROW_ON_ERROR));

        return $this;
    }

    /**
     * HTML and Markdown: adds a header to each page.
     *
     * Note: it automatically sets the filename to "header.html", as required by
     * Gotenberg.
     */
    public function header(Stream $header): static
    {
        $this->formFile($header, filename: 'header.html');

        return $this;
    }

    /**
     * HTML and Markdown: adds a footer to each page.
     *
     * Note: it automatically sets the filename to "footer.html", as required by
     * Gotenberg.
     */
    public function footer(Stream $footer): static
    {
        $this->formFile($footer, filename: 'footer.html');

        return $this;
    }

    /**
     * HTML and Markdown: sets the pages the header prints on, in the syntax of
     * pages().
     */
    public function headerPages(string|Pages $pages): static
    {
        $this->formValue('headerPages', $pages instanceof Pages ? $pages->value : $pages);

        return $this;
    }

    /**
     * HTML and Markdown: sets the pages the footer prints on, in the syntax of
     * pages().
     */
    public function footerPages(string|Pages $pages): static
    {
        $this->formValue('footerPages', $pages instanceof Pages ? $pages->value : $pages);

        return $this;
    }

    /**
     * HTML and Markdown: sets the number of the first page.
     */
    public function firstPageNumber(int $number): static
    {
        $this->formValue('firstPageNumber', $number);

        return $this;
    }

    /**
     * HTML and Markdown: fails the conversion with a 409 when a resource of the page
     * does not load.
     */
    public function failOnResourceLoadingFailed(): static
    {
        $this->formValue('failOnResourceLoadingFailed', true);

        return $this;
    }

    /**
     * HTML and Markdown: sets the cookies to send when loading the resources.
     */
    public function cookies(ChromiumCookie ...$cookies): static
    {
        $this->formValue('cookies', json_encode(array_values($cookies), JSON_THROW_ON_ERROR));

        return $this;
    }

    /**
     * HTML and Markdown: sets extra HTTP headers to send when loading the resources.
     *
     * @param array<string,string> $headers
     */
    public function extraHttpHeaders(array $headers): static
    {
        $this->formValue('extraHttpHeaders', json_encode($headers, JSON_THROW_ON_ERROR));

        return $this;
    }

    /**
     * HTML and Markdown: overrides the 'User-Agent' HTTP header.
     */
    public function userAgent(string $userAgent): static
    {
        $this->formValue('userAgent', $userAgent);

        return $this;
    }

    /**
     * HTML and Markdown: sets the additional files, like images, fonts, stylesheets,
     * and so on.
     */
    public function assets(Stream ...$assets): static
    {
        foreach ($assets as $asset) {
            $this->formFile($asset);
        }

        return $this;
    }

    /**
     * Converts Word, Excel, PowerPoint, OpenDocument, RTF, CSV, text and picture
     * files, emails (.eml, .msg) and EPUB books. The files attached to an email are
     * attached to its PDF. Gotenberg returns one PDF per document, in a ZIP archive
     * when there are several, unless a merge stage joins them in the order of the
     * arguments.
     */
    public function documents(Stream ...$files): RequestInterface
    {
        $this->inputFiles(...$files);
        $this->endpoint = '/forms/convert';

        return $this->request();
    }

    /**
     * Converts an HTML document. JavaScript does not run: use the chromium module
     * for a page that needs it.
     *
     * Note: it automatically sets the index filename to "index.html", as
     * required by Gotenberg. Pass null when an archive or downloadFrom
     * provides it.
     */
    public function html(Stream|null $index): RequestInterface
    {
        if ($index !== null) {
            $this->formFile($index, filename: 'index.html');
        }

        $this->endpoint = '/forms/convert/html';

        return $this->request();
    }

    /**
     * Converts one or more markdown files. The index is an optional template.
     *
     * Note: it automatically sets the index filename to "index.html", as
     * required by Gotenberg.
     */
    public function markdown(Stream|null $index, Stream ...$markdowns): RequestInterface
    {
        if ($index !== null) {
            $this->formFile($index, filename: 'index.html');
        }

        foreach ($markdowns as $markdown) {
            $this->formFile($markdown);
        }

        $this->endpoint = '/forms/convert/markdown';

        return $this->request();
    }
}
