<?php

namespace Magazine\Spike;

/** A constant that is removed. */
const REMOVED_CONST = 1;

/** A constant whose value changes. */
const CHANGED_CONST = 80;

/**
 * A function that is removed.
 *
 * @return void
 */
function removedFn()
{
}

/**
 * A function that is renamed.
 *
 * @return void
 */
function oldFnName()
{
}

/**
 * Parameter type changes.
 *
 * @param int $a The value.
 *
 * @return int
 */
function retypedParamFn(int $a): int
{
    return $a;
}

/**
 * Gains a required parameter.
 *
 * @param int $a The value.
 *
 * @return int
 */
function addedParamFn(int $a): int
{
    return $a;
}

/**
 * Loses a parameter.
 *
 * @param int $a First.
 * @param int $b Second.
 *
 * @return int
 */
function removedParamFn(int $a, int $b): int
{
    return $a + $b;
}

/**
 * Parameters are reordered.
 *
 * @param int    $a First.
 * @param string $b Second.
 *
 * @return void
 */
function reorderedParamFn(int $a, string $b): void
{
}

/**
 * A parameter is renamed.
 *
 * @param int $count The count.
 *
 * @return void
 */
function renamedParamFn(int $count): void
{
}

/**
 * An optional parameter becomes required.
 *
 * @param int $a First.
 * @param int $b Second.
 *
 * @return int
 */
function optionalToRequiredFn(int $a, int $b = 1): int
{
    return $a + $b;
}

/**
 * The default value changes.
 *
 * @param int $a The value.
 *
 * @return int
 */
function defaultChangedFn(int $a = 1): int
{
    return $a;
}

/**
 * A variadic becomes an array.
 *
 * @param int ...$nums The numbers.
 *
 * @return int
 */
function variadicRemovedFn(int ...$nums): int
{
    return count($nums);
}

/**
 * A by-reference parameter becomes by value.
 *
 * @param array<int> $arr The array.
 *
 * @return void
 */
function byRefRemovedFn(array &$arr): void
{
}

/**
 * The return type changes.
 *
 * @return int
 */
function retypedReturnFn(): int
{
    return 1;
}

/**
 * The return type becomes nullable.
 *
 * @return int
 */
function nullableReturnFn(): int
{
    return 1;
}

/**
 * A nullable parameter becomes non-nullable.
 *
 * @param int|null $a The value.
 *
 * @return void
 */
function nullableParamNarrowFn(?int $a): void
{
}

/**
 * A union parameter is narrowed.
 *
 * @param int|string $a The value.
 *
 * @return void
 */
function unionNarrowFn(int|string $a): void
{
}

/**
 * The thrown exception changes.
 *
 * @return void
 *
 * @throws \RuntimeException When it fails.
 */
function throwsChangedFn(): void
{
}

/**
 * Gains a throws tag.
 *
 * @return void
 */
function throwsAddedFn(): void
{
}

/**
 * Only the doc comment changes, now with more words.
 *
 * @return void
 */
function docOnlyFn(): void
{
}

/**
 * Gains an optional parameter.
 *
 * @param int $a The value.
 *
 * @return int
 */
function addedOptionalFn(int $a, int $b = 0): int
{
    return $a;
}

/**
 * A required parameter becomes optional.
 *
 * @param int $a First.
 * @param int $b Second.
 *
 * @return int
 */
function requiredToOptionalFn(int $a, int $b = 0): int
{
    return $a + $b;
}

/**
 * A parameter type is widened.
 *
 * @param int|string $a The value.
 *
 * @return void
 */
function widenedParamFn(int|string $a): void
{
}

/**
 * A parameter becomes nullable.
 *
 * @param int|null $a The value.
 *
 * @return void
 */
function nullableParamWidenFn(?int $a): void
{
}

/**
 * The return type is narrowed.
 *
 * @return int
 */
function narrowedReturnFn(): int
{
    return null;
}

/**
 * Gets deprecated.
 *
 * @return void
 *
 * @deprecated Use something else.
 */
function deprecatedFn(): void
{
}

/**
 * A new function.
 *
 * @return void
 */
function newlyAddedFn(): void
{
}
