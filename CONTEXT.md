# Marvel Heroes Context

## Purpose

Marvel Heroes is a public catalog for discovering Marvel characters and exploring their related stories and comics. It is a read-only product: the visitor does not own or edit catalog data.

## Working Agreement

The user requested continuous progress on the development plan after each interaction, including after approved Git actions. Read the authoritative continuation and approval rules in `AGENTS.md`, under Increment Protocol, when resuming work or deciding whether approval is required.

For documentation changes, follow the user's exceptional-update policy in `AGENTS.md`, under Documentation.

## Glossary

| Term | Meaning |
| --- | --- |
| Catalog | The paginated collections of discoverable characters and comic editions. |
| Character | A Marvel character represented by an id, name, description, image, and modification date. |
| Story | A narrative record related to a character; it may expose related comics. |
| Comic | An edition discoverable on its own or through a verified character or story relationship. |
| Upstream | Metron, the optional external source of comic metadata. The default catalog reads the bundled snapshot instead. |
| Catalog API | This application's stable `/api/v1` interface; it is not the upstream API. |
| Fresh entry | Cached catalog data within its freshness window. |
| Stale entry | Cached catalog data outside freshness but inside its fallback window. |
| Budget | The configurable limits the application applies to upstream requests. |
