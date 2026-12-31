<?php

declare(strict_types=1);

namespace uiawesome\html\field\tests;

use Closure;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use uiawesome\html\field\Field;
use uiawesome\html\field\tests\provider\OrderProvider;

use function array_reverse;
use function array_shift;
use function count;

/**
 * Unit tests for the setters of {@see Field}, whose result does not depend on the order of the calls.
 *
 * {@see OrderProvider} for test case data providers.
 */
#[Group('field')]
final class OrderTest extends TestCase
{
    /**
     * @param list<Closure(Field): Field> $setters
     */
    #[DataProviderExternal(OrderProvider::class, 'fields')]
    public function testSettersGiveSameMarkupInAnyOrder(array $setters, string $expected): void
    {
        foreach ([$setters, array_reverse($setters)] as $order) {
            for ($i = count($order); $i > 0; $i--) {
                $field = Field::tag();

                foreach ($order as $setter) {
                    $field = $setter($field);
                }

                self::assertSame($expected, $field->render(), 'Order of the calls must not matter.');

                $order[] = array_shift($order);
            }
        }
    }
}
