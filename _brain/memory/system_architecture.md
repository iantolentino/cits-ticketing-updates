# SYSTEM ARCHITECTURE

## Architecture Pattern
WordPress modular monolith with SupportCandy plugins

## Layer Map
| Layer | Technology | Responsibility |
|---|---|---|
| Frontend | SupportCandy ticket-list UI and plugin JavaScript | Dashboard interaction and export trigger |
| Backend | WordPress/PHP plugins | Ticket queries, permissions, CSV generation |
| Database | MySQL via WordPress and SupportCandy models | Tickets and custom fields |
| Cache | Not identified | No application cache added |
| Queue | WordPress cron | Existing export-file cleanup hook |
| Auth | WordPress and SupportCandy current-user/role checks | Authorizes ticket access and export |

## Data Flow
Dashboard Export action -> `public.js` collects optional dates -> WordPress AJAX action `wpsc_get_export_tickets` -> SupportCandy ticket query with current dashboard filters plus optional `date_created` bounds -> temporary CSV file -> nonce-protected download URL.

## External Integrations
SupportCandy; WordPress plugins include SMTP, security, page-builder, backup, reports, and export add-ons.

## Scaling Strategy
Keep changes inside existing plugins or a dedicated site plugin; retain SupportCandy query and permission paths. Revisit asynchronous export generation if ticket volume makes synchronous CSV generation slow.

## Known Risks
CSV export loads all matching tickets into the current request; monitor export duration and memory as ticket volume grows. Deployment is currently a cPanel file/database copy without documented staging automation.
