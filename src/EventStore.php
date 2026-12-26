<?php

declare(strict_types=1);

namespace Wwwision\DCBEventStore;

use InvalidArgumentException;
use RuntimeException;
use Wwwision\DCBEventStore\AppendCondition\AppendCondition;
use Wwwision\DCBEventStore\Event\Event;
use Wwwision\DCBEventStore\Event\Events;
use Wwwision\DCBEventStore\Exceptions\ConditionalAppendFailed;
use Wwwision\DCBEventStore\Query\Query;
use Wwwision\DCBEventStore\SequencedEvent\SequencedEvents;
use Wwwision\DCBEventStore\SequencedEvent\SequencePosition;

/**
 * Contract for the Events Store adapter
 */
interface EventStore
{
    /**
     * Returns an event stream that contains events matching the specified {@see Query} in the order they occurred
     *
     * @param Query $query The StreamQuery filter every event has to match
     * @param ReadOptions|null $options optional configuration for this interaction ({@see ReadOptions})
     */
    public function read(Query $query, ReadOptions|null $options = null): SequencedEvents;

    /**
     * Returns the position of the last event in the event store, or NULL if it is empty
     *
     * If this is called _before_ reading the events that a decision is based on, the result can be used as {@see AppendCondition::$after},
     * even if no event matches the corresponding {@see Query}
     *
     * @throws RuntimeException If the underlying storage fails
     */
    public function head(): SequencePosition|null;

    /**
     * Commits the specified $events if the specified {@see AppendCondition} is satisfied
     *
     * NOTE: This is an atomic operation, so either _all_ events will be committed or _none_
     *
     * @param Events|Event $events The events (or a single event) to append to the event stream. At least one event is required
     * @param AppendCondition|null $condition The condition that has to be met. If no $condition is specified, events are emitted without any constraint checks
     * @return SequencePosition The position of the last event that was appended with this call, even if other events are appended concurrently
     * @throws ConditionalAppendFailed If specified $condition is violated
     * @throws InvalidArgumentException If $events is empty
     * @throws RuntimeException If the underlying storage fails
     */
    public function append(Events|Event $events, AppendCondition|null $condition = null): SequencePosition;
}
