<?php
declare(strict_types=1);

namespace BlackCat\Analytics;

use BlackCat\Analytics\Config\AnalyticsConfig;
use BlackCat\Analytics\Storage\EventStore;
use BlackCat\Analytics\Telemetry\EventMetrics;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;

final class AnalyticsManager
{
    private function __construct(
        private readonly LoggerInterface $logger,
        private readonly EventStore $store,
        private readonly EventMetrics $metrics
    ) {
    }

    public static function boot(
        AnalyticsConfig $config,
        ?LoggerInterface $logger = null
    ): self {
        $store = new EventStore($config->storageDir());
        $metrics = new EventMetrics($config->telemetryFile());
        return new self($logger ?? new NullLogger(), $store, $metrics);
    }

    public function record(array $event): void
    {
        $this->logger->info('analytics.event', $event);
        $this->store->append($event);
        $type = $event['event'] ?? 'unknown';
        $this->metrics->increment('analytics_events_total');
        $this->metrics->increment('analytics_events_' . $type . '_total');
    }

    /**
     * @return array<int,array<string,mixed>>
     */
    public function events(): array
    {
        return $this->store->all();
    }
}
