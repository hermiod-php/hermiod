<?php

declare(strict_types=1);

namespace Hermiod\Tests\Scenarios;

use Hermiod\Converter;
use Hermiod\ConverterInterface;
use PHPUnit\Framework\TestCase;

abstract class AbstractScenarioTestCase extends TestCase
{
    /**
     * @param class-string $class
     */
    protected function assertScenarioMatchesFixtures(string $class, ?ConverterInterface $converter = null): void
    {
        $converter ??= Converter::create();

        $fixture = $this->getInputFixture();
        $object = \json_decode($fixture);

        foreach ([$fixture, $object] as $input) {
            $result = $converter->tryToClass(
                $class,
                $input,
            );

            $this->assertOutputMatchesFixture(
                \json_encode(
                    $result->isValid()
                        ? $converter->toJson($result->getInstance())
                        : $result->getErrors()
                ),
                message: \sprintf("Failed when using decoded %s input\n", \get_debug_type($input)),
            );
        }
    }

    protected function assertOutputMatchesFixture(
        string $output,
        string $fixture = 'output.json',
        string $message = '',
    ): void
    {
        $file = self::getCurrentDirectory() . \DIRECTORY_SEPARATOR . $fixture;

        if (!\file_exists($file)) {
            $this->fail(
                \sprintf('Output fixture file %s does not exist', $file)
            );
        }

        $this->assertJsonStringEqualsJsonFile(
            $file,
            $output,
            $message,
        );
    }

    protected function getInputFixture(string $fixture = 'input.json'): string
    {
        $file = self::getCurrentDirectory() . \DIRECTORY_SEPARATOR . $fixture;

        if (!\file_exists($file)) {
            $this->fail(
                \sprintf('Input fixture file %s does not exist', $file)
            );
        }

        return \file_get_contents($file);
    }

    protected static function getCurrentDirectory(): string
    {
        $reflection = new \ReflectionClass(static::class);

        return \dirname($reflection->getFileName());
    }
}
