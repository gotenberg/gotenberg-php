<?php

declare(strict_types=1);

namespace Gotenberg\Test\Modules;

use Closure;
use Gotenberg\EmailAttachments;
use Gotenberg\Gotenberg;
use Gotenberg\Modules\ChromiumCookie;
use Gotenberg\Pages;
use Gotenberg\PaperSize;
use Gotenberg\Stage;
use Gotenberg\Stream;
use Gotenberg\Test\Helpers\Dummies\DummyIndex;
use Gotenberg\Test\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Psr\Http\Message\RequestInterface;

final class ConvertTest extends TestCase
{
    /**
     * @param Closure(): RequestInterface                                   $build
     * @param list<array{0: string, 1: string}>                             $values
     * @param list<array{0: string, 1: string, 2: string, 3?: string|null}> $files
     */
    #[Test]
    #[DataProvider('provideRequestData')]
    public function it_creates_a_valid_request(Closure $build, string $endpoint, array $values, array $files = []): void
    {
        $this->assertRequest($build(), $endpoint, $values, $files);
    }

    /** @return iterable<string, array{0: Closure(): RequestInterface, 1: string, 2: list<array{0: string, 1: string}>, 3?: list<array{0: string, 1: string, 2: string, 3?: string|null}>}> */
    public static function provideRequestData(): iterable
    {
        yield 'documents with every option' => [
            (static fn (): RequestInterface => Gotenberg::convert('https://my.url')
                ->paperSize(PaperSize::A4)
                ->paperDimensions('21cm', 11.7)
                ->landscape(false)
                ->pages('1-3,8')
                ->singlePage()
                ->bookmarks(false)
                ->language('en')
                ->failOnMissingFonts()
                ->failOnLimitReached()
                ->password('my_password')
                ->locale('de-DE')
                ->exportFormFields(false)
                ->showTrackedChanges()
                ->updateIndexes(false)
                ->skipEmptyPages()
                ->exportNotes()
                ->exportNotesInMargin()
                ->exportHiddenSlides()
                ->exportNotesPages()
                ->exportOnlyNotesPages()
                ->slidesPerPage(6)
                ->margins('2cm', 1, right: 0)
                ->sheets('Budget', 2)
                ->exportHiddenSheets()
                ->fitToPagesWide(1)
                ->fitToPagesTall(2)
                ->repeatRows(3)
                ->printGridlines()
                ->printHeadings(false)
                ->recalculate()
                ->csvSeparators(';|')
                ->csvDetectTypes(false)
                ->documents(Stream::string('my.docx', 'Word content'), Stream::string('my.xlsx', 'Excel content'))),
            '/forms/convert',
            [
                ['paperSize', 'A4'],
                ['paperWidth', '21cm'],
                ['paperHeight', '11.7'],
                ['landscape', 'false'],
                ['pages', '1-3,8'],
                ['singlePage', 'true'],
                ['bookmarks', 'false'],
                ['language', 'en'],
                ['failOnMissingFonts', 'true'],
                ['failOnLimitReached', 'true'],
                ['password', 'my_password'],
                ['locale', 'de-DE'],
                ['exportFormFields', 'false'],
                ['showTrackedChanges', 'true'],
                ['updateIndexes', 'false'],
                ['skipEmptyPages', 'true'],
                ['exportNotes', 'true'],
                ['exportNotesInMargin', 'true'],
                ['exportHiddenSlides', 'true'],
                ['exportNotesPages', 'true'],
                ['exportOnlyNotesPages', 'true'],
                ['slidesPerPage', '6'],
                ['marginTop', '2cm'],
                ['marginBottom', '1'],
                ['marginRight', '0'],
                ['sheets', '["Budget",2]'],
                ['exportHiddenSheets', 'true'],
                ['fitToPagesWide', '1'],
                ['fitToPagesTall', '2'],
                ['repeatRows', '3'],
                ['printGridlines', 'true'],
                ['printHeadings', 'false'],
                ['recalculate', 'true'],
                ['csvSeparators', ';|'],
                ['csvDetectTypes', 'false'],
            ],
            [
                ['files', 'my.docx', 'Word content'],
                ['files', 'my.xlsx', 'Excel content'],
            ],
        ];

        yield 'documents merged in the order of the arguments' => [
            (static fn (): RequestInterface => Gotenberg::convert('https://my.url')
                ->index(new DummyIndex())
                ->stages(Stage::merge())
                ->documents(Stream::string('z.docx', 'Word content'), Stream::string('a.xlsx', 'Excel content'))),
            '/forms/convert',
            [['stages', '[{"op":"merge"}]']],
            [
                ['files', '0_z.docx', 'Word content'],
                ['files', '1_a.xlsx', 'Excel content'],
            ],
        ];

        foreach (EmailAttachments::cases() as $attachments) {
            yield 'email with its attached files ' . $attachments->value => [
                (static fn (): RequestInterface => Gotenberg::convert('https://my.url')
                    ->emailAttachments($attachments)
                    ->documents(Stream::string('my.eml', 'Email content'))),
                '/forms/convert',
                [['emailAttachments', $attachments->value]],
                [['files', 'my.eml', 'Email content']],
            ];
        }

        yield 'html with every option' => [
            (static fn (): RequestInterface => Gotenberg::convert('https://my.url')
                ->pages(Pages::Odd)
                ->preferCssPageSize()
                ->scale(1.5)
                ->printBackground()
                ->emulateScreenMediaType()
                ->emulatedMediaFeatures(['prefers-color-scheme' => 'dark'])
                ->header(Stream::string('my_header.html', 'Header content'))
                ->footer(Stream::string('my_footer.html', 'Footer content'))
                ->headerPages('2-')
                ->footerPages(Pages::Last)
                ->firstPageNumber(5)
                ->failOnResourceLoadingFailed()
                ->cookies(new ChromiumCookie('yummy_cookie', 'choco', 'theyummycookie.com'))
                ->extraHttpHeaders(['My-Http-Header' => 'HTTP header content'])
                ->userAgent('Gotenberg')
                ->assets(Stream::string('my.jpg', 'Image content'))
                ->html(Stream::string('my.html', 'HTML content'))),
            '/forms/convert/html',
            [
                ['pages', 'odd'],
                ['preferCssPageSize', 'true'],
                ['scale', '1.5'],
                ['printBackground', 'true'],
                ['emulatedMediaType', 'screen'],
                ['emulatedMediaFeatures', '{"prefers-color-scheme":"dark"}'],
                ['headerPages', '2-'],
                ['footerPages', 'last'],
                ['firstPageNumber', '5'],
                ['failOnResourceLoadingFailed', 'true'],
                ['cookies', '[{"name":"yummy_cookie","value":"choco","domain":"theyummycookie.com"}]'],
                ['extraHttpHeaders', '{"My-Http-Header":"HTTP header content"}'],
                ['userAgent', 'Gotenberg'],
            ],
            [
                ['files', 'header.html', 'Header content', 'text/html'],
                ['files', 'footer.html', 'Footer content', 'text/html'],
                ['files', 'my.jpg', 'Image content', 'image/jpeg'],
                ['files', 'index.html', 'HTML content', 'text/html'],
            ],
        ];

        yield 'html from an archive' => [
            (static fn (): RequestInterface => Gotenberg::convert('https://my.url')
                ->archives(Stream::string('site.zip', 'Zip content'))
                ->html(null)),
            '/forms/convert/html',
            [],
            [['archives', 'site.zip', 'Zip content']],
        ];

        yield 'markdown without a template' => [
            (static fn (): RequestInterface => Gotenberg::convert('https://my.url')
                ->emulatePrintMediaType()
                ->headerPages(Pages::Even)
                ->footerPages('1')
                ->markdown(null, Stream::string('my.md', 'Markdown content'))),
            '/forms/convert/markdown',
            [['emulatedMediaType', 'print'], ['headerPages', 'even'], ['footerPages', '1']],
            [['files', 'my.md', 'Markdown content']],
        ];

        yield 'markdown with a template' => [
            (static fn (): RequestInterface => Gotenberg::convert('https://my.url')
                ->markdown(Stream::string('my.html', 'HTML content'), Stream::string('my.md', 'Markdown content'))),
            '/forms/convert/markdown',
            [],
            [
                ['files', 'index.html', 'HTML content', 'text/html'],
                ['files', 'my.md', 'Markdown content'],
            ],
        ];
    }
}
