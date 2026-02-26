<?php

declare(strict_types=1);

namespace Hermiod\Tests\Scenarios\MismatchesOnPrimitivePropertyTypes;

final readonly class Scenario
{
    private \DateTimeInterface $birthDate;

    protected int $count;

    public string $name;

    private array $awards;

    public float $surCharge;

    private bool $isActive;

    public mixed $meta;

    public function __construct(
        protected object $customProperties,
    ) {}
}
