# System Architecture

## Tech Stack
- **Backend**: Laravel 10.x, PHP 8.2, Sanctum for API auth, Spatie activity-log, Laravel Scout (optional) for search.
- **Frontend**: Inertia.js + Vue 3 + Vite, Tailwind CSS, Headless UI, Vue Router (inertia-based) and Pinia store for client state.
- **Storage**: MySQL 8 (primary DB), Redis (cache, queues, websockets presence), AWS S3-compatible storage for attachments.
- **Queues & Scheduling**: Laravel Horizon monitoring, jobs for notifications, automations, exports.
- **Real-time**: Laravel Echo + Pusher-compatible server (e.g., Laravel Websockets) powering board updates, notifications, comments.

## High-Level Modules
1. **Identity & Access**: Users, profiles, workspace membership, roles, invitations, policies.
2. **Workspace Core**: Workspaces, Boards, Folders, Items, Custom Fields, Item Views, Filters.
3. **Collaboration**: Comments, Mentions, Attachments, Activity feed, Notifications.
4. **Automation**: Rules engine, scheduled reminders, recurring tasks.
5. **Insights**: Reporting dashboards, chart builder, exports.
6. **Templates & Docs**: Library of board presets, wiki pages, document attachments.
7. **Integrations**: Webhooks, calendar sync, public sharing.

## Application Layers
- **Routes/Controllers**: Thin Inertia + API controllers delegate to Actions/Services.
- **Actions/Services**: Encapsulate business logic (e.g., `CreateBoardAction`, `RunAutomationService`).
- **Domain Models**: Eloquent models w/ relationships, scopes, attribute casts.
- **Policies**: Enforce RBAC + ACL per entity.
- **Events & Listeners**: Broadcast updates (`ItemUpdated`, `CommentCreated`), trigger automations, log activity.
- **Jobs**: Send notifications, run scheduled exports, sync calendar invites.
- **ViewModels/Resources**: Transform data for Inertia responses to keep controllers slim.

## Data Flow Example (Create Item)
1. Vue board view dispatches Inertia POST `/boards/{board}/items`.
2. `BoardItemController@store` validates payload, resolves board, authorizes via policy.
3. Invokes `CreateItemAction` which:
   - Creates base `Item` record.
   - Persists custom field values via `ItemFieldValue` models.
   - Fires `ItemCreated` event.
4. Event listeners queue notifications, update search index, append to activity log.
5. Controller returns updated board payload; Echo broadcast updates other clients.

## View Rendering Strategy
- Global layout contains sidebar (workspaces, favorites), top bar (search, quick add, notifications, profile).
- Board show page fetches aggregated dataset: base fields, custom fields metadata, view configs, filters, grouped stats.
- Each view type (table, kanban, calendar...) is a Vue component receiving normalized props and reusing shared stores for filtering, selection, and inline editing.
- Offline-friendly interactions via optimistic UI and fallback to server truth once response arrives.

## Scalability Considerations
- Board data pagination & chunked hydration (server-sent `items` limited, rest fetched via lazy API endpoints).
- Caching computed aggregates (counts, charts) per workspace.
- Background jobs for heavy operations (exports, automation evaluation, notifications) to keep requests fast.
- Database indexes on foreign keys, slug columns, due_date/status for queries.
- Multi-tenancy boundaries enforced via `workspace_id` scoping on queries & global scopes.

## Security Considerations
- Sanctum SPA tokens, CSRF protection built-in.
- Row-level permissions: `WorkspaceMembership` pivot with role/permissions JSON; board-level sharing uses `BoardShare` records with hashed tokens.
- File uploads stored privately; downloads authorized via signed routes.
- Audit logs stored via dedicated `audit_logs` table with metadata.

## External Integrations (Phase-ready)
- **Calendar**: Webhook endpoints for ICS export + Google Calendar push.
- **Webhooks**: Configurable per workspace events (item.created, item.updated, comment.created).
- **SSO**: SAML/OAuth connectors (design placeholders, not implemented yet but architecture allows guards).

## Deployment Topology
- Containerized services (Docker) or managed services.
- Load balancer → Laravel app servers → MySQL/Redis/S3.
- CI/CD pipeline (GitHub Actions) running tests, Pint, npm build before deploy.

