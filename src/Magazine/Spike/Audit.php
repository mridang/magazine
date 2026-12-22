<?php

namespace Magazine\Spike;

// ---- compatible changes ---------------------------------------------------

/**
 * Gains an optional parameter.
 *
 * @param int $a The value.
 *
 * @return int
 */
function nbOptFn(int $a): int
{
    return $a;
}

/**
 * Gets a default on its second parameter.
 *
 * @param int $a The value.
 * @param int $b The other value.
 *
 * @return int
 */
function nbDefaultFn(int $a, int $b): int
{
    return $a;
}

/**
 * Parameter widened to a union.
 *
 * @param int $a The value.
 *
 * @return int
 */
function nbWidenFn(int $a): int
{
    return $a;
}

/**
 * Parameter becomes nullable.
 *
 * @param int $a The value.
 *
 * @return int
 */
function nbNullableFn(int $a): int
{
    return $a;
}

/**
 * Return narrowed from nullable to plain.
 *
 * @return int|null
 */
function nbNarrowFn(): ?int
{
    return 1;
}

/**
 * Gets a native return type that matches its docblock.
 *
 * @return int
 */
function nbNativeReturnFn()
{
    return 1;
}

/**
 * Gains a variadic parameter.
 *
 * @param int $a The value.
 *
 * @return int
 */
function nbVariadicFn(int $a): int
{
    return $a;
}

/**
 * Old text.
 *
 * @return int
 */
function nbDocFn(): int
{
    return 1;
}

/**
 * Body changes only.
 *
 * @return int
 */
function nbBodyFn(): int
{
    return 1;
}

/**
 * Declared first and moved below the next function.
 *
 * @return int
 */
function nbOrderFirst(): int
{
    return 1;
}

/**
 * Declared second and moved above the previous function.
 *
 * @return int
 */
function nbOrderSecond(): int
{
    return 2;
}

/** A constant that stays. */
const NB_STAYS = 1;

/** Old constant docs. */
const NB_DOC_CONST = 2;

/** An interface that gains a constant. */
interface NbContract
{
    /** Stays. */
    public const A = 1;

    /**
     * Stays.
     *
     * @return int
     */
    public function one(): int;
}

/** A trait that gains a method. */
trait NbTrait
{
    /**
     * Stays.
     *
     * @return int
     */
    public function traitOne(): int
    {
        return 1;
    }
}

/** A parent for the extends test. */
class NbParent
{
    /**
     * Stays.
     *
     * @return int
     */
    public function parentOne(): int
    {
        return 1;
    }
}

/** A class that gains a parent. */
class NbGainsParent
{
}

/** A class that gains an implemented interface. */
class NbGainsInterface
{
}

/** A class that gains a used trait. */
class NbGainsTrait
{
}

/** A final class that stops being final. */
final class NbFinalGone
{
    /**
     * Stays.
     *
     * @return int
     */
    public function one(): int
    {
        return 1;
    }
}

/** An abstract class that stops being abstract. */
abstract class NbAbstractGone
{
    /**
     * Stays.
     *
     * @return int
     */
    public function one(): int
    {
        return 1;
    }
}

/** A class with members that change compatibly. */
class NbSubject
{
    /** A constant whose docs now say more. */
    public const DOCUMENTED = 1;

    /** A constant that stays. */
    public const STAYS = 2;

    /** A constant that is new. */
    public const ADDED = 3;

    /** @var int A property that becomes public. */
    public int $widened = 0;

    /** @var int A property whose readonly is dropped. */
    public int $frozen;

    /** @var int A property that stays. */
    public int $stays = 0;

    /** @var int A property that is new. */
    public int $added = 0;

    /** A private constant that changes. */
    private const SECRET = 2;

    /**
     * A constructor that gains an optional parameter.
     *
     * @param int $frozen The value.
     * @param int $extra An extra value.
     */
    public function __construct(int $frozen = 0, int $extra = 0)
    {
        $this->frozen = $frozen;
    }

    /**
     * Gains an optional parameter.
     *
     * @param int $a The value.
     * @param int $b An extra value.
     *
     * @return int
     */
    public function optMethod(int $a, int $b = 0): int
    {
        return $a;
    }

    /**
     * Becomes public.
     *
     * @return int
     */
    public function widenedMethod(): int
    {
        return 1;
    }

    /**
     * Stops being final.
     *
     * @return int
     */
    public function finalGone(): int
    {
        return 1;
    }

    /**
     * Parameter type widened.
     *
     * @param int|string $a The value.
     *
     * @return int
     */
    public function widenParam(int|string $a): int
    {
        return $a;
    }

    /**
     * Return narrowed.
     *
     * @return int
     */
    public function narrowReturn(): int
    {
        return 1;
    }

    /**
     * A method that is new.
     *
     * @return int
     */
    public static function addedStatic(): int
    {
        return 1;
    }

    /**
     * Docs change only, with a longer description now.
     *
     * @return int
     */
    public function docMethod(): int
    {
        return 1;
    }

    /**
     * Declared second and moved up.
     *
     * @return int
     */
    public function orderSecond(): int
    {
        return 2;
    }

    /**
     * Declared first and moved down.
     *
     * @return int
     */
    public function orderFirst(): int
    {
        return 1;
    }

    /**
     * A private method that is renamed.
     *
     * @return int
     */
    private function hiddenNew(): int
    {
        return 1;
    }
}

/** An enum that gains a case. */
enum NbEnum: string
{
    /** Stays. */
    case A = 'a';
    /** Stays. */
    case B = 'b';
    /** New. */
    case C = 'c';
}

/** An enum that gains a method and a constant. */
enum NbEnumTwo
{
    /** Stays. */
    case One;
    /** Stays. */
    case Two;

    /** New constant. */
    public const DEFAULT = self::One;

    /**
     * New method.
     *
     * @return string
     */
    public function label(): string
    {
        return $this->name;
    }
}

/** A class that is new. */
class NbNewClass
{
}

/** An interface that is new. */
interface NbNewInterface
{
}

/** A trait that is new. */
trait NbNewTrait
{
}

/** An enum that is new. */
enum NbNewEnum
{
    /** Only case. */
    case Only;
}

// ---- incompatible changes -------------------------------------------------

/**
 * Parameters of the same type swap places.
 *
 * @param int $a First.
 * @param int $b Second.
 *
 * @return int
 */
function brSwapFn(int $a, int $b): int
{
    return $a;
}

/**
 * Parameter loses its nullability.
 *
 * @param int|null $a The value.
 *
 * @return int
 */
function brNonNullFn(?int $a): int
{
    return 1;
}

/**
 * Parameter union narrowed.
 *
 * @param int|string $a The value.
 *
 * @return int
 */
function brUnionFn(int|string $a): int
{
    return 1;
}

/**
 * Return becomes nullable.
 *
 * @return int
 */
function brNullableReturnFn(): int
{
    return 1;
}

/**
 * Return changes from self-describing array to iterable.
 *
 * @return array
 */
function brIterableFn(): array
{
    return [];
}

/**
 * Parameter becomes by reference.
 *
 * @param array $a The value.
 *
 * @return void
 */
function brByRefFn(array $a): void
{
}

/**
 * Parameter renamed (named arguments).
 *
 * @param int $old The value.
 *
 * @return int
 */
function brRenamedParamFn(int $old): int
{
    return $old;
}

/**
 * Callable parameter becomes Closure.
 *
 * @param callable $cb The callback.
 *
 * @return void
 */
function brCallableFn(callable $cb): void
{
}

/**
 * Untyped function whose docblock types change.
 *
 * @param int $a The value.
 *
 * @return int
 */
function brDocOnlyFn($a)
{
    return $a;
}

/** A global constant whose value type changes. */
const BR_CONST = 'x';

/** An interface constant that is removed. */
interface BrContract
{
    /** Removed. */
    public const GONE = 1;

    /** Stays. */
    public const STAYS = 2;

    /**
     * Gains a parameter.
     *
     * @param int $a The value.
     *
     * @return void
     */
    public function change(int $a): void;
}

/** An interface that stops extending another. */
interface BrParentContract
{
    /**
     * From the parent.
     *
     * @return int
     */
    public function parentOne(): int;
}

/** The interface whose parent is dropped. */
interface BrChildContract extends BrParentContract
{
    /**
     * Stays.
     *
     * @return int
     */
    public function childOne(): int;
}

/** A trait that loses a static method and gains an abstract one. */
trait BrTrait
{
    /**
     * Removed.
     *
     * @return int
     */
    public static function staticGone(): int
    {
        return 1;
    }

    /**
     * Stays.
     *
     * @return int
     */
    public function kept(): int
    {
        return 1;
    }
}

/** A class whose members change incompatibly. */
class BrSubject
{
    /** A constant that becomes protected. */
    public const HIDDEN = 1;

    /** @var int A property that becomes static. */
    public int $toStatic = 0;

    /** @var int A property that becomes readonly via promotion. */
    public int $toReadonly = 0;

    /** @var int[] A property whose type changes to a nullable. */
    public array $arr = [];

    /**
     * A method that becomes static.
     *
     * @return int
     */
    public function toStaticMethod(): int
    {
        return 1;
    }

    /**
     * A static method that becomes an instance method.
     *
     * @return int
     */
    public static function toInstanceMethod(): int
    {
        return 1;
    }

    /**
     * A method that gains a by-reference return.
     *
     * @return int
     */
    public function returnsSelf(): int
    {
        return 1;
    }

    /**
     * Return changes from self to void.
     *
     * @return static
     */
    public function fluent(): static
    {
        return $this;
    }

    /**
     * A protected method that becomes private.
     *
     * @return int
     */
    protected function toPrivate(): int
    {
        return 1;
    }

    /**
     * Magic method that is removed.
     *
     * @param string $name Name.
     * @param array $args Arguments.
     *
     * @return mixed
     */
    public function __call(string $name, array $args)
    {
        return null;
    }
}

/** An enum whose case is renamed, value kept. */
enum BrEnum: string
{
    /** Renamed. */
    case Old = 'o';
    /** Stays. */
    case Keep = 'k';

    /** A constant that is removed. */
    public const DEFAULT = self::Keep;

    /**
     * A static method that is removed.
     *
     * @return self
     */
    public static function make(): self
    {
        return self::Keep;
    }
}

/** An interface that an enum stops implementing. */
interface BrEnumContract
{
    /**
     * Required.
     *
     * @return string
     */
    public function label(): string;
}

/** An enum that stops implementing an interface. */
enum BrEnumImpl: string implements BrEnumContract
{
    /** Only case. */
    case One = '1';

    /**
     * Label.
     *
     * @return string
     */
    public function label(): string
    {
        return 'one';
    }
}

/** An abstract class that gains an abstract static method. */
abstract class BrAbstract
{
    /**
     * Stays.
     *
     * @return int
     */
    abstract public function one(): int;
}

/** A class with a constructor whose promoted property changes. */
class BrPromoted
{
    /**
     * A constructor with a promoted property.
     *
     * @param int $id The identifier.
     */
    public function __construct(public int $id)
    {
    }
}

/** A class whose constructor loses a parameter. */
class BrCtor
{
    /**
     * A constructor that gains a required parameter.
     *
     * @param int $a The value.
     */
    public function __construct(int $a)
    {
    }
}

/** A class that stops implementing a countable contract. */
class BrCountable implements \Countable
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

/** A class that uses a trait that is dropped. */
class BrUsesTrait
{
    use BrTrait;
}

/** A class whose static property default changes. */
class BrDefaults
{
    /** @var int A static property whose default changes. */
    public static int $limit = 10;

    /** @var string A property default that changes. */
    public string $name = 'a';
}

/** A class that is turned into a trait. */
class BrKind
{
    /**
     * Stays.
     *
     * @return int
     */
    public function one(): int
    {
        return 1;
    }
}
