<?php

declare(strict_types=1);

namespace SaaSCity\BoltAiRobots\EventSubscriber;

use Bolt\Extension\ExtensionRegistry;
use SaaSCity\BoltAiRobots\Extension;
use SaaSCity\BoltAiRobots\RobotsBuilder;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Serves /robots.txt with AI crawler directives inside Bolt CMS 5 applications.
 */
final class RobotsTxtSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private readonly ExtensionRegistry $extensionRegistry,
        private readonly RobotsBuilder $robotsBuilder = new RobotsBuilder()
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST => ['onKernelRequest', 64],
        ];
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $request = $event->getRequest();
        $method = strtoupper($request->getMethod());
        if (!in_array($method, ['GET', 'HEAD'], true)) {
            return;
        }

        if ($request->getPathInfo() !== '/robots.txt') {
            return;
        }

        $extension = $this->extensionRegistry->getExtension(Extension::class);
        $config = $extension !== null ? $extension->getConfig()->all() : [];

        if (!(bool) ($config['enabled'] ?? true)) {
            return;
        }

        $preset = (string) ($config['preset'] ?? RobotsBuilder::PRESET_ALLOW_SEARCH_BLOCK_TRAINING);
        $rawPaths = is_array($config['disallow_paths'] ?? null)
            ? array_values(array_map('strval', $config['disallow_paths']))
            : ['/bolt/', '/thumbs/'];
        $sitemapUrl = (string) ($config['sitemap_url'] ?? '');
        $overrides = is_array($config['overrides'] ?? null) ? $config['overrides'] : [];

        $body = $this->robotsBuilder->build($preset, $rawPaths, $sitemapUrl, $overrides);

        $event->setResponse(new Response(
            $method === 'HEAD' ? '' : $body,
            Response::HTTP_OK,
            [
                'Content-Type' => 'text/plain; charset=utf-8',
                'Cache-Control' => 'public, max-age=3600',
                'X-Robots-Policy' => 'saascity-bolt-ai-robots',
            ]
        ));
    }
}
