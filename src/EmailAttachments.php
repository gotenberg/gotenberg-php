<?php

declare(strict_types=1);

namespace Gotenberg;

/**
 * What happens to the attached files of an email. The first page lists them
 * each time.
 */
enum EmailAttachments: string
{
    /** Attaches the files to the PDF, the default. */
    case Embedded = 'embedded';

    /** Leaves the files out of the PDF. */
    case Listed = 'listed';

    /** Converts the files and adds their pages after the email. */
    case Merged = 'merged';
}
