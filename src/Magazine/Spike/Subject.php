<?php

namespace Magazine\Spike;

/**
 * Members of one class, each changed in a different way.
 */
class Subject
{
    /** A constant that is removed. */
    public const REMOVED_CLASS_CONST = 1;

    /** A constant whose value changes. */
    public const CHANGED_CLASS_CONST = 80;

    /** A constant that becomes private. */
    public const HIDDEN_CLASS_CONST = 2;

    /** A constant that becomes final. */
    public const FINAL_CLASS_CONST = 3;

    /** A property that is removed. */
    public $removedProp;

    /** A static property that is removed. */
    public static $removedStaticProp;

    /** @var int A property whose type changes. */
    public int $retypedProp = 0;

    /** @var int A property that becomes protected. */
    public int $hiddenProp = 0;

    /** @var int A property that becomes private. */
    public int $privatizedProp = 0;

    /** @var int A property whose default changes. */
    public int $defaultProp = 1;

    /** @var int A property that becomes readonly. */
    public int $readonlyProp = 0;

    /** @var int A static property that becomes an instance property. */
    public static int $staticToInstanceProp = 0;

    /** @var int A property that becomes static. */
    public int $instanceToStaticProp = 0;

    /** @var int A property that loses readonly. */
    public int $mutableProp;

    /** @var int A protected property that becomes public. */
    public int $exposedProp = 0;

    /**
     * Builds it.
     *
     * @param int $a The value.
     */
    public function __construct(int $a = 0)
    {
        $this->mutableProp = $a;
    }

    /**
     * A method that is removed.
     *
     * @return void
     */
    public function removedMethod(): void
    {
    }

    /**
     * A static method that is removed.
     *
     * @return void
     */
    public static function removedStaticMethod(): void
    {
    }

    /**
     * A method that is renamed.
     *
     * @return void
     */
    public function oldMethodName(): void
    {
    }

    /**
     * A method that becomes protected.
     *
     * @return void
     */
    public function hiddenMethod(): void
    {
    }

    /**
     * A method that becomes private.
     *
     * @return void
     */
    protected function protectedToPrivateMethod(): void
    {
    }

    /**
     * A protected method that becomes public.
     *
     * @return void
     */
    public function exposedMethod(): void
    {
    }

    /**
     * A static method that becomes an instance method.
     *
     * @return void
     */
    public static function staticToInstanceMethod(): void
    {
    }

    /**
     * An instance method that becomes static.
     *
     * @return void
     */
    public function instanceToStaticMethod(): void
    {
    }

    /**
     * A method that becomes final.
     *
     * @return void
     */
    public function finalizedMethod(): void
    {
    }

    /**
     * A final method that stops being final.
     *
     * @return void
     */
    public function unfinalizedMethod(): void
    {
    }

    /**
     * The parameter type changes.
     *
     * @param int $n The value.
     *
     * @return int
     */
    public function retypedParam(int $n): int
    {
        return $n;
    }

    /**
     * Gains a required parameter.
     *
     * @return void
     */
    public function addedParam(): void
    {
    }

    /**
     * Loses a parameter.
     *
     * @param int $a First.
     * @param int $b Second.
     *
     * @return int
     */
    public function removedParam(int $a, int $b): int
    {
        return $a + $b;
    }

    /**
     * The return type changes.
     *
     * @return int
     */
    public function retypedReturn(): int
    {
        return 1;
    }

    /**
     * A parameter is renamed.
     *
     * @param int $size The size.
     *
     * @return void
     */
    public function renamedParam(int $size): void
    {
    }

    /**
     * The default value changes.
     *
     * @param string $mode The mode.
     *
     * @return void
     */
    public function defaultChangedParam(string $mode = 'a'): void
    {
    }

    /**
     * The thrown exception is added.
     *
     * @return void
     */
    public function throwsAdded(): void
    {
    }

    /**
     * A by-reference parameter is added.
     *
     * @param array<int> $arr The array.
     *
     * @return void
     */
    public function byRefAdded(array $arr): void
    {
    }

    /**
     * Gains an optional parameter.
     *
     * @return void
     */
    public function addedOptionalParam(int $x = 0): void
    {
    }

    /**
     * Only the doc comment changes.
     *
     * @return void
     */
    public function newCMethod(): int
    {
        return 1;
    }

    /** A constant that is new. */
    public const NEW_C_CONST = 9;

    /** @var int A property that is new. */
    public int $newCProp = 0;

    public function docOnlyMethod(): void
    {
    }
}
