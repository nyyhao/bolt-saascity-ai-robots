# SaaSCity AI Robots.txt Extension for Bolt CMS 5

A lightweight **Bolt CMS 5** extension (`saascity/bolt-ai-robots`) that generates and serves clean, RFC 9309 compliant `robots.txt` directives for AI search and training crawlers (`GPTBot`, `OAI-SearchBot`, `ChatGPT-User`, `ClaudeBot`, `PerplexityBot`, `Google-Extended`, `CCBot`, `Applebot-Extended`, `Bytespider`) while protecting `/bolt/` and `/thumbs/`.

Build and preview your AI crawler directives visually with the free [SaaSCity Robots.txt Generator](https://saascity.io/free-tools/robots-txt-generator).

## Features

- **Native Bolt 5 Extension** (`type: bolt-extension`, entrypoint `SaaSCity\BoltAiRobots\Extension`)
- **Zero-config default policy** with YAML overrides in `config/extensions/saascity-boltairobots.yaml`
- **Reusable `RobotsBuilder` service** with non-destructive `mergeWithExisting()` helper
- **Three built-in presets**: `allow-search-block-training` (default), `allow-all`, and `block-all`

## Installation

```bash
composer require saascity/bolt-ai-robots
```

Copy the default configuration if you want to customize presets or per-bot overrides:

```bash
php bin/console bolt:copy-themes
# or edit config/extensions/saascity-boltairobots.yaml directly
```

## Configuration

`config/extensions/saascity-boltairobots.yaml`:

```yaml
enabled: true
preset: allow-search-block-training
disallow_paths:
  - /bolt/
  - /thumbs/
sitemap_url: 'https://example.com/sitemap.xml'
overrides:
  ClaudeBot: allow
  Bytespider: block
```

Note: remove or rename any static `public/robots.txt` file if you want Bolt's `RobotsTxtSubscriber` to serve `/robots.txt` dynamically.

## Related Free SEO & Launch Tools

- [SaaSCity](https://saascity.io) — SaaS directory, visibility, and launch tools
- [Free Robots.txt Generator](https://saascity.io/free-tools/robots-txt-generator) — Interactive builder for AI & search crawler directives
- [Domain Rating Checker](https://saascity.io/free-tools/domain-rating-checker) — Check domain authority and backlink readiness
- [SaaSCity MCP Server](https://saascity.io/mcp) — Connect AI agents directly to SaaSCity launch & SEO tools

## License

MIT License. See [LICENSE](LICENSE) for details.
