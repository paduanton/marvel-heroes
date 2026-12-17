# Security

The default catalog needs no provider credentials. The optional Metron token and application secrets stay on the server. Keep them out of Git, browser bundles, API responses, logs and Docker build arguments. See [AUTHENTICATION.md](AUTHENTICATION.md) for storage, injection and rotation.

The catalog API validates query inputs, caps pagination, applies an IP-based rate limit, returns safe problem documents, and uses request identifiers in logs and responses. Browser and API share one origin, so no wildcard CORS policy is required.

Before production deployment, set `APP_DEBUG=false`, rotate any exposed credentials, provide secrets through the runtime platform, and terminate TLS at the ingress or load balancer.

The public catalog uses rate limiting rather than user authentication. Identity endpoints use Sanctum session cookies, CSRF protection, private no-store responses and tighter login limits. Production requires HTTPS and `SESSION_SECURE_COOKIE=true`; the example disables secure cookies only for local HTTP. The first-party SPA must not store credentials or access tokens in browser storage. Email verification, recovery and external tokens remain deferred as described in [AUTHENTICATION.md](AUTHENTICATION.md).
