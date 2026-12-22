<?php

namespace Magazine\Spike;

/** An interface with a constant and methods. */
interface Contract
{
    /** A constant whose value changes. */
    public const LEVEL = 2;

    /**
     * A method whose parameter type changes.
     *
     * @param string $n The value.
     *
     * @return void
     */
    public function accept(string $n): void;

    /**
     * A method whose return type changes.
     *
     * @return string
     */
    public function produce(): string;
}

/** A class implementing an interface that it will stop implementing via an enum. */
enum Flag: string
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
    /** @var string An array property that becomes a string. */
    public string $items = "";

    /** @var string A static property whose type changes. */
    public static string $counter = "";

    /** A constant that is a string and becomes an int. */
    public const LABEL = 1;

    /**
     * Returns self.
     *
     * @return self
     */
    public function fluent(): self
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
    public function nullableDefault(string $name): void
    {
    }

    /**
     * A parameter that is optional with a default.
     *
     * @param array<string> $opts The options.
     *
     * @return void
     */
    public function arrayDefault(array $opts = [1]): void
    {
    }

    /**
     * Gets a new variadic.
     *
     * @param string $a The first.
     *
     * @return void
     */
    public function gainsVariadic(string $a, string ...$more): void
    {
    }

    /**
     * Never returns.
     *
     * @return void
     */
    public function neverReturns(): void
    {
        throw new \LogicException();
    }

    /**
     * Returns void today.
     *
     * @return int
     */
    public function voidReturn(): int
    {
    }

    /**
     * Returns an iterable.
     *
     * @return array<int>
     */
    public function iterates(): array
    {
        return [];
    }

    /**
     * Docblock type only changes.
     *
     * @param string $a The value.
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
    public function nativeTypeOnly(string $a)
    {
        return $a;
    }

    /**
     * Static method returns an instance.
     *
     * @return self
     */
    public function make(): self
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
    public function intersect(\Countable $a): void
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
    public function visit(string $node, int $depth): void;
}

/** A trait with an abstract method that is added. */
trait Sortable
{
    /** @return void */
    public function sort(): void
    {
    }

    /** @return void */
    abstract public function key(): void;
}

/** A class using a trait. */
class UsesSortable
{
    use Sortable;
}

/** A final class that gains a method (not breaking). */
final class Sealed
{
    /** @return void */
    public function more(): void
    {
    }
}

/** A readonly class that stops being readonly. */
class Frozen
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
class LocalChild
{
}

/** A class with an attribute-like deprecation that is added later. */
class Plain
{
    /** @return void */
    public function brandNew(): void
    {
    }

    /**
     * Some method.
     *
     * @return void
     */
    protected function work(): void
    {
    }
}
