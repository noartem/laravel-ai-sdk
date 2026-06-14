<?php

use Laravel\Ai\Gateway\StopContext;
use Laravel\Ai\Responses\Data\ToolCall;

function stopContextToolCall(string $name): ToolCall
{
    return new ToolCall('call_'.$name, $name, []);
}

test('met returns false when no stop condition is given', function () {
    expect(StopContext::met(null, 1, [stopContextToolCall('search')]))->toBeFalse();
});

test('met evaluates the given stop condition with the current step context', function () {
    $stopWhen = fn (StopContext $context) => $context->stepNumber >= 3;

    expect(StopContext::met($stopWhen, 2, []))->toBeFalse()
        ->and(StopContext::met($stopWhen, 3, []))->toBeTrue();
});

test('met passes the current tool calls to the stop condition', function () {
    $captured = null;

    StopContext::met(function (StopContext $context) use (&$captured) {
        $captured = $context->toolCalls;

        return false;
    }, 1, [stopContextToolCall('transfer')]);

    expect($captured)->toHaveCount(1)
        ->and($captured[0]->name)->toBe('transfer');
});

test('met coerces a truthy return value to a boolean', function () {
    expect(StopContext::met(fn () => 1, 1, []))->toBeTrue()
        ->and(StopContext::met(fn () => 0, 1, []))->toBeFalse();
});

test('hasToolCall detects matching tool names', function () {
    $context = new StopContext(1, [
        stopContextToolCall('search'),
        stopContextToolCall('transfer_to_human'),
    ]);

    expect($context->hasToolCall('transfer_to_human'))->toBeTrue()
        ->and($context->hasToolCall('search', 'other'))->toBeTrue()
        ->and($context->hasToolCall('missing'))->toBeFalse();
});

test('hasToolCall returns false when there are no tool calls', function () {
    expect((new StopContext(1, []))->hasToolCall('anything'))->toBeFalse();
});
