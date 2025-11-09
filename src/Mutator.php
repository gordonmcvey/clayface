<?php

/**
 * Copyright © 2025 Gordon McVey
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 * http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */

declare(strict_types=1);

namespace gordonmcvey\clayface;

use TypeError;

abstract class Mutator implements \JsonSerializable
{
    /**
     * @var array<string, mixed>
     */
    private array $mutations = [];

    public function __construct(private readonly object $subject)
    {
    }

    public function getOriginal(): object
    {
        return $this->subject;
    }

    public function isMutated(): bool
    {
        return !empty($this->mutations);
    }

    public function reset(): self
    {
        $this->mutations = [];
        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return array_merge(get_object_vars($this->subject), $this->mutations);
    }

    public function __get(string $name): mixed
    {
        if (!isset($this->subject->$name)) {
            // @todo Accessing dynamic properties triggers an Error, not a TypeError
            throw new TypeError(sprintf(
                "Field '%s' doesn't exist or is not accessible in mutation subject class '%s'",
                $name,
                $this->subject::class,
            ));
        }

        return $this->mutations[$name] ?? $this->subject->$name;
    }

    public function __set(string $name, mixed $value): void
    {
        if (!isset($this->subject->$name)) {
            // @todo Accessing dynamic properties triggers an Error, not a TypeError
            throw new TypeError(sprintf(
                "Field '%s' doesn't exist or is not accessible in mutation subject class '%s'",
                $name,
                $this->subject::class,
            ));
        }

        $this->mutations[$name] = $value;
    }
}
