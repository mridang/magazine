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
 * @param string $a The value.
 *
 * @return int
 */
function retypedParamFn(string $a): int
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
function addedParamFn(int $a, int $extra): int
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
function removedParamFn(int $a): int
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
function reorderedParamFn(string $b, int $a): void
{
}

/**
 * A parameter is renamed.
 *
 * @param int $count The count.
 *
 * @return void
 */
function renamedParamFn(int $total): void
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
function optionalToRequiredFn(int $a, int $b): int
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
function defaultChangedFn(int $a = 2): int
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
function variadicRemovedFn(array $nums): int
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
function byRefRemovedFn(array $arr): void
{
}

/**
 * The return type changes.
 *
 * @return string
 */
function retypedReturnFn(): string
{
    return 1;
}

/**
 * The return type becomes nullable.
 *
 * @return int|null
 */
function nullableReturnFn(): ?int
{
    return 1;
}

/**
 * A nullable parameter becomes non-nullable.
 *
 * @param int $a The value.
 *
 * @return void
 */
function nullableParamNarrowFn(int $a): void
{
}

/**
 * A union parameter is narrowed.
 *
 * @param int $a The value.
 *
 * @return void
 */
function unionNarrowFn(int $a): void
{
}

/**
 * The thrown exception changes.
 *
 * @return void
 *
 * @throws \LogicException When it fails.
 */
function throwsChangedFn(): void
{
}

/**
 * Gains a throws tag.
 *
 * @return void
 *
 * @throws \RuntimeException When it fails.
 */
function throwsAddedFn(): void
{
}

/**
 * Only the doc comment changes.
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
function addedOptionalFn(int $a): int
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
function requiredToOptionalFn(int $a, int $b): int
{
    return $a + $b;
}

/**
 * A parameter type is widened.
 *
 * @param int $a The value.
 *
 * @return void
 */
function widenedParamFn(int $a): void
{
}

/**
 * A parameter becomes nullable.
 *
 * @param int $a The value.
 *
 * @return void
 */
function nullableParamWidenFn(int $a): void
{
}

/**
 * The return type is narrowed.
 *
 * @return int|null
 */
function narrowedReturnFn(): ?int
{
    return null;
}

/**
 * Gets deprecated.
 *
 * @return void
 */
function deprecatedFn(): void
{
}
