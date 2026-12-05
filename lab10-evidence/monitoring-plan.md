# LABORATORY 10
# DRIVER/REVIEWER ASSIGNMENT AND MONITORING DESIGN

## 1. Partner Responsibilities

Initial monitoring implementation:

Driver: Althea Mera M. Lascota
Reviewer: Michaela Pauline Deticio

Incident simulation phase (roles exchanged):

Driver: Michaela Pauline Deticio
Reviewer: Althea Mera M. Lascota

The driver implements the monitoring components while the
reviewer checks the implementation and supporting evidence.
Responsibilities are exchanged before the incident simulation.

## 2. Monitoring Concepts

LOGS

Logs are timestamped records of application events, such as
service request creation and administrator status updates.

METRICS

Metrics are numerical measurements used to monitor service
performance, including availability, error rate, and latency.

TRACES

Traces describe the sequence of operations involved in
processing a request across application components.

REQUEST IDENTIFIER

A unique request identifier connects log entries associated
with an individual operation. The database record ID helps
connect different operations involving the same service request.

## 3. Centralized Collection and Sensitive-Data Redaction

Centralized log collection consolidates application and service
logs into one searchable location, making monitoring and
incident investigation easier.

For this local laboratory, evidence is collected from the
Laravel application log. No external centralized logging
platform is claimed as implemented.

Sensitive-data redaction prevents passwords, tokens, personal
information, request descriptions, and credentials from
appearing in monitoring evidence.

Only necessary event information is recorded, including the
timestamp, event name, request identifier, record ID, and
operation outcome.

## 4. Service Monitoring Targets

Sampling interval: 5 seconds
Number of scheduled readiness checks: 20
Request timeout: 5 seconds

Availability SLO:
At least 95% successful readiness checks.

Latency SLO:
At least 95% of successful checks must complete within
500 milliseconds.

Actionable notification:
Two consecutive readiness failures trigger one notification.

Duplicate notification suppression:
Repeated notifications are suppressed until the failure
condition changes or service recovery is detected.

Notification information:
Timestamp, service name, observed failure, and assigned
responder.

## 5. Monitoring Evidence

Structured logging:
request.created
request.status_updated

Health endpoints:
GET /health/live
GET /health/ready

Health checker:
20 scheduled readiness checks at five-second intervals.
