<?php

namespace Magazine\Spike;

/** A class that is removed. */
class RemovedClass
{
    /** @var int The identifier. */
    public int $id = 0;
}

/** An interface that is removed. */
interface RemovedInterface
{
    /**
     * Does something.
     *
     * @return void
     */
    public function go(): void;
}

/** A trait that is removed. */
trait RemovedTrait
{
    /**
     * Does something.
     *
     * @return void
     */
    public function go(): void
    {
    }
}

/** A class made abstract. */
class WasConcrete
{
    /**
     * Does something.
     *
     * @return void
     */
    public function run(): void
    {
    }
}

/** A class made final. */
class WasOpen
{
    /**
     * Does something.
     *
     * @return void
     */
    public function run(): void
    {
    }
}

/** The first base class. */
class BaseA
{
}

/** The second base class. */
class BaseB
{
}

/** A class whose parent changes. */
class ChangedParent extends BaseA
{
}

/** The first interface. */
interface IfaceA
{
    /**
     * Method A.
     *
     * @return void
     */
    public function a(): void;
}

/** The second interface. */
interface IfaceB
{
    /**
     * Method B.
     *
     * @return void
     */
    public function b(): void;
}

/** A class that stops implementing an interface. */
class DropsInterface implements IfaceA, IfaceB
{
    /** @return void */
    public function a(): void
    {
    }

    /** @return void */
    public function b(): void
    {
    }
}

/** A trait used by classes. */
trait TraitA
{
    /**
     * Trait method.
     *
     * @return void
     */
    public function fromTrait(): void
    {
    }

    /** @var int A trait property that is removed. */
    public int $removedTraitProp = 0;

    /**
     * A trait method that is removed.
     *
     * @return void
     */
    public function removedTraitMethod(): void
    {
    }
}

/** A class that stops using a trait. */
class DropsTrait
{
    use TraitA;
}

/** An interface that stops extending another. */
interface ExtendsDropped extends IfaceA
{
    /**
     * Own method.
     *
     * @return void
     */
    public function own(): void;
}

/** An interface whose method is removed and constant is removed. */
interface ShrinkingInterface
{
    /** An interface constant that is removed. */
    public const REMOVED_IFACE_CONST = 1;

    /**
     * Is removed.
     *
     * @return void
     */
    public function removedMethod(): void;

    /**
     * Stays.
     *
     * @return void
     */
    public function stays(): void;
}

/** An interface that gains a required method. */
interface GrowingInterface
{
    /**
     * Stays.
     *
     * @return void
     */
    public function stays(): void;
}

/** An abstract class that loses and gains abstract methods. */
abstract class AbstractShape
{
    /**
     * Is removed.
     *
     * @return void
     */
    abstract public function removedAbstract(): void;

    /**
     * Stays.
     *
     * @return void
     */
    abstract public function stays(): void;
}

/** An abstract class that gains an abstract method. */
abstract class GrowingAbstract
{
    /**
     * Stays.
     *
     * @return void
     */
    abstract public function stays(): void;
}

/** A class that becomes an interface. */
class KindChanged
{
}

/** A class that is marked internal. */
class BecomesInternal
{
}

/** A class that has a constructor that is removed. */
class WithConstructor
{
    /**
     * Builds it.
     *
     * @param int $a The value.
     */
    public function __construct(int $a)
    {
    }
}

/** A class that gets deprecated. */
class WillBeDeprecated
{
}

/** A class with a constructor-promoted property whose type changes. */
class Promoted
{
    /**
     * Builds it.
     *
     * @param int $id The identifier.
     */
    public function __construct(public int $id)
    {
    }
}

/** An exception whose parent changes. */
class SpikeException extends \RuntimeException
{
}

/** A class that gains an interface and a trait. */
class GainsInterface
{
}

/** A class whose doc comment changes. */
class DocOnlyClass
{
}

/** A final class that becomes open. */
class WasFinal
{
}

/** An abstract class that becomes concrete. */
class WasAbstract
{
}

/** A class that is new. */
class NbcClass
{
}

/** An interface that is new. */
interface NbcInterface
{
}

/** A trait that is new. */
trait NbcTrait
{
}

/** An enum that is new. */
enum NbcEnum
{
    /** Only. */
    case Only;
}
