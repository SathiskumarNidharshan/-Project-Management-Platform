# Testing & QA Plan

## Objectives
- Ensure critical workflows (auth, workspace/board/item CRUD, comments, notifications) function across supported browsers.
- Validate RBAC enforcement for Admin/Member/Viewer roles.
- Maintain regression test suite (PHPUnit + Pest, Vue component tests) with CI automation.

## Test Pyramid
1. **Unit Tests (50%)**
   - Model factories, policies, services (automation engine, filters, reminders).
   - Use Pest for expressive syntax.
2. **Feature/Integration Tests (35%)**
   - HTTP tests covering major endpoints (workspace CRUD, board view hydration, item CRUD, comments, attachments, automations, exports queue).
   - Database transactions, Sanctum authentication.
3. **Browser/UI Tests (10%)**
   - Laravel Dusk flows: login, create workspace, add board, switch view, comment, share link.
4. **Manual/Exploratory (5%)**
   - Edge cases, responsive design, accessibility (keyboard nav, ARIA roles).

## Tooling
- PHPUnit/Pest for backend.
- Vue Test Utils + Vitest for component/unit tests.
- Laravel Pint & ESLint for linting.
- GitHub Actions workflow running `composer test`, `npm run build`, `npm run test`.

## Environments
- **Local**: Sail/Docker + SQLite for quick runs.
- **CI**: MySQL service, Redis mock, storage fake.
- **Staging**: Mirror production with sample data for UAT.

## Coverage Targets
- 80%+ coverage on domain services + policies.
- Critical jobs/listeners covered with integration tests.

## Test Cases (Sample)
- Register + login flow (email verification optional).
- Workspace creation, invitation, role update, removal.
- Board template application produces fields/folders/items.
- Custom field creation and validation (unique key, required values).
- Item lifecycle: create, update, reorder, move folder, add comment, attach file, complete.
- Kanban view grouping by status; drag card updates status.
- Calendar view surfaces due dates & supports drag to change date.
- Automation: "If status done → move folder" rule executes via queue.
- Notifications delivered on mention & due date reminder.
- Public share respects read-only scope; unauthorized edit blocked.

## Performance & Reliability Tests
- Seeder generating 10k items per board; ensure API paginated endpoints respond <500ms (local benchmark).
- Queue worker resilience tests (retry/backoff) for notification failures.

## Accessibility Checks
- Run `npm run test:a11y` (pa11y) on dashboard, board view, item modal.
- Manual tab-order verification and color contrast check (WCAG AA).

## Regression Process
- Every feature branch requires unit + feature tests, plus targeted Dusk tests when UI changes.
- Release candidate undergoes smoke test checklist before deployment.

