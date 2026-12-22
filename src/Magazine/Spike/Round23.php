<?php

namespace Magazine\Spike\R23;


/** Abstract class that gains a concrete method. */
abstract class NA1
{
    /**
     * Stays.
     *
     * @return int
     */
    abstract public function stay(): int;

    /**
     * Gained.
     *
     * @return int
     */
    public function gained(): int
    {
        return 1;
    }
}


/** Interface that gains a constant. */
interface NA2
{
    /** The limit. */
    public const LIMIT = 1;

    /**
     * One.
     *
     * @return int
     */
    public function one(): int;
}


/** Class that gains a static property. */
class NA3
{
    /** Stays. */
    public int $stays = 0;

    /** Gained. */
    public static int $count = 0;
}


/** Class whose constructor gains an optional parameter. */
class NA4
{
    /**
     * Builds it.
     *
     * @param int $a The first value.
     * @param int $b The second value.
     */
    public function __construct(int $a, int $b = 0)
    {
    }
}


/** Class that moves to constructor promotion. */
class NA5
{
    /**
     * Builds it.
     *
     * @param int $x The value.
     */
    public function __construct(
        /** The value. */
        public int $x
    ) {
    }
}


/** Class whose method becomes deprecated. */
class NA6
{
    /**
     * Old way.
     *
     * @deprecated Use something else.
     *
     * @return int
     */
    public function old(): int
    {
        return 1;
    }
}


/**
 * Class whose documentation gains tags.
 *
 * @since 1.2.0
 *
 * @see NA6
 */
class NA7
{
    /**
     * Documented method, now with more words.
     *
     * @since 1.2.0
     *
     * @link https://example.com/docs
     *
     * @return int
     */
    public function documented(): int
    {
        return 1;
    }
}


/** Marker interface. */
interface NA8Marker
{
}

/** Enum that gains an interface. */
enum NA8 implements NA8Marker
{
    /** Only case. */
    case Only;
}


/** Backed enum that gains a method and a constant. */
enum NA9: string
{
    /** The default case. */
    public const DEFAULT = self::A;

    /** First. */
    case A = 'a';

    /**
     * Gained label.
     *
     * @return string
     */
    public function label(): string
    {
        return $this->value;
    }
}


/** Trait that gains a method and a property. */
trait NA10
{
    /** Gained property. */
    public int $p = 0;

    /**
     * Stays.
     *
     * @return int
     */
    public function a(): int
    {
        return 1;
    }

    /**
     * Gained.
     *
     * @return int
     */
    public function b(): int
    {
        return 2;
    }
}


/** Parent class that gains a method moved up from its child. */
class NA11P
{
    /**
     * Moved up.
     *
     * @return int
     */
    public function moved(): int
    {
        return 1;
    }
}

/** Child class that loses a method to its parent. */
class NA11C extends NA11P
{
}


/** Root class. */
class NB1Base
{
}

/** Middle class. */
class NB1Mid extends NB1Base
{
}

/** Class whose parent becomes a subclass of the old parent. */
class NB1 extends NB1Base
{
}


/** Empty marker interface. */
interface NB2M
{
}

/** Interface that gains an empty parent. */
interface NB2
{
    /**
     * Stays.
     *
     * @return int
     */
    public function a(): int;
}


/** Class whose constants and methods are reordered. */
class NB3
{
    /** First. */
    public const A = 1;

    /** Second. */
    public const B = 2;

    /**
     * First method.
     *
     * @return int
     */
    public function one(): int
    {
        return 1;
    }

    /**
     * Second method.
     *
     * @return int
     */
    public function two(): int
    {
        return 2;
    }
}


/** Class whose private method is renamed. */
class NB4
{
    /** Stays. */
    public int $stays = 0;

    /**
     * Private helper.
     *
     * @return int
     */
    private function hid(): int
    {
        return 1;
    }
}


/** Class whose private property changes type. */
class NB5
{
    /** Stays. */
    public int $stays = 0;

    /** Private state. */
    private int $state = 0;
}


/** Class that gains a private constant. */
class NB6
{
    /** Stays. */
    public int $stays = 0;
}


/** Class whose static method gains an optional parameter. */
class NB7
{
    /**
     * Makes one.
     *
     * @param int $a The value.
     *
     * @return int
     */
    public static function make(int $a): int
    {
        return $a;
    }
}


/** Class whose private constant becomes public. */
class NB8
{
    /** Gets exposed. */
    private const SECRET = 4;
}


/** Class whose property gains a default. */
class NB9
{
    /** The value. */
    public int $value;
}


/** Class that is not an attribute yet. */
class NB10
{
}


/** Parent class that loses a method to its child. */
class BA1P
{
    /**
     * Moved down.
     *
     * @return int
     */
    public function moved(): int
    {
        return 1;
    }
}

/** Child class that gains the method. */
class BA1C extends BA1P
{
}


/** Interface whose members an interface inherits. */
interface BA2M
{
    /**
     * Inherited.
     *
     * @return int
     */
    public function inherited(): int;
}

/** Interface that stops extending another. */
interface BA2 extends BA2M
{
}


/** Backed enum whose case value changes. */
enum BA3: string
{
    /** The case. */
    case A = 'a';
}


/** Class whose constant value changes. */
class BA4
{
    /** The maximum. */
    public const MAX = 10;
}


/** Class whose property becomes static. */
class BA5
{
    /** The counter. */
    public int $counter = 0;
}


/** Class whose static method parameter becomes required. */
class BA6
{
    /**
     * Makes one.
     *
     * @param int $a The first value.
     * @param int $b The second value.
     *
     * @return int
     */
    public static function make(int $a, int $b = 0): int
    {
        return $a + $b;
    }
}


/** Class whose method return becomes nullable. */
class BA7
{
    /**
     * Finds it.
     *
     * @return int
     */
    public function find(): int
    {
        return 1;
    }
}


/** Interface that loses a constant. */
interface BB1
{
    /** Goes. */
    public const GONE = 1;

    /** Stays. */
    public const STAYS = 2;
}


/** Trait that loses a method. */
trait BB2
{
    /**
     * Goes.
     *
     * @return int
     */
    public function gone(): int
    {
        return 1;
    }

    /**
     * Stays.
     *
     * @return int
     */
    public function stays(): int
    {
        return 2;
    }
}


/** Interface whose method parameter type changes. */
interface BB9
{
    /**
     * Handles it.
     *
     * @param int $a The value.
     *
     * @return int
     */
    public function handle(int $a): int;
}


/** Class that moves to another namespace. */
class BB4
{
}


/** Class whose constructor loses a parameter. */
class BB5
{
    /**
     * Builds it.
     *
     * @param int $a The first value.
     * @param int $b The second value.
     */
    public function __construct(int $a, int $b)
    {
    }
}


/** Class whose property type narrows. */
class BB6
{
    /** The value. */
    public int|string $value = 0;
}


/** Class whose method parameters are reordered. */
class BB7
{
    /**
     * Swaps.
     *
     * @param int    $a The number.
     * @param string $b The text.
     *
     * @return string
     */
    public function swap(int $a, string $b): string
    {
        return $b . $a;
    }
}


/** Class that becomes abstract. */
class BB8
{
}
