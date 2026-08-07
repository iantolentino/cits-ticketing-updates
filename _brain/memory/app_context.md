# APP CONTEXT

## Project Name
Escalations Strata Staff Global

## Project Type
Internal web-based ticketing and escalation tool

## Domain
Support ticket and escalation management

## Target Users
SupportCandy agents and registered customers who create, manage, filter, and export support tickets.

## Core Workflow
1. A customer submits a support ticket.
2. Agents view, filter, assign, update, and close tickets in the ticket dashboard.
3. Authorized users export the current ticket view to CSV.

## Key Features (MVP)
- [x] Support ticket creation and management through SupportCandy.
- [x] Agent/customer ticket-list views and filtering.
- [x] Existing CSV export with configurable export columns.
- [x] CSV export date range filtering by ticket creation date.

## Tech Stack
| Layer | Technology |
|---|---|
| Language | PHP, JavaScript |
| Framework | WordPress with SupportCandy |
| Database | WordPress/MySQL via SupportCandy tables |
| Cache | Not identified in this copy |
| Auth | WordPress and SupportCandy roles/permissions |
| Hosting | cPanel deployment; local copy served by XAMPP |

## Expected Scale
Small internal team; exact user and ticket volume is not yet documented.

## Hard Constraints
Preserve the deployed SupportCandy system and make surgical changes; do not rewrite the platform.

## Current Phase
MVP maintenance
