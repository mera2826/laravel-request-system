LAB 10 BLAMELESS INCIDENT REVIEW

Incident:
Simulated database service outage in the isolated Lab 10 environment.

Impact:
The application remained available at the liveness endpoint, but database-dependent readiness checks failed while the database service was stopped.

Detection:
The failure monitor detected two consecutive readiness failures and generated one alert. Duplicate alert notifications were suppressed.

Root cause:
The database service was intentionally stopped to simulate a database outage for the monitoring and incident-response exercise.

Response and recovery:
The database service was restarted. The readiness endpoint returned HTTP 200 and confirmed database connectivity.

Post-recovery verification:
- Application liveness check passed.
- Database readiness check passed.
- MON-RECOVERY-10 request was created successfully.
- Administrator status update succeeded.
- Student access to administrator-only status updates remained restricted.

Lessons learned:
- Separate liveness and readiness checks help identify dependency failures.
- Two consecutive failures reduce unnecessary alerts.
- Recovery must include application-level smoke tests, not only database availability.

Backlog action:
Improve the incident runbook by preparing and reviewing it before future fault-injection exercises.

Documentation note:
This review was prepared after the simulated incident using recorded test evidence.
