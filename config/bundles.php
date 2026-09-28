<?php

declare(strict_types=1);

return [
    Symfony\Bundle\FrameworkBundle\FrameworkBundle::class => ['all' => true],
    App\Failing\FailingBundle::class => ['all' => true],
    App\Streaming\StreamingBundle::class => ['all' => true],
];
