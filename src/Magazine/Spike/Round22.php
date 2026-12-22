<?php

namespace Magazine\Spike\R22;

/** A constant that stays. */
const NB22_STAYS = 1;

/** A constant that goes. */
const BR22_GONE = 2;

/**
 * Gains an optional parameter.
 *
 * @param int $a The value.
 *
 * @return int
 */
function nb22Opt(int $a): int
{
    return $a;
}

/**
 * A required parameter becomes optional.
 *
 * @param int $a The value.
 * @param int $b The other value.
 *
 * @return int
 */
function nb22ReqToOpt(int $a, int $b): int
{
    return $a + $b;
}

/**
 * A parameter type is widened.
 *
 * @param int $a The value.
 *
 * @return int
 */
function nb22Widen(int $a): int
{
    return $a;
}

/**
 * A return type is narrowed.
 *
 * @return int|string
 */
function nb22Narrow(): int|string
{
    return 1;
}

/**
 * Only the body changes.
 *
 * @return int
 */
function nb22Body(): int
{
    return 1;
}

/**
 * Old description.
 *
 * @return int
 */
function nb22Doc(): int
{
    return 1;
}

/**
 * Removed function.
 *
 * @return int
 */
function br22RemovedFn(): int
{
    return 1;
}

/**
 * Gains a required parameter.
 *
 * @param int $a The value.
 *
 * @return int
 */
function br22AddRequired(int $a): int
{
    return $a;
}

/**
 * Loses a parameter.
 *
 * @param int $a The value.
 * @param int $b The other value.
 *
 * @return int
 */
function br22DropParam(int $a, int $b): int
{
    return $a + $b;
}

/**
 * A parameter type is narrowed.
 *
 * @param int|string $a The value.
 *
 * @return int
 */
function br22NarrowParam(int|string $a): int
{
    return 1;
}

/**
 * A return type is widened.
 *
 * @return int
 */
function br22WidenReturn(): int
{
    return 1;
}

/**
 * A return type changes.
 *
 * @return int
 */
function br22RetypeReturn(): int
{
    return 1;
}

/**
 * A parameter becomes by-reference.
 *
 * @param array $a The value.
 *
 * @return void
 */
function br22ByRef(array $a): void
{
}

/** An interface that gains a method. */
interface NbContract22
{
    /** A constant. */
    public const A = 1;

    /**
     * Existing method.
     *
     * @return int
     */
    public function one(): int;
}

/** An interface that will gain a method. */
interface BrContract22
{
    /**
     * Existing method.
     *
     * @return int
     */
    public function one(): int;
}

/** A trait. */
trait NbTrait22
{
    /**
     * Trait method.
     *
     * @return int
     */
    public function traitM(): int
    {
        return 1;
    }
}

/** A trait used by a class that stops using it. */
trait BrTrait22
{
    /**
     * Trait method.
     *
     * @return int
     */
    public function fromTrait22(): int
    {
        return 1;
    }
}

/** A parent. */
class Parent22
{
    /**
     * Parent method.
     *
     * @return int
     */
    public function parentM(): int
    {
        return 1;
    }
}

/** Another parent. */
class OtherParent22
{
}

/** Breaking subject whose interface is dropped. */
class DropsIface22 implements \Countable
{
    /**
     * Counts.
     *
     * @return int
     */
    public function count(): int
    {
        return 0;
    }
}

/** Breaking subject whose parent is changed. */
class ChangesParent22 extends Parent22
{
}

/** Breaking subject that stops using a trait. */
class DropsTrait22
{
    use BrTrait22;
}

/** A class that gains a trait. */
class GainsTrait22
{
}

/** A class that gains an interface. */
class GainsIface22
{
    /**
     * Counts.
     *
     * @return int
     */
    public function count(): int
    {
        return 0;
    }
}

/** A class that becomes non-final. */
final class WasFinal22
{
    /**
     * Runs.
     *
     * @return int
     */
    public function run(): int
    {
        return 1;
    }
}

/** A class that becomes final. */
class BecomesFinal22
{
    /**
     * Runs.
     *
     * @return int
     */
    public function run(): int
    {
        return 1;
    }
}

/** A class that is removed. */
class RemovedClass22
{
}

/** An abstract class whose abstract method becomes concrete. */
abstract class WasAbstract22
{
    /**
     * Made concrete.
     *
     * @return int
     */
    abstract public function made(): int;
}

/** An abstract class that gains an abstract method. */
abstract class GainsAbstract22
{
    /**
     * Stays.
     *
     * @return int
     */
    abstract public function stays(): int;
}

/** An enum that loses a case. */
enum BrEnum22
{
    /** Stays. */
    case A;

    /** Goes. */
    case B;
}

/** An enum that gains a case. */
enum NbEnum22
{
    /** Stays. */
    case A;
}

/** A class with members that change without breaking. */
class NbSubject22
{
    /** Stays. */
    public const STAYS = 1;

    /** A property that stays. */
    public int $stays = 0;

    /** A property that was protected. */
    protected int $widened = 0;

    /** A property that was readonly. */
    public readonly int $mutable;

    /**
     * Gains an optional parameter.
     *
     * @param int $a The value.
     *
     * @return int
     */
    public function optMethod(int $a): int
    {
        return $a;
    }

    /**
     * Was protected.
     *
     * @return int
     */
    protected function widenedMethod(): int
    {
        return 1;
    }

    /**
     * The return type is narrowed.
     *
     * @return int|null
     */
    public function narrowReturn(): ?int
    {
        return 1;
    }

    /**
     * Only the body changes.
     *
     * @return int
     */
    public function bodyMethod(): int
    {
        return 1;
    }

    /**
     * Old description.
     *
     * @return int
     */
    public function docMethod(): int
    {
        return 1;
    }

    /**
     * Private method that is renamed.
     *
     * @return int
     */
    private function hiddenOld(): int
    {
        return 1;
    }

    /**
     * First.
     *
     * @return int
     */
    public function orderFirst(): int
    {
        return 1;
    }

    /**
     * Second.
     *
     * @return int
     */
    public function orderSecond(): int
    {
        return 1;
    }
}

/** A class with members that change in breaking ways. */
class BrSubject22
{
    /** A constant that is removed. */
    public const GONE = 1;

    /** A constant that stays. */
    public const STAYS = 2;

    /** A property that is removed. */
    public int $gone = 0;

    /** A property whose type changes. */
    public int $retyped = 0;

    /** A property that is made protected. */
    public int $hidden = 0;

    /** A property that stays. */
    public int $stays = 0;

    /**
     * A method that is removed.
     *
     * @return int
     */
    public function removed(): int
    {
        return 1;
    }

    /**
     * A method that becomes protected.
     *
     * @return int
     */
    public function hiddenM(): int
    {
        return 1;
    }

    /**
     * A method that gains a required parameter.
     *
     * @param int $a The value.
     *
     * @return int
     */
    public function addRequired(int $a): int
    {
        return $a;
    }

    /**
     * A method that becomes final.
     *
     * @return int
     */
    public function finalized(): int
    {
        return 1;
    }

    /**
     * A static method that becomes an instance method.
     *
     * @return int
     */
    public static function staticToInstance(): int
    {
        return 1;
    }

    /**
     * A parameter type is narrowed.
     *
     * @param int|string $a The value.
     *
     * @return int
     */
    public function narrowParam(int|string $a): int
    {
        return 1;
    }

    /**
     * A return type changes.
     *
     * @return int
     */
    public function retypeReturn(): int
    {
        return 1;
    }

    /**
     * A parameter is dropped.
     *
     * @param int $a The value.
     * @param int $b The other value.
     *
     * @return int
     */
    public function dropParam(int $a, int $b): int
    {
        return $a + $b;
    }
}

/** A class whose constructor gains a required parameter. */
class BrCtor22
{
    /**
     * Constructs.
     *
     * @param int $a The value.
     */
    public function __construct(int $a)
    {
    }
}

/** A class whose constructor gains an optional parameter. */
final class NbCtor22
{
    /**
     * Constructs.
     *
     * @param int $a The value.
     */
    public function __construct(int $a)
    {
    }
}
