<h1 align="center">StartInfinity-Inspired Project Management Platform</h1>

Modern multi-workspace planning hub built with **Laravel 10 + Inertia + Vue 3 + Tailwind CSS**. The goal is to mirror the flexibility of StartInfinity.com—customizable workspaces, dynamic boards, collaboration primitives, and automation-ready backend pieces.

---

## ✨ Highlights

- **Authentication & Profiles**: Laravel Breeze plus avatar, timezone, preferences, and username management.
- **Workspaces & Roles**: unlimited workspaces, role-based access (admin/member/viewer), invite flow with email notifications.
- **Boards & Views**: table + kanban views shipped today; backend already models additional view types for upcoming releases.
- **Items & Fields**: base fields (status, priority, due date, assignee) + unlimited custom fields stored in `fields` / `item_field_values`.
- **Collaboration**: comments, attachments, and activity stream per item.
- **Automations / Reminders / Templates / Wiki**: schema, models, and controllers scaffolded so UI can be layered iteratively.
- **Docs**: requirements, architecture, database schema, API reference, testing plan, deployment checklist, and user manual in `docs/`.

## 🧱 Stack

| Layer | Tech |
| --- | --- |
| Backend | Laravel 10, PHP 8.2, Sanctum, Policies, Notifications |
| Frontend | Inertia + Vue 3, Vite, Tailwind 3, Headless UI, Heroicons, Day.js |
| Data | MySQL/PostgreSQL-compatible schema, Redis-ready queues, S3-compatible storage |
| Tooling | Laravel Pint, PHPUnit, npm scripts, Seeders for demo data |

## 🚀 Quick Start

```bash
# install dependencies
composer install
npm install

# environment
cp .env.example .env
php artisan key:generate

# database + storage
php artisan migrate --seed
php artisan storage:link

# dev servers
php artisan serve
npm run dev
```

Seeds create a demo workspace with `admin@example.com / password` plus sample boards, items, and members.

## 📁 Notable Directories

| Path | Description |
| --- | --- |
| `app/Models` | Complete domain models (workspace, boards, folders, items, comments, attachments, automations, wiki, etc.). |
| `app/Http/Controllers` | Dashboard, workspace management, invitation flow, boards/items/comments, attachments. |
| `app/Policies` | Row-level access control for workspace/board/item/comment. |
| `resources/js` | Inertia SPA (layouts, dashboard, workspace pages, board view, invitation screen). |
| `docs/` | Requirements, architecture, schema diagram, API spec, UI/UX guide, testing plan, deployment guide, user manual. |

## 🧪 Testing & QA

- `php artisan test` – run feature/unit suites (extend with new specs for boards/items/invitations).
- `npm run build` – ensure Vue bundle compiles prior to deployment.
- Manual QA scenarios live in `docs/testing-plan.md`.

## 🔐 Deployment Tips

- Configure database, cache, and queue connections in `.env`.
- Run `php artisan storage:link` so avatars/attachments resolve.
- Queue workers (`php artisan queue:work`) + scheduler (`php artisan schedule:work`) recommended for notifications/automations.
- Serve over HTTPS; Sanctum SPA session relies on secure cookies in production.

## 🔮 Roadmap

- Calendar, timeline, chart, and form views with saved configurations.
- Drag & drop interactions for table rows, kanban columns, and folder trees.
- Inline custom field editors and board-level field management UI.
- Automation builder and execution monitor UI.
- Wiki + template gallery frontend.
- Notification center overlay, dark mode, and command palette.

Contributions welcome—open an issue or PR referencing the architecture + requirements docs for context.
