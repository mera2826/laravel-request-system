LAB 10 INCIDENT RESPONSE RUNBOOK

Documentation status:
Reconstructed after the incident simulation from the actions performed.

Environment:
Private Lab 10 Docker Compose project
Application: http://127.0.0.1:8083
Database: laravel_request_lab10_db

Incident scenario:
Simulated database service outage in the isolated Lab 10 environment.

Detection:
1. Check /health/live to verify application liveness.
2. Check /health/ready to verify database readiness.
3. Treat HTTP 503 as a database readiness failure.
4. Run the failure monitor.
5. Trigger an alert after two consecutive failures.

Response:
1. Notify the assigned incident responder and reviewer.
2. Stop test writes during investigation.
3. Preserve sanitized logs and alert evidence.
4. Check the database container status.
5. Restore the database service.
6. Verify database readiness returns HTTP 200.
7. Perform post-recovery smoke tests.

Fault injection actually performed:
docker compose -p laravel-request-system-lab10 --env-file .env.container stop db

Restoration actually performed:
docker compose -p laravel-request-system-lab10 --env-file .env.container start db

Verified results:
- Readiness returned HTTP 503 during the database outage.
- Alert generated after two consecutive failures.
- Duplicate alert was suppressed.
- Readiness returned HTTP 200 after database recovery.

Safety:
Only the private Lab 10 test database was used.
No production database was affected.
No credentials, passwords, or tokens are included.
