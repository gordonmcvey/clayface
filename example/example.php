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

use gordonmcvey\clayface\example\MyDTO;
use gordonmcvey\clayface\example\MyDTOMutant;

require_once "../vendor/autoload.php";

function handleMyDTO(MyDTO|MyDTOMutant $dto): void
{
    echo json_encode($dto, JSON_PRETTY_PRINT) . PHP_EOL;
}

$original = new MyDTO("Hello", "World", 123, true, "", "");
$mutant = new MyDTOMutant($original);

var_dump($mutant->getOriginal() === $original);
var_dump($mutant->isMutated());
handleMyDTO($original);
handleMyDTO($mutant);

$mutant->foo = "Yo";
$mutant->bar = "Planet";
$mutant->baz = 321;
$mutant->quux = false;
var_dump($mutant->isMutated());
handleMyDTO($original);
handleMyDTO($mutant);

$mutant->reset();
var_dump($mutant->isMutated());
handleMyDTO($original);
handleMyDTO($mutant);

// Trying to set a value on a property that's protected in the original object
try {
    $mutant->farble = "Joe Bloggs";
} catch (TypeError $e) {
    echo $e->getMessage() . PHP_EOL;
}

// Trying to read a property that's protected in the original object
try {
    echo $mutant->farble;
} catch (TypeError $e) {
    echo $e->getMessage() . PHP_EOL;
}

// Trying to set a value on a property that's private in the original object
try {
    $mutant->warble = "Joe Bloggs";
} catch (TypeError $e) {
    echo $e->getMessage() . PHP_EOL;
}

// Trying to read a property that's private in the original object
try {
    echo $mutant->warble;
} catch (TypeError $e) {
    echo $e->getMessage() . PHP_EOL;
}

// Trying to set a value on a property that doesn't exist in the original object
try {
    $mutant->wibble = "Matt Hagen";
} catch (TypeError $e) {
    echo $e->getMessage() . PHP_EOL;
}

// Trying to set a value on a property that doesn't exist in the original object
try {
    echo $mutant->wibble;
} catch (TypeError $e) {
    echo $e->getMessage() . PHP_EOL;
}
