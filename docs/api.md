# API Documentation (Initial Draft)

The platform exposes a JSON API secured with Laravel Sanctum. SPA requests use XSRF tokens; API tokens are available for integrations. All responses follow `{ data, meta }` envelope. Errors follow RFC 7807 style.

## Auth
| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | /login | Breeze default (Inertia). |
| POST | /register | Breeze default. |
| POST | /logout | Destroy session/token. |
| GET | /api/user | Current authenticated user profile. |
| POST | /api/tokens | Create personal access token. |

## Workspaces
| Method | Endpoint | Notes |
|--------|----------|-------|
| GET | /api/workspaces | List workspaces current user can access. Supports query params `?with=boards,stats`. |
| POST | /api/workspaces | Create workspace `{ name, description, color, timezone }`. |
| GET | /api/workspaces/{workspace} | Returns workspace, members, summary stats. |
| PATCH | /api/workspaces/{workspace} | Update metadata & settings. |
| DELETE | /api/workspaces/{workspace} | Soft delete. |
| POST | /api/workspaces/{workspace}/members | Invite user `{ email, role }`. |
| PATCH | /api/workspaces/{workspace}/members/{user} | Update role or permissions. |
| DELETE | /api/workspaces/{workspace}/members/{user} | Remove member. |

## Boards
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | /api/workspaces/{workspace}/boards | Paginated list, filter by favorites, tags. |
| POST | /api/workspaces/{workspace}/boards | Create new board with defaults + optional template id. |
| GET | /api/boards/{board} | Detailed board (fields, folders, items, views). |
| PATCH | /api/boards/{board} | Update board settings, default view, visibility. |
| DELETE | /api/boards/{board} | Archive board. |
| POST | /api/boards/{board}/favorite | Toggle favorite for current user. |

## Views
| GET | /api/boards/{board}/views | List saved views. |
| POST | /api/boards/{board}/views | Create new view. |
| PATCH | /api/board-views/{view} | Update config. |
| DELETE | /api/board-views/{view} | Remove view. |

## Folders
| POST | /api/boards/{board}/folders | Create folder `{ name, parent_id }`. |
| PATCH | /api/folders/{folder} | Update name, parent, position. |
| DELETE | /api/folders/{folder} | Archive folder (moves child items). |

## Items
| GET | /api/boards/{board}/items | Table feed with filtering & pagination. |
| POST | /api/boards/{board}/items | Create item. Payload includes base fields + `field_values`. |
| GET | /api/items/{item} | Detailed item with comments, history. |
| PATCH | /api/items/{item} | Update base fields + custom values. Supports partial update. |
| DELETE | /api/items/{item} | Soft delete. |
| PATCH | /api/items/bulk | Bulk update (status, assignee, move folder). |

## Comments & Attachments
| POST | /api/items/{item}/comments | `{ body, mentions[] }`. |
| DELETE | /api/comments/{comment} | Remove comment. |
| POST | /api/items/{item}/attachments | Multipart upload. |
| DELETE | /api/attachments/{attachment} | Delete file. |

## Automations
| GET | /api/workspaces/{workspace}/automations |
| POST | /api/workspaces/{workspace}/automations |
| PATCH | /api/automations/{rule} |
| DELETE | /api/automations/{rule} |
| POST | /api/automations/{rule}/run | Manual trigger for debugging.

## Reports
| GET | /api/workspaces/{workspace}/reports/summary | Key metrics. |
| POST | /api/workspaces/{workspace}/reports/chart | Build on-the-fly chart from query. |
| POST | /api/workspaces/{workspace}/exports | Kick off export job. |

## Templates & Wiki
| GET | /api/templates | List system + workspace templates. |
| POST | /api/templates | Create template from existing board. |
| GET | /api/wiki/{page} | Retrieve wiki page tree. |
| POST | /api/workspaces/{workspace}/wiki | Create page. |

## Notifications
| GET | /api/notifications | Paginated notifications. |
| POST | /api/notifications/read | Mark selected as read. |

## Public Share Links
| POST | /api/boards/{board}/share | Create/rotate share link. |
| GET | /share/{token} | Public board/item view (no auth). |

## Error Codes
- `401 Unauthorized`: invalid credentials or expired token.
- `403 Forbidden`: user lacks permission (policy failure).
- `404 Not Found`: entity missing or inaccessible workspace.
- `409 Conflict`: slug already exists, automation running, etc.
- `422 Unprocessable Entity`: validation errors, returned as `{ errors: { field: [msg] } }`.

## Pagination & Filtering
- All list endpoints accept `page` and `per_page` (max 100).
- Filtering uses query params (e.g., `?status=open&assignee_id=...`). Complex filters posted as JSON body for `items.query` endpoint.
- Sorting uses `sort=field` and `direction=asc|desc`.

## Rate Limiting
- Default 120 requests/min per user token; public share endpoints limited to 60/min per IP.

## Webhooks (Future)
- `/api/workspaces/{workspace}/webhooks` to register external endpoints for events (not yet implemented but part of schema).

