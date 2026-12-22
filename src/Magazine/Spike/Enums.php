<?php

namespace Magazine\Spike;

/** An enum that is removed. */
enum RemovedEnum
{
    /** First. */
    case One;
    /** Second. */
    case Two;
}

/** An enum that loses a case, changes a value and gains a case. */
enum Suit: string
{
    /** Stays. */
    case Hearts = 'H';
    /** Is removed. */
    case Spades = 'S';
    /** Its value changes. */
    case Clubs = 'C';

    /**
     * Is removed.
     *
     * @return string
     */
    public function removedLabel(): string
    {
        return $this->value;
    }

    /**
     * Stays.
     *
     * @return string
     */
    public function label(): string
    {
        return $this->value;
    }
}

/** An enum whose backing type changes. */
enum Level: string
{
    /** Low. */
    case Low = '1';
    /** High. */
    case High = '2';
}

/** An enum that gains a case. */
enum Mode
{
    /** On. */
    case On;
    /** Off. */
    case Off;
    /** Auto. */
    case Auto;
}
