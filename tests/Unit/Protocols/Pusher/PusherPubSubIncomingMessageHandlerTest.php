<?php

use JMac\Testing\Double;
use JMac\Testing\Matching\Argument;
use Laravel\Reverb\Contracts\ApplicationProvider;
use Laravel\Reverb\Protocols\Pusher\MetricsHandler;
use Laravel\Reverb\Protocols\Pusher\MetricType;
use Laravel\Reverb\Protocols\Pusher\PendingMetric;
use Laravel\Reverb\Protocols\Pusher\PusherPubSubIncomingMessageHandler;

it('answers a metrics request, which has no application', function () {
    $this->withoutDeprecationHandling();

    $metric = new PendingMetric('test', app(ApplicationProvider::class)->findByKey('reverb-key'), MetricType::CONNECTIONS);

    $metrics = Double::for(MetricsHandler::class);
    $metrics->expects('publish')->with(Argument::type(PendingMetric::class));
    $this->app->instance(MetricsHandler::class, $metrics);

    (new PusherPubSubIncomingMessageHandler)->handle(json_encode([
        'type' => 'metrics',
        'payload' => serialize($metric),
    ]));
});
