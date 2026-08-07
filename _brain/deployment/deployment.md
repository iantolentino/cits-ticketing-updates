# DEPLOYMENT PLAN

## Target Platform
cPanel shared hosting; local verification copy at `C:\xampp\htdocs\escalations.stratastaffglobal.com`

## Deployment Strategy
Direct file deployment through cPanel/File Manager or the hosting file transfer workflow.

## CI/CD Pipeline
Manual; no repository metadata or CI pipeline was found in the fresh copy.

## Deployment Steps
1. Back up the current cPanel files and database.
2. Upload only the changed plugin files.
3. Run PHP syntax checks locally before upload.
4. Test Export with no dates, a valid date range, and an invalid range as an authorized agent.
5. Confirm the CSV contains configured columns and only matching tickets.

## Rollback Plan
Restore the backed-up versions of the changed plugin files, then retest the SupportCandy ticket dashboard and export action.

## Health Checks
- App responds at the site URL.
- WordPress login works.
- SupportCandy ticket dashboard loads.
- Export downloads a CSV and respects the selected date range.
