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
}


/** Interface that gains a constant. */
interface NA2
{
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
}


/** Class whose constructor gains an optional parameter. */
class NA4
{
    /**
     * Builds it.
     *
     * @param int $a The first value.
     */
    public function __construct(int $a)
    {
    }
}


/** Class that moves to constructor promotion. */
class NA5
{
    /** The value. */
    public int $x;

    /**
     * Builds it.
     *
     * @param int $x The value.
     */
    public function __construct(int $x)
    {
        $this->x = $x;
    }
}


/** Class whose method becomes deprecated. */
class NA6
{
    /**
     * Old way.
     *
     * @return int
     */
    public function old(): int
    {
        return 1;
    }
}


/** Class whose documentation gains tags. */
class NA7
{
    /**
     * Documented method.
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
enum NA8
{
    /** Only case. */
    case Only;
}


/** Backed enum that gains a method and a constant. */
enum NA9: string
{
    /** First. */
    case A = 'a';
}


/** Trait that gains a method and a property. */
trait NA10
{
    /**
     * Stays.
     *
     * @return int
     */
    public function a(): int
    {
        return 1;
    }
}


/** Parent class that gains a method moved up from its child. */
class NA11P
{
}

/** Child class that loses a method to its parent. */
class NA11C extends NA11P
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


/** Root class. */
class NB1Base
{
}

/** Middle class. */
class NB1Mid extends NB1Base
{
}

/** Class whose parent becomes a subclass of the old parent. */
class NB1 extends NB1Mid
{
}


/** Empty marker interface. */
interface NB2M
{
}

/** Interface that gains an empty parent. */
interface NB2 extends NB2M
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
    /** Second. */
    public const B = 2;

    /** First. */
    public const A = 1;

    /**
     * Second method.
     *
     * @return int
     */
    public function two(): int
    {
        return 2;
    }

    /**
     * First method.
     *
     * @return int
     */
    public function one(): int
    {
        return 1;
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
    private function hidden(): int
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
    private string $state = '';
}


/** Class that gains a private constant. */
class NB6
{
    /** Stays. */
    public int $stays = 0;

    /** Private limit. */
    private const LIMIT = 3;
}


/** Class whose static method gains an optional parameter. */
class NB7
{
    /**
     * Makes one.
     *
     * @param int $a The value.
     * @param int $b The extra value.
     *
     * @return int
     */
    public static function make(int $a, int $b = 0): int
    {
        return $a + $b;
    }
}


/** Class whose private constant becomes public. */
class NB8
{
    /** Gets exposed. */
    public const SECRET = 4;
}


/** Class whose property gains a default. */
class NB9
{
    /** The value. */
    public int $value = 0;
}


/** Class that becomes an attribute. */
#[\Attribute(\Attribute::TARGET_CLASS)]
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


/** New abstract class. */
abstract class NB11
{
    /**
     * Required.
     *
     * @return int
     */
    abstract public function required(): int;
}


/** New interface that extends an existing one. */
interface NB12 extends NA8Marker
{
    /**
     * New method.
     *
     * @return int
     */
    public function fresh(): int;
}


/** New readonly class. */
final readonly class NB13
{
    /**
     * Builds it.
     *
     * @param int $a The value.
     */
    public function __construct(public int $a)
    {
    }
}
