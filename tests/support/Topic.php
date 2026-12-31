<?php

declare(strict_types=1);

namespace uiawesome\html\field\tests\support;

use uiawesome\model\attribute\Label;

/**
 * Choice of the fixtures.
 */
enum Topic: string
{
    case NEWS = 'news';
    #[Label('Offers & <deals>')]
    case OFFERS = 'offers';
}
