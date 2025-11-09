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

namespace gordonmcvey\clayface\tests\unit;

use gordonmcvey\clayface\Mutator;
use gordonmcvey\clayface\tests\dto\TestDto;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TypeError;

class MutatorTest extends TestCase
{
    #[Test]
    #[DataProvider('provideMutatableObjects')]
    public function itMutatesAccessibleProperties(TestDto $original, array $mutations, string $finalState): void
    {
        $mutant = new class ($original) extends Mutator {};

        foreach ($mutations as $mutation) {
            $fieldName = $mutation["fieldName"];
            $fieldValue = $mutation["fieldValue"];
            $expected = $mutation["expectation"];

            $mutant->$fieldName = $fieldValue;
            $this->assertSame($expected, $mutant->$fieldName);
        }

        $this->assertJsonStringEqualsJsonString($finalState, json_encode($mutant));
    }

    public static function provideMutatableObjects(): \Iterator
    {
        yield "Mutate a single property" => [
            "original" => new TestDto(123, 123.45, "Hello", true, []),
            "mutations" => [
                [
                    "fieldName"   => "integerProperty",
                    "fieldValue"  => 321,
                    "expectation" => 321,
                ],
            ],
            "finalState" => json_encode([
                "integerProperty" => 321,
                "floatProperty" => 123.45,
                "stringProperty" => "Hello",
                "boolProperty" => true,
                "arrayProperty" => [],
            ]),
        ];

        yield "Mutate the same property multiple times" => [
            "original" => new TestDto(123, 123.45, "Hello", true, []),
            "mutations" => [
                [
                    "fieldName"   => "integerProperty",
                    "fieldValue"  => 234,
                    "expectation" => 234,
                ],
                [
                    "fieldName"   => "integerProperty",
                    "fieldValue"  => 345,
                    "expectation" => 345,
                ],
                [
                    "fieldName"   => "integerProperty",
                    "fieldValue"  => 456,
                    "expectation" => 456,
                ],
                [
                    "fieldName"   => "integerProperty",
                    "fieldValue"  => 567,
                    "expectation" => 567,
                ],
                [
                    "fieldName"   => "integerProperty",
                    "fieldValue"  => 678,
                    "expectation" => 678,
                ],
                [
                    "fieldName"   => "integerProperty",
                    "fieldValue"  => 789,
                    "expectation" => 789,
                ],
            ],
            "finalState" => json_encode([
                "integerProperty" => 789,
                "floatProperty" => 123.45,
                "stringProperty" => "Hello",
                "boolProperty" => true,
                "arrayProperty" => [],
            ]),
        ];

        yield "Mutate multiple properties" => [
            "original" => new TestDto(123, 123.45, "Hello", true, []),
            "mutations" => [
                [
                    "fieldName"   => "integerProperty",
                    "fieldValue"  => 321,
                    "expectation" => 321,
                ],
                [
                    "fieldName"   => "floatProperty",
                    "fieldValue"  => 543.21,
                    "expectation" => 543.21,
                ],
                [
                    "fieldName"   => "stringProperty",
                    "fieldValue"  => "Goodbye",
                    "expectation" => "Goodbye",
                ],
                [
                    "fieldName"   => "boolProperty",
                    "fieldValue"  => false,
                    "expectation" => false,
                ],
                [
                    "fieldName"   => "arrayProperty",
                    "fieldValue"  => [1, 2, 3, 4, 5],
                    "expectation" => [1, 2, 3, 4, 5],
                ],
            ],
            "finalState" => json_encode([
                "integerProperty" => 321,
                "floatProperty" => 543.21,
                "stringProperty" => "Goodbye",
                "boolProperty" => false,
                "arrayProperty" => [1, 2, 3, 4, 5],
            ]),
        ];
    }

    #[Test]
    public function itDoesntMutateProtectedProperties(): void
    {
        $original = new TestDto(123, 123.45, "Hello", true, []);
        $mutant = new class ($original) extends Mutator {};

        $this->expectException(TypeError::class);
        $mutant->protectedProperty = "U can't touch this";
    }

    #[Test]
    public function itDoesntMutatePrivateProperties(): void
    {
        $original = new TestDto(123, 123.45, "Hello", true, []);
        $mutant = new class ($original) extends Mutator {};

        $this->expectException(TypeError::class);
        $mutant->privateProperty = "U can't touch this";
    }

    #[Test]
    public function itDoesntCreateNonExistentProperties(): void
    {
        $original = new TestDto(123, 123.45, "Hello", true, []);
        $mutant = new class ($original) extends Mutator {};

        $this->expectException(TypeError::class);
        $mutant->fooBar = "foo bar";
    }

    #[Test]
    public function itDoesntFetchProtectedProperties(): void
    {
        $original = new TestDto(123, 123.45, "Hello", true, []);
        $mutant = new class ($original) extends Mutator {};

        $this->expectException(TypeError::class);
        $mutant->protectedProperty;
    }

    #[Test]
    public function itDoesntFetchPrivateProperties(): void
    {
        $original = new TestDto(123, 123.45, "Hello", true, []);
        $mutant = new class ($original) extends Mutator {};

        $this->expectException(TypeError::class);
        $mutant->privateProperty;
    }

    #[Test]
    public function itDoesntFetchNonExistentProperties(): void
    {
        $original = new TestDto(123, 123.45, "Hello", true, []);
        $mutant = new class ($original) extends Mutator {};

        $this->expectException(TypeError::class);
        $mutant->fooBar;
    }

    #[Test]
    public function itReportsMutation(): void
    {
        $original = new TestDto(123, 123.45, "Hello", true, []);
        $mutant = new class ($original) extends Mutator {};

        $this->assertFalse($mutant->isMutated());
        $mutant->stringProperty = "Goodbye";
        $this->assertTrue($mutant->isMutated());
    }

    #[Test]
    public function itCanBeReset(): void
    {
        $original = new TestDto(123, 123.45, "Hello", true, []);
        $mutant = new class ($original) extends Mutator {};

        $mutant->stringProperty = "Goodbye";
        $this->assertTrue($mutant->isMutated());
        $this->assertSame("Goodbye", $mutant->stringProperty);

        $mutant->reset();
        $this->assertFalse($mutant->isMutated());
        $this->assertSame("Hello", $mutant->stringProperty);
    }
}
