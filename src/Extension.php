<?php

declare(strict_types=1);

namespace SaaSCity\BoltAiRobots;

use Bolt\Extension\BaseExtension;

/**
 * Bolt CMS 5 extension entrypoint for SaaSCity AI Robots.txt management.
 */
final class Extension extends BaseExtension
{
    public function getName(): string
    {
        return 'SaaSCity AI Robots.txt';
    }

    public function initialize(): void
    {
        // Configuration is automatically loaded from config/config.yaml
        // and overridden via config/extensions/saascity-boltairobots.yaml.
    }

    /**
     * @return array<string, mixed>
     */
    protected function getDefaultConfig(): array
    {
        return [
            'enabled' => true,
            'preset' => RobotsBuilder::PRESET_ALLOW_SEARCH_BLOCK_TRAINING,
            'disallow_paths' => ['/bolt/', '/thumbs/'],
            'sitemap_url' => '',
            'overrides' => [],
        ];
    }
}
