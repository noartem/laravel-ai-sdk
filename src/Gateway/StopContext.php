<?php

namespace Laravel\Ai\Gateway;

use Closure;
use Laravel\Ai\Responses\Data\ToolCall;

class StopContext
{
    /**
     * @param  array<int, ToolCall>  $toolCalls  The tool calls produced by the step that just completed.
     */
    public function __construct(
        public readonly int $stepNumber,
        public readonly array $toolCalls,
    ) {}

    /**
     * Determine whether the given stop condition halts the tool loop after the current step.
     *
     * @param  array<int, ToolCall>  $toolCalls
     */
    public static function met(?Closure $stopWhen, int $stepNumber, array $toolCalls): bool
    {
        if ($stopWhen === null) {
            return false;
        }

        return (bool) $stopWhen(new self($stepNumber, $toolCalls));
    }

    /**
     * Determine whether the current step called any of the given tools.
     */
    public function hasToolCall(string ...$names): bool
    {
        foreach ($this->toolCalls as $toolCall) {
            if (in_array($toolCall->name, $names, true)) {
                return true;
            }
        }

        return false;
    }
}
