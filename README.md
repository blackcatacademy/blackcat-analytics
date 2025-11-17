# BlackCat Analytics

Event analytics / insights layer nad `blackcat-observability`, `blackcat-auth` event streamem a `blackcat-database` telemetrií. Cílem je poskytnout jednotný data lake + API:

- **Event ingestion** – sbírá události (auth logins, sync jobs, crypto rotations) a ukládá je do ClickHouse/BigQuery (plán).
- **Analytics DSL** – jednoduché dotazy (daily active tenants, login success rate, sync latency). Propojeno s `blackcat-governance` (compliance reporting).
- **API/CLI** – REST/GraphQL endpointy, CLI `analytics query`, export do CSV.
- **Dashboards** – napojení na `blackcat-identity-ui` a budoucí admin UI.

Repo má Stage 1 základ – konfiguraci, CLI a perzistentní event store napojený na teleskop.*

## CLI

```bash
export BLACKCAT_ANALYTICS_CONFIG=blackcat-analytics/config/example.analytics.php

php bin/analytics $BLACKCAT_ANALYTICS_CONFIG ingest '{"event":"auth.login","tenant":"eu-1"}'
php bin/analytics $BLACKCAT_ANALYTICS_CONFIG events:list
```

Events se ukládají do `var/events.ndjson` (Append-only) a základní počty se exportují do Prometheus souboru `var/metrics.prom`. Později budou ingestovány do ClickHouse/BigQuery.
