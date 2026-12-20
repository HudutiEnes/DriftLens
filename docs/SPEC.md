# DriftLens - Final Project Specification

## 1. Project Identity

DriftLens is a Cloud Infrastructure Monitoring and Configuration Drift Detection application.

Its purpose is to provide a centralized management interface where authenticated users can register infrastructure resources, monitor their configurations and resource metrics, identify unexpected changes, and investigate potential infrastructure drift.

The project must demonstrate practical Laravel development, backend engineering, database design, authentication, authorization, monitoring integration, and a clean administrative interface.

Laravel/PHP is the primary technology and the main focus of the project.

Python is an additional component responsible for collecting or simulating infrastructure metrics.

## 2. Core Objectives

The completed application must allow users to:

1. Register and manage infrastructure resources.
2. Authenticate securely.
3. Access only resources belonging to their accounts.
4. Monitor infrastructure metrics.
5. Store historical monitoring data.
6. Define expected infrastructure configurations.
7. Detect differences between expected and actual configurations.
8. Generate and manage alerts when drift or abnormal conditions are detected.
9. View infrastructure status through a centralized dashboard.
10. Investigate historical metrics and detected changes.

The application should be demonstrable without requiring expensive cloud infrastructure or real production servers.

## 3. Technology Stack

Primary application:

- PHP
- Laravel 13
- Blade
- Eloquent ORM
- Laravel authentication
- Laravel validation and authorization
- SQLite for the current local development environment

Monitoring component:

- Python
- Linux system metrics collection or simulation
- HTTP communication with the Laravel application

Frontend:

- Blade templates
- HTML and CSS
- JavaScript where necessary
- Responsive administrative interface
- Charts for historical metrics and monitoring statistics

Testing:

- Laravel testing framework
- Feature tests
- Unit tests where appropriate

## 4. Application Architecture

Laravel must remain the central application.

Its responsibilities include:

- Authentication and authorization.
- Resource management.
- Database operations.
- Expected configuration management.
- Receiving monitoring reports.
- Metric storage.
- Drift detection.
- Alert management.
- Dashboard data and presentation.

Python must remain a supporting monitoring component.

Its responsibilities include:

- Collecting or simulating CPU utilization.
- Collecting or simulating memory utilization.
- Collecting or simulating disk utilization.
- Collecting or simulating network metrics where appropriate.
- Reporting collected metrics to Laravel.

The Python component must not replace Laravel's business logic or become the primary application.

## 5. Main Functional Modules

### A. Authentication and User Management

- User registration and login.
- Logout.
- Protected application routes.
- Authenticated dashboard.
- User-resource relationship.
- Resource ownership enforcement.
- Users must not access another user's resources by manually changing resource IDs in URLs or requests.

Use Laravel's existing authentication scaffolding where appropriate.

### B. Infrastructure Resource Management

Users must be able to create, view, update, and delete infrastructure resources.

Resource information should include:

- Name.
- Description.
- Cloud provider.
- Region.
- Operating system.
- CPU cores.
- Memory.
- Storage.
- Resource type.
- Current status.
- Owner.

Supported provider examples:

- AWS.
- Azure.
- GCP.
- Oracle Cloud.
- IBM Cloud.

Resource types may include:

- Virtual machines.
- Databases.
- Storage resources.

Resource CRUD must have proper validation and authorization.

### C. Monitoring and Metrics

The application must store historical monitoring information for registered resources.

Relevant metrics include:

- CPU utilization.
- Memory utilization.
- Disk utilization.
- Network activity where implemented.

Metrics should be associated with their respective resources and timestamps.

The application should support simulated or locally collected metrics so that the complete workflow can be demonstrated.

### D. Configuration Drift Detection

This is one of the defining features of DriftLens.

Users should be able to establish expected infrastructure configurations.

The application compares expected configurations against reported actual configurations.

Examples:

- Expected CPU capacity differs from reported CPU capacity.
- Expected memory differs from actual memory.
- Expected storage configuration changes.
- An expected resource status differs from its reported state.

The system should identify differences and record detected drift.

Drift detection must be explainable. A user should be able to understand:

- What was expected.
- What was actually detected.
- What changed.
- When the difference was detected.
- Which resource was affected.

### E. Alerts

The application should generate alerts when:

- Configuration drift is detected.
- Resource metrics exceed configured thresholds.
- Important monitoring conditions require investigation.

Alerts should contain relevant information, timestamps, resource references, and status.

Users should be able to review and manage alerts.

Avoid building a complicated notification infrastructure.

### F. Dashboard

The dashboard should provide an overview of the user's infrastructure.

It should display:

- Total registered resources.
- Resources grouped by status.
- Healthy and problematic resources.
- Recent monitoring activity.
- CPU and memory trends.
- Recent configuration drift.
- Active alerts.

Use clear charts and statistics rather than overwhelming the interface.

### G. Administrative Interface

The application should provide a consistent, professional interface.

It should include:

- Login and registration.
- Dashboard.
- Resource listing.
- Resource creation and editing.
- Resource details.
- Monitoring history.
- Drift information.
- Alert management.

The interface should be responsive, understandable, and consistent with DriftLens branding.

## 6. Database Expectations

The database should represent the application's actual domain.

Expected entities include:

- User.
- Resource.
- Metric or MetricSnapshot.
- ExpectedConfiguration.
- DriftDetection.
- Alert.

Use appropriate:

- Relationships.
- Foreign keys.
- Database constraints.
- Indexes where useful.
- Migrations.
- Eloquent models.

Avoid unnecessary tables and overcomplicated abstractions.

## 7. Quality Requirements

The final application must demonstrate:

- Correct Laravel MVC structure.
- Clear separation of responsibilities.
- Proper Eloquent relationships.
- Request validation.
- Authentication and authorization.
- Secure resource ownership.
- Reliable database operations.
- Meaningful error handling.
- Test coverage for critical workflows.
- Maintainable code.
- A consistent user interface.

## 8. Documentation and Presentation

The final repository must include:

- A clear README.
- Project description and objectives.
- Technology stack.
- Architecture explanation.
- Database structure.
- Application data flow.
- Installation instructions.
- Environment configuration instructions.
- Monitoring workflow explanation.
- Drift detection explanation.
- Screenshots.
- Architecture diagram.
- Testing instructions.

The project should be explainable during a university evaluation, including why Laravel is used, how the MVC architecture works, how data flows through the application, and how drift detection operates.

## 9. Scope Restrictions

Do not turn DriftLens into an unnecessarily large enterprise platform.

The required scope does not include:

- Kubernetes orchestration.
- Terraform infrastructure provisioning.
- Complex cloud orchestration.
- Real-time streaming infrastructure.
- Complex notification systems.
- A full enterprise monitoring replacement.
- Unnecessary microservices.

Docker, deployment, PostgreSQL, cloud hosting, CI/CD, and external monitoring integrations may be considered separately after the core application is complete.

## 10. Definition of Done

DriftLens is complete when an authenticated user can:

1. Log in.
2. Register infrastructure resources.
3. Manage only their own resources.
4. Receive or generate monitoring metrics.
5. View historical monitoring information.
6. Define expected configurations.
7. Detect configuration differences.
8. Review generated alerts.
9. Understand infrastructure health from the dashboard.

The application must work end-to-end, be tested, documented, and ready for a university demonstration.

The primary evaluation priority is a properly implemented Laravel application, not the number of external technologies integrated.
