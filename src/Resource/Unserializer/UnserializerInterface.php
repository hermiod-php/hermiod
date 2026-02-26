<?php

declare(strict_types=1);

namespace Hermiod\Resource\Unserializer;

use Hermiod\Result\ResultInterface;

/**
 * @template Type of object
 */
interface UnserializerInterface
{
    /**
     * @return ResultInterface<Type>
     *
     * @throws \Hermiod\Exception\Exception
     */
    public function unserialize(string|object $json): ResultInterface;
}