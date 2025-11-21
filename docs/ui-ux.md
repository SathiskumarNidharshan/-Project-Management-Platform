# UI/UX Notes & Wireframes

## Design Principles
- Minimal, dense, but approachable layout similar to StartInfinity/Notion hybrids.
- Consistent spacing scale (Tailwind 4px grid) and typographic hierarchy (Inter font, rem-based sizing).
- Color-coded entities (workspaces, boards, statuses) with accessible contrast.
- Micro-interactions (hover states, subtle transitions) to reinforce affordances.

## Layout Overview
1. **Global Shell**
   - Left sidebar: workspace switcher, favorites, board list, templates, wiki link.
   - Top bar: search (cmd+k), quick add button, notification bell, user avatar menu, theme toggle.
   - Content area: dynamic based on route (dashboard, board, settings).
2. **Dashboard**
   - Hero area with workspace summary & CTA.
   - Widgets grid: My Tasks, Upcoming Due Dates, Recent Activity, Favorite Boards, Automations.
3. **Board View**
   - Header: board name, view tabs, filters, share button.
   - Secondary toolbar: filter pills, grouping selector, density toggle, export.
   - Content: view component (table/kanban/list/calendar/timeline/form/chart).
   - Right drawer: item details (opens when selecting row/card).
4. **Item Modal**
   - Two-column layout (fields left, activity/comments right).
   - Inline editing, autosave, attachments list, automation log snippet.

## Wireframe References (Textual)
```
+-----------------------------------------------------------------------------------+
| Sidebar | Topbar (Search | Quick Add | Notifications | Profile)                  |
|---------+-------------------------------------------------------------- ---------|
| WS 1    | Dashboard:                                                      CTA    |
| WS 2    | [Widget Grid showing stats / tasks / boards / activity cards]         |
| ...     |                                                                   ... |
+-----------------------------------------------------------------------------------+
```

### Kanban View
```
Board Header  [Table][Kanban][Calendar][Timeline][Form][Chart]
Filters: [Status:Any] [Assignee:Me] [Due:This Week]     View Options

| Todo            | In Progress     | Review          | Done             |
|-----------------|-----------------|-----------------|------------------|
| Card #1         | Card #4         | Card #7         | Card #9          |
| Card #2         | Card #5         | Card #8         |                  |
| Card #3         | Card #6         |                 |                  |
```

### Calendar View
Monthly grid w/ pill events; drag to change due date; right drawer lists unscheduled items.

### Timeline View
Horizontal Gantt bars grouped by folder or assignee; zoom controls (Week/Month/Quarter).

### Form View
Public-friendly form mapping to board fields; shareable link, CAPTCHA option.

### Chart Builder
- Panel with dataset selector, group by field, metric (count/sum/avg), chart type (bar, line, pie, funnel).
- Preview area with download/export controls.

## Accessibility
- All actionable controls >44px touch target.
- Visible focus rings, skip-to-content link.
- Color-blind safe palette for statuses (use icons + text).

## Interaction Patterns
- Drag & drop using `vuedraggable` (table rows reorder, kanban columns, folder tree).
- Keyboard shortcuts: `N` new item, `F` focus search, `V` cycle views, `Cmd+K` command palette.
- Toast notifications for saves/errors using Vue store.

## Dark Mode
- Tailwind theming via CSS variables toggled on `<html>` class.
- Colors defined in `tailwind.config.js` with `light`/`dark` tokens.

