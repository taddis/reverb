<?php

use Laravel\Reverb\Protocols\Pusher\PusherPubSubIncomingMessageHandler;

it('calls the listeners of a numeric event type', function () {
    $handler = new PusherPubSubIncomingMessageHandler;
    $called = false;

    $handler->listen('1234567890', function () use (&$called) {
        $called = true;
    });

    $handler->handle(json_encode(['type' => '1234567890']));

    expect($called)->toBeTrue();
});
