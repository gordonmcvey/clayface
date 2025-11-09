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

namespace gordonmcvey\clayface\example;

use gordonmcvey\clayface\Mutator;

/**
 * @property string $foo
 * @property string $bar
 * @property int $baz
 * @property bool $quux
 * @method MyDTO getOriginal()
 */
final class MyDTOMutant extends Mutator
{
    public function __construct(MyDTO $subject)
    {
        parent::__construct($subject);
    }
}
