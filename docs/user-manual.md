# User Manual (MVP)

The current build focuses on the collaborative planning core: workspaces, boards, table/kanban views, comments, attachments, and member management. Roadmap items (calendar/timeline views, wiki, automations UI, full report builder, etc.) are scaffolded in the backend but not exposed in the UI yet; they are marked as **Coming Soon** below.

## Getting Started
1. Register or log in with email/password (Laravel Breeze).
2. The dashboard displays your active workspace, personal assignments, and latest activity. If you have no workspace yet, you'll be redirected to create one.
3. Use the sidebar workspace switcher to jump between workspaces or create additional ones.

## Workspaces
- Click **Create Workspace** on the Workspaces screen, provide name, description, color, and timezone.
- Owners are automatically added as admins. Invite teammates via email from **Workspace → Members**.
- Roles:
  - **Admin**: manage workspace settings, boards, and members.
  - **Member**: create/edit boards/items.
  - **Viewer**: read-only access.

## Members & Invitations
- Members page lists active users and pending invitations. Change roles via the dropdown or remove members entirely.
- Inviting non-existing users sends an email with an acceptance link. Invites expire after 7 days.
- Accepting an invite requires logging in with the invited email before clicking **Accept invitation**.

## Boards
- Within a workspace, use **Create board** to define board name, icon, color, and default view (table or kanban).
- Default columns (Backlog → Done) are stored per board and can be edited later via settings.
- Every board starts with Table + Kanban views; additional saved views can be created in the board header.

## Items
- Use the **Quick add** form at the top of the board to capture title, status, priority, due date, and description.
- Table view lists all items with sortable columns for status, priority, due date, and assignee.
- Kanban view groups cards by status. Drag & drop is part of the roadmap; for now update status using the card menu or table row.
- Custom fields backend is available and values are persisted, but UI editors for arbitrary field types are coming in the next milestone.

## Comments & Attachments
- Open an item and add comments from the board view (comment drawer) or from the table action menu.
- Upload files (≤10 MB per file) by attaching them to the item; files are stored on the `public` disk with signed URLs.
- Activity log captures item creation and comments; extended history is queued for the Activity module.

## Dashboard
- **Stats**: board count, active items, completions this week, overdue items.
- **My items**: anything assigned to or created by you, sorted by due date.
- **Activity**: rolling feed of recent item/comment events inside the active workspace.
- **Boards widget**: jump to favorite/recent boards.

## Profile & Preferences
- Update name, username, email, timezone, avatar, and notification preferences from **Profile**.
- Password updates and account deletion follow standard Breeze flows.
- Dark mode + theme switching are planned; current release ships the light theme only.

## Notifications
- In-app bell icon surfaces queued alerts (new comments, mentions, due reminders). Email summaries are tied to Laravel notifications and can be enabled per user via config.
- Reminder queue + automation rules are persisted but the scheduler UI is scheduled for the automation milestone (**Coming Soon**).

## Attachments & Storage
- Files upload to `storage/app/public/attachments`. Run `php artisan storage:link` in deployments so signed URLs resolve.
- Attachments can be deleted by board editors or comment authors/admins.

## Templates, Wiki, Reports (**Coming Soon**)
- Database tables and backend models exist for templates, wiki pages, reports, automation rules, time tracking, and share links.
- UI/UX for these modules will be layered in subsequent sprints. Until then, links are hidden to keep navigation focused.

## Troubleshooting
- Permission errors usually mean your role is Viewer; ask a workspace admin for elevated access.
- If dashboards show no data, ensure you have selected a workspace via the sidebar switcher.
- Invitation not received? Check spam or ask an admin to resend from the Members page.
- For storage/queue issues, confirm cron + queue workers are running and the `FILESYSTEM_DISK` + `QUEUE_CONNECTION` env values are configured.

## Keyboard Shortcuts (Current)
- `/` focus search.
- `N` open quick add form on board view (coming soon).
- Dark mode toggle and command palette shortcuts are staged for the next iteration.

