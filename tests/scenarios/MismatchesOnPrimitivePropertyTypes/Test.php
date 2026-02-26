<?php

declare(strict_types=1);

namespace Hermiod\Tests\Scenarios\MismatchesOnPrimitivePropertyTypes;

use Hermiod\Tests\Scenarios\AbstractScenarioTestCase;
use PHPUnit\Framework\Attributes\TestDox;

#[TestDox('Scenario with mismatches on primitive property types')]
final class Test extends AbstractScenarioTestCase
{
    #[TestDox('Assert that errors are generated for JSON type mismatches on primitive property types')]
    public function testScenario(): void
    {
        $this->assertScenarioMatchesFixtures(Scenario::class);
    }
}
