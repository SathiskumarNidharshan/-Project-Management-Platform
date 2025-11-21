# Database Schema

## Entity Overview
| Table | Purpose |
|-------|---------|
| users | Authentication, profile metadata. |
| profiles | Optional extended profile + preferences (dark mode, timezone). |
| workspaces | Tenant boundary w/ owner + settings. |
| workspace_user | Pivot linking users to workspaces with role + permissions JSON. |
| boards | Collections of items/tasks inside a workspace. |
| board_views | Saved views per board (table/kanban/calendar/etc.). |
| folders | Hierarchical grouping inside boards. |
| items | Core records/tasks. |
| fields | Custom field definitions scoped to a board. |
| field_options | Options for select/multi-select fields. |
| item_field_values | Actual values per item+field. |
| comments | Collaboration threads per item. |
| comment_mentions | Resolved mentions for notifications. |
| attachments | Files linked to items or comments. |
| activities | Immutable audit/activity log. |
| notifications | In-app notifications queue. |
| automation_rules | Configured automations per workspace. |
| automation_runs | Execution log for automations. |
| reminders | Due date/reminder queue items. |
| templates | Board/item templates + metadata. |
| wiki_pages | Workspace docs/wiki entries. |
| board_shares | Public share links + permissions. |
| time_entries | Optional time tracking per item+user. |

## Key Table Definitions

### workspaces
- id (uuid)
- owner_id → users.id
- name, slug, description, color, timezone
- settings (json: theme, modules toggles)
- created_at, updated_at

### workspace_user (pivot)
- id
- workspace_id → workspaces.id
- user_id → users.id
- role (enum: admin, member, viewer)
- permissions (json overrides: can_manage_templates, can_invite, etc.)
- last_seen_at

### boards
- id (uuid)
- workspace_id → workspaces.id
- name, icon, description, color
- visibility (enum: private, workspace, public)
- default_view_type (enum)
- position (int)
- settings (json: swimlanes, grouping, chart presets)

### board_views
- id
- board_id → boards.id
- type (table/list/kanban/calendar/timeline/form/chart)
- name
- config (json: columns, filters, sort, grouping, timeframe)
- is_default (bool)

### folders
- id
- board_id → boards.id
- parent_id → folders.id nullable
- name, position, color
- is_collapsed (bool)

### items
- id (uuid)
- board_id → boards.id
- folder_id → folders.id nullable
- created_by → users.id
- title
- status (enum), priority, assignee_id → users.id
- start_date, due_date, completed_at
- effort (decimal), progress (int)
- position (int)
- metadata (json: tags, dependencies)

### fields
- id
- board_id
- name, key, type (text, textarea, number, currency, percent, date, datetime, select, multi_select, checkbox, link, attachment, user, formula, rollup)
- description
- config (json: min/max, format, reference board, etc.)
- is_required, is_primary, is_hidden
- order

### field_options
- id
- field_id
- label, value, color, position

### item_field_values
- id
- item_id
- field_id
- value_text
- value_number
- value_date
- value_json
- (Indexed to support queries)

### comments
- id
- item_id → items.id
- user_id → users.id
- body (markdown)
- rich_context (json: attachments inline, reactions)

### attachments
- id
- attachable_type, attachable_id (morph to item/comment/wiki)
- user_id
- file_name, mime_type, size
- disk, path
- metadata (json: image dimensions, doc type)

### activities
- id
- workspace_id
- board_id nullable
- user_id nullable (system automation)
- action (string) e.g., `item.updated`
- subject_type, subject_id
- properties (json diff)

### notifications
- id
- user_id
- type, data json, read_at, sent_at

### automation_rules
- id
- workspace_id
- name, description
- trigger (json: type, params), conditions (json), actions (json)
- is_active, last_run_at

### templates
- id
- workspace_id nullable (null = global system template)
- type (board/item)
- name, description, payload json (structure + fields)
- tags

### wiki_pages
- id
- workspace_id
- parent_id
- title, slug, content (markdown), summary
- visibility, position

### board_shares
- id
- board_id
- token, password_hash nullable
- permissions json (can_comment, can_export)
- expires_at

### time_entries
- id
- item_id, user_id
- started_at, ended_at, duration_minutes
- notes

## Relationships Diagram (Textual)
- `Workspace hasMany Boards, hasMany Members (Users through workspace_user)`
- `Board belongsTo Workspace, hasMany Folders, Items, Fields, Views`
- `Folder belongsTo Board, hasMany Children, hasMany Items`
- `Item belongsTo Board, belongsTo Folder, belongsTo User (assignee)`
- `Field belongsTo Board, hasMany FieldOptions, hasMany ItemFieldValues`
- `Comment belongsTo Item & User; hasMany Attachments`
- `AutomationRule belongsTo Workspace; hasMany AutomationRuns`
- `Template belongsTo Workspace (optional)`

## Indexing Strategy
- Unique indexes on `workspaces.slug`, `boards.workspace_id + slug`.
- Composite indexes for `items.board_id + status`, `items.assignee_id + due_date`.
- GIN/JSON indexes on `fields.config` if using PostgreSQL; for MySQL use generated columns when needed.
- Full text indexes on `items.title`, `comments.body`, `wiki_pages.content` to power global search.

## Data Retention & Soft Deletes
- Soft deletes on workspaces, boards, folders, items, comments, wiki pages.
- Attachments are deleted (or archived) via queued jobs to avoid blocking requests.
- Activity log retained indefinitely; archiving strategy can move >12 month records to cold storage.

