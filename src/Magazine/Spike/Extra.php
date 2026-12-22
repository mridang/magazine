<?php

namespace Magazine\Spike;

/** An interface with a constant and methods. */
interface Contract
{
    /** A constant whose value changes. */
    public const LEVEL = 1;

    /** A constant that is new. */
    public const LEVEL2 = 2;

    /**
     * A method whose parameter type changes.
     *
     * @param int $n The value.
     *
     * @return void
     */
    public function accept(int $n): void;

    /**
     * A method whose return type changes.
     *
     * @return int
     */
    public function produce(): int;
}

/** A class implementing an interface that it will stop implementing via an enum. */
enum Flag: string implements Contract
{
    /** On. */
    case On = 'on';

    /** @param int $n The value. @return void */
    public function accept(int $n): void
    {
    }

    /** @return int */
    public function produce(): int
    {
        return 1;
    }
}

/** A class whose members change in rarely tested ways. */
class Extra
{
    /** @var int[] An array property that becomes a string. */
    public array $items = [];

    /** @var int A static property whose type changes. */
    public static int $counter = 0;

    /** A constant that is a string and becomes an int. */
    public const LABEL = 'a';

    /**
     * Returns self.
     *
     * @return static
     */
    public function fluent(): static
    {
        return $this;
    }

    /**
     * Returns a value that may be null.
     *
     * @param string|null $name The name.
     *
     * @return void
     */
    public function nullableDefault(?string $name = null): void
    {
    }

    /**
     * A parameter that is optional with a default.
     *
     * @param array<string> $opts The options.
     *
     * @return void
     */
    public function arrayDefault(array $opts = []): void
    {
    }

    /**
     * Gets a new variadic.
     *
     * @param string $a The first.
     *
     * @return void
     */
    public function gainsVariadic(string $a, string ...$rest): void
    {
    }

    /**
     * Never returns.
     *
     * @return never
     */
    public function neverReturns(): never
    {
        throw new \LogicException();
    }

    /**
     * Returns void today.
     *
     * @return void
     */
    public function voidReturn(): void
    {
    }

    /**
     * Returns an iterable.
     *
     * @return iterable<int>
     */
    public function iterates(): iterable
    {
        return [];
    }

    /**
     * Docblock type only changes.
     *
     * @param int $a The value.
     *
     * @return int
     */
    public function docTypeOnly($a)
    {
        return $a;
    }

    /**
     * Native type only changes.
     *
     * @param mixed $a The value.
     *
     * @return mixed
     */
    public function nativeTypeOnly(int $a)
    {
        return $a;
    }

    /**
     * Static method returns an instance.
     *
     * @return self
     */
    public static function make(): self
    {
        return new self();
    }

    /**
     * Intersection parameter.
     *
     * @param \Countable&\Traversable $a The value.
     *
     * @return void
     */
    public function intersect(\Countable&\Traversable $a): void
    {
    }
}

/** An interface method gains a parameter. */
interface Visitor
{
    /**
     * Visits.
     *
     * @param string $node The node.
     *
     * @return void
     */
    public function visit(string $node): void;
}

/** A trait with an abstract method that is added. */
trait Sortable
{
    /** @return void */
    public function sort(): void
    {
    }
}

/** A class using a trait. */
class UsesSortable
{
    use Sortable;
}

/** A final class that gains a method (not breaking). */
class Sealed
{
}

/** A readonly class that stops being readonly. */
readonly class Frozen
{
    /**
     * Builds it.
     *
     * @param int $x The value.
     */
    public function __construct(public int $x)
    {
    }
}

/** An exception hierarchy leaf whose parent is a local class. */
class LocalParent
{
}

/** A child of the local parent. */
class LocalChild extends LocalParent
{
}

/** A class with an attribute-like deprecation that is added later. */
class Plain
{
    /**
     * Some method, now described at more length.
     *
     * @return void
     */
    public function work(): void
    {
    }
}
