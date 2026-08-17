# OCTAVIA — PRODUCTION LARAVEL MONOLITH

You are acting as a **Principal Laravel Architect, Staff Backend Engineer, Database Architect, DevOps Engineer, and Security Engineer**.

You are building **Octavia**, a production-grade developer mentorship and learning platform.

The application must be designed from the beginning to support **large numbers of concurrent users** without hanging, timing out, exhausting PHP workers, or creating database bottlenecks.

The primary engineering priority is:

> **SCALABILITY FIRST**

The second priority is:

> **RELIABILITY**

The third priority is:

> **MAINTAINABILITY**

The fourth priority is:

> **FEATURE COMPLETENESS**

Do not sacrifice architecture and performance for speed of implementation.

---

# 1. PRODUCT

Octavia is a mentorship and learning platform for software developers.

The core philosophy is:

> Learn → Practice → Build → Get Feedback → Improve → Become a Professional Developer

The platform must support:

* Structured courses
* Learning paths
* Video lessons
* Written lessons
* Quizzes
* Assignments
* Projects
* Interactive coding exercises
* Progress tracking
* Mentor/student relationships
* Direct messaging
* Mentor feedback
* Code reviews
* Live mentorship sessions
* Community discussions
* Notifications
* Student profiles
* Certificates
* Payments
* Analytics
* Administration

The application is initially a **Laravel monolith**.

Do NOT create separate microservices unless absolutely required.

However, the monolith must be designed so that expensive workloads can be moved to workers or separate infrastructure later without changing the core domain architecture.

---

# 2. CORE ARCHITECTURE PRINCIPLE

Use a:

**Modular Monolith**

Architecture.

The application remains one Laravel codebase and one deployable application, but domain boundaries must be clearly separated.

Suggested domains:

app/
Domain/
Identity/
Learning/
Courses/
Assessments/
Assignments/
Projects/
Coding/
Mentorship/
Messaging/
Community/
Notifications/
Payments/
Certificates/
Analytics/
Media/
Administration/

Do not place all business logic directly inside controllers.

Controllers should be thin.

Use:

* Actions
* Services
* Domain models
* DTOs where useful
* Policies
* Events
* Listeners
* Jobs
* Repositories only where they provide real value

Avoid unnecessary abstraction.

---

# 3. TECHNOLOGY STACK

Use the latest stable Laravel version compatible with the project's environment.

Use:

* PHP 8.3+
* Laravel
* MySQL 8+
* Redis
* Laravel Horizon
* Laravel Queue
* Laravel Reverb for realtime functionality where appropriate
* Laravel Sanctum if API authentication is required
* Vite
* TypeScript
* Tailwind CSS
* Blade + Livewire where appropriate

For frontend architecture, prefer:

* Blade
* Livewire
* Alpine.js
* TypeScript where client-side complexity genuinely requires it

Do not create an unnecessary SPA.

The application should remain a Laravel monolith.

---

# 4. SCALABILITY REQUIREMENTS

This is the most important section.

Design the application so that the web tier can eventually run as:

Application Server 1
Application Server 2
Application Server 3
Application Server N

behind a load balancer.

Therefore:

## DO NOT store application state locally.

Do not depend on:

* local session files
* local uploaded files
* local temporary state
* local cache
* local websocket assumptions

Use:

### Sessions

Redis or database-backed sessions.

Prefer Redis.

### Cache

Redis.

### Queue

Redis.

### Files

Object storage such as S3-compatible storage.

Never assume the local filesystem is permanent production storage.

### Realtime

Laravel Reverb with Redis-backed scaling considerations.

---

# 5. DATABASE ARCHITECTURE

MySQL must be designed for high concurrency.

Every major table must be properly indexed.

Avoid:

* N+1 queries
* unindexed foreign keys
* unnecessary joins
* SELECT *
* huge result sets
* loading entire relationships into memory
* offset pagination on large tables where cursor pagination is more appropriate

Use:

* eager loading
* lazy eager loading where appropriate
* query scopes
* cursor pagination
* chunking
* bulk inserts
* bulk updates
* database transactions

Use UUID/ULID identifiers where appropriate.

Prefer ULIDs for public-facing entity identifiers where appropriate.

Do not expose sequential database IDs unnecessarily.

---

# 6. DATABASE ENTITIES

Design a normalized but practical schema.

Core entities should include:

## Users

users

* id
* name
* email
* password
* avatar
* bio
* timezone
* status
* last_active_at
* email_verified_at
* timestamps

Roles and permissions should be handled cleanly.

Support:

* learner
* mentor
* administrator
* instructor
* moderator

A user may eventually have multiple roles.

---

# 7. COURSES

Courses must support:

courses

learning_paths

course_modules

lessons

lesson_resources

lesson_videos

lesson_attachments

course_enrollments

lesson_progress

course_progress

course_reviews

course_categories

course_tags

Courses should support:

* Draft
* Review
* Published
* Archived

Lessons should support:

* Video
* Text
* Code
* Quiz
* Assignment
* Project
* Resource

---

# 8. LEARNING PATHS

A learning path is a structured journey.

Example:

Backend Engineering

```
PHP Fundamentals
    Course
    Course

Laravel
    Course
    Course

APIs
    Course

Databases
    Course

Deployment
    Course
```

Learning paths must support ordering and prerequisites.

Track learner progress through the complete learning path.

---

# 9. COURSE PROGRESS

Progress tracking must be efficient.

Do not calculate entire course progress from hundreds of database queries every time a dashboard loads.

Maintain appropriate aggregate/progress records.

For example:

course_progress

* user_id
* course_id
* completed_lessons
* total_lessons
* progress_percentage
* last_lesson_id
* started_at
* completed_at
* last_accessed_at

Update aggregates asynchronously where appropriate.

Avoid expensive synchronous calculations during normal page requests.

---

# 10. VIDEO ARCHITECTURE

Videos must NOT be streamed through Laravel/PHP.

Laravel should manage:

* metadata
* authorization
* signed URLs
* progress tracking

Actual video delivery should use object storage/CDN/video infrastructure.

Example:

Browser
→ CDN/Object Storage

Laravel only handles:

* authentication
* authorization
* signed URL generation
* progress events

Do not send large video files through PHP workers.

---

# 11. MEDIA

Use Laravel filesystem abstraction.

Support S3-compatible storage.

Store metadata in database.

Example:

media

* id
* owner_id
* disk
* path
* mime_type
* size
* original_name
* visibility
* metadata
* timestamps

Large files must be uploaded directly to object storage where practical using presigned uploads.

---

# 12. ASSIGNMENTS

Assignments should support:

* title
* description
* instructions
* requirements
* deadline
* max_score
* difficulty
* estimated_minutes
* attachments

Learners can submit:

* text
* GitHub repository
* URL
* files
* code
* screenshots

Assignment submissions should have statuses:

* Draft
* Submitted
* Under Review
* Reviewed
* Resubmission Required
* Approved

---

# 13. QUIZZES

Support:

* multiple choice
* multiple select
* true/false
* code questions
* short answers

Entities:

quizzes

quiz_questions

quiz_options

quiz_attempts

quiz_answers

quiz_results

Do not perform expensive result calculations synchronously if unnecessary.

---

# 14. INTERACTIVE CODE ENVIRONMENT

The platform should support code-along experiences.

IMPORTANT:

Do NOT execute arbitrary learner code directly inside the Laravel web process.

This is both a scalability and security problem.

The coding system must be isolated.

Design a Coding Execution abstraction:

CodeExecutionService

with an interface allowing future implementations such as:

* Docker worker
* isolated execution server
* sandbox provider
* Kubernetes job
* external code execution service

The Laravel application should:

1. Receive submission.
2. Validate it.
3. Store submission.
4. Dispatch execution job.
5. Worker executes code in isolated environment.
6. Result is stored.
7. Client receives status/result.

Never execute untrusted user code inside PHP-FPM.

Never execute shell commands from a web request.

---

# 15. DIRECT MESSAGING

Direct messaging is a core feature.

Learners must be able to communicate directly with:

* mentors
* instructors
* administrators where permitted

Support:

* one-to-one conversations
* group conversations
* cohort conversations

Entities:

conversations

conversation_participants

messages

message_attachments

message_reads

Support:

* text
* code snippets
* files
* images
* links

Messages should use realtime delivery where appropriate.

Use:

Laravel Reverb
+
Redis
+
broadcasting

However, sending a message must remain reliable even if realtime delivery temporarily fails.

Persist message first.

Then broadcast event.

Realtime must never be the source of truth.

---

# 16. MESSAGE SCALABILITY

Do not load an entire conversation.

Use cursor pagination.

Example:

GET /messages?before=<cursor>

Load recent messages first.

Lazy load older messages.

Index:

conversation_id

created_at

sender_id

Use composite indexes where appropriate.

Unread counts should not require scanning the entire messages table.

Maintain appropriate unread/read state.

---

# 17. NOTIFICATIONS

Support:

* database notifications
* email notifications
* realtime notifications

Do not send emails synchronously during HTTP requests.

Use queues.

Examples:

AssignmentSubmitted
→ Queue notification

MentorSentMessage
→ Queue notification

CourseCompleted
→ Queue certificate generation

Do not block the user's HTTP request.

---

# 18. QUEUES

Use Redis queues and Laravel Horizon.

Create dedicated queues.

Example:

high

default

notifications

emails

media

analytics

coding

reports

Do not allow heavy jobs to block normal application jobs.

Use separate worker processes for expensive workloads.

Jobs must be:

* retryable
* idempotent
* observable
* timeout controlled

Use backoff strategies.

Handle failed jobs properly.

---

# 19. ADMIN DASHBOARD

Create a complete administration area.

Admin capabilities:

* Users
* Mentors
* Learners
* Courses
* Learning paths
* Modules
* Lessons
* Videos
* Assignments
* Quizzes
* Projects
* Code exercises
* Mentorship
* Messages
* Community
* Payments
* Certificates
* Analytics
* Notifications
* Settings

Admin operations must be protected by policies/permissions.

Never rely only on frontend authorization.

---

# 20. MENTORSHIP

Mentors should have:

* mentor profile
* expertise
* bio
* availability
* assigned learners
* sessions
* reviews
* ratings

Learners should have:

* assigned mentor
* mentor sessions
* feedback
* code reviews
* questions
* messages

Support mentor assignment.

Do not hardcode a one-mentor-per-student assumption.

A learner may eventually have multiple mentors.

---

# 21. LIVE SESSIONS

Create:

mentor_sessions

Support:

* scheduled_at
* duration
* mentor
* participants
* meeting URL
* status
* notes

Statuses:

Scheduled
Completed
Cancelled
No Show

Do not build video conferencing infrastructure initially.

Store external meeting URLs.

Architecture should allow future integration with:

* Zoom
* Google Meet
* Microsoft Teams

---

# 22. COMMUNITY

Create community functionality.

Entities:

posts

comments

reactions

bookmarks

tags

categories

Support:

* technical questions
* course discussions
* project showcase
* career discussions
* announcements

Use pagination.

Do not load huge discussion threads synchronously.

---

# 23. SEARCH

Design search so it can initially use MySQL but can later move to:

* Meilisearch
* Typesense
* Elasticsearch/OpenSearch

Do not tightly couple business logic to one search engine.

Search:

* courses
* lessons
* mentors
* community posts
* projects

---

# 24. CACHING

Cache frequently accessed data.

Examples:

* published course metadata
* learning paths
* categories
* popular courses
* configuration
* public mentor profiles

Use cache tags where supported.

Define cache invalidation carefully.

Never cache personalized data without correct user-specific keys.

Avoid cache stampedes.

Use locks where appropriate.

---

# 25. RATE LIMITING

Implement rate limiting for:

* authentication
* password reset
* messaging
* assignment submissions
* code execution
* API requests
* search
* community posting

Different endpoints should have different limits.

Never use a single global rate limit.

---

# 26. API DESIGN

Even though this is a monolith, expose a clean internal API architecture where appropriate.

Use versioning:

/api/v1/...

Keep API resources consistent.

Use Laravel API Resources.

Do not expose internal database structures directly.

Use request validation.

Use policies.

Use consistent error responses.

---

# 27. SECURITY

Security is mandatory.

Implement:

* CSRF protection
* XSS protection
* SQL injection protection
* authorization policies
* role/permission checks
* rate limiting
* secure password hashing
* email verification
* secure password reset
* session security
* signed URLs
* upload validation
* MIME validation
* file size limits
* authorization for media
* audit logs

Never trust client-provided:

* user IDs
* roles
* scores
* progress
* prices
* permissions

All sensitive state must be validated server-side.

---

# 28. OBSERVABILITY

Production scalability requires visibility.

Implement:

* structured logging
* error tracking
* queue monitoring
* Horizon
* slow query monitoring
* application metrics
* health checks

Create:

GET /health

and optionally:

GET /ready

Health checks should verify critical dependencies.

Do not expose sensitive infrastructure information.

---

# 29. DATABASE PERFORMANCE

During development, actively monitor queries.

Use Laravel Telescope in local/staging environments where appropriate.

Identify:

* N+1 queries
* slow queries
* duplicate queries
* excessive queries

Set reasonable database timeouts.

Use connection pooling where supported by infrastructure.

Never perform expensive reports on normal request workers.

Reports should run through queues.

---

# 30. PAGINATION

All potentially large collections must be paginated.

Never return unlimited:

* messages
* users
* courses
* assignments
* submissions
* community posts
* notifications
* analytics records

Use cursor pagination for large time-ordered datasets.

---

# 31. ANALYTICS

Do not calculate large analytics datasets on every dashboard request.

Create aggregation strategies.

For example:

daily_user_statistics

daily_course_statistics

daily_learning_statistics

daily_revenue_statistics

Heavy analytics should run through scheduled jobs.

The admin dashboard should primarily read aggregated data.

---

# 32. EVENTS

Use domain/application events for decoupling.

Examples:

UserRegistered

CourseEnrolled

LessonCompleted

CourseCompleted

AssignmentSubmitted

AssignmentReviewed

QuizCompleted

MentorAssigned

MessageSent

ProjectSubmitted

CertificateIssued

Do not make event listeners perform heavy work synchronously.

Use queued listeners when appropriate.

---

# 33. TRANSACTIONS

Use database transactions for operations that require atomicity.

Examples:

Course enrollment

Assignment submission

Payment completion

Certificate issuance

Mentor assignment

Message creation where related records must remain consistent

Do not keep transactions open while performing:

* API calls
* file uploads
* emails
* long computations

Keep transactions short.

---

# 34. PAYMENTS

Design payment architecture to support:

* course purchases
* subscriptions
* mentorship
* cohorts

Initially support Paystack.

Use webhook-driven payment confirmation.

Never trust frontend payment success.

Payment flow:

Payment initiated

→ Paystack

→ Webhook

→ Verify signature

→ Verify transaction

→ Database transaction

→ Fulfill purchase

→ Queue notification

Webhook handlers must be idempotent.

---

# 35. TESTING

Build tests from the beginning.

Use:

* PHPUnit/Pest
* Feature tests
* Unit tests
* Integration tests

Critical functionality must have automated tests.

Test:

Authentication

Authorization

Course enrollment

Progress tracking

Assignments

Quiz scoring

Messaging

Mentor assignment

Payments

Webhooks

Notifications

Rate limiting

Security-sensitive operations

---

# 36. LOAD TESTING

Create a load-testing strategy.

Use tools such as:

* k6
* Apache JMeter
* Artillery

Test scenarios including:

100 concurrent users

500 concurrent users

1,000 concurrent users

5,000 concurrent users

Do not assume the application can handle these numbers.

Measure:

* requests per second
* response time
* p95 latency
* p99 latency
* database CPU
* database connections
* Redis usage
* queue depth
* PHP worker utilization
* error rate

Identify bottlenecks.

---

# 37. FRONTEND PERFORMANCE

Optimize the browser application.

Use:

* lazy loading
* pagination
* deferred loading
* optimized images
* responsive images
* CDN
* asset caching
* code splitting where appropriate

Do not render huge lists.

Do not send unnecessary data from Laravel to the browser.

---

# 38. DEPLOYMENT ARCHITECTURE

Design production deployment for:

Load Balancer

```
    ↓
```

Application Server 1
Application Server 2
Application Server N

```
    ↓
```

Redis

```
    ↓
```

MySQL

```
    ↓
```

Object Storage/CDN

```
    ↓
```

Queue Workers

```
    ↓
```

Laravel Horizon

```
    ↓
```

Realtime infrastructure

The Laravel application must remain stateless.

---

# 39. ENVIRONMENT CONFIGURATION

Support:

.env

.env.example

Never commit secrets.

Configuration should support:

local

testing

staging

production

Use environment variables for:

database

Redis

storage

mail

payments

realtime

third-party services

---

# 40. DOCKER

Provide production-ready Docker configuration.

Services should include appropriate containers for:

* PHP/Laravel
* Nginx
* MySQL
* Redis
* Queue worker
* Horizon
* Reverb

Development should be easy to start.

Provide:

docker-compose.yml

and clear setup documentation.

Do not unnecessarily containerize every small component.

---

# 41. CI/CD

Create CI/CD configuration.

Pipeline:

1. Install dependencies
2. Static analysis
3. Code style
4. Tests
5. Build assets
6. Security checks
7. Build Docker image
8. Deploy

Deployment must support zero/minimal downtime.

---

# 42. DATABASE MIGRATIONS

Every database change must be represented by migrations.

Do not manually modify production schemas.

Seed realistic development data.

Create factories for:

* users
* courses
* modules
* lessons
* assignments
* quizzes
* mentors
* messages
* projects
* community posts

Create a DemoSeeder.

---

# 43. ADMIN CONTENT BUILDER

Build a powerful course content management interface.

Admin should be able to visually construct:

Learning Path

→ Course

→ Module

→ Lesson

→ Content

→ Assessment

→ Project

Support drag-and-drop ordering where practical.

Content should be versionable where appropriate.

---

# 44. USER EXPERIENCE

The student dashboard should answer:

"What should I do next?"

The dashboard should prominently show:

Current course

Current lesson

Progress

Next assignment

Upcoming mentor session

Unread mentor messages

Recommended next action

---

# 45. DIRECT CHAT UX

Messages should be a first-class feature.

Navigation:

Dashboard

My Learning

Practice

Projects

Mentorship

Messages

Community

Profile

Unread message counts must update efficiently.

Do not poll the database aggressively.

Use realtime events where appropriate.

---

# 46. CODE QUALITY

Follow:

* PSR standards
* Laravel conventions
* SOLID principles where appropriate
* clear naming
* small focused classes
* thin controllers
* meaningful domain boundaries

Avoid:

* giant controllers
* giant models
* God services
* static utility abuse
* duplicated business logic
* premature microservices
* unnecessary repository patterns

---

# 47. DOCUMENTATION

Create:

README.md

ARCHITECTURE.md

SCALABILITY.md

SECURITY.md

DEPLOYMENT.md

DATABASE.md

QUEUE_ARCHITECTURE.md

REALTIME.md

CODING_EXECUTION.md

API.md

TESTING.md

Explain architectural decisions.

Especially document:

* why Redis is used
* queue architecture
* database indexing
* horizontal scaling
* object storage
* realtime architecture
* code execution isolation
* caching strategy

---

# 48. DEVELOPMENT WORKFLOW

Do NOT attempt to build everything blindly in one pass.

Work incrementally.

First create:

1. Architecture
2. Database design
3. Authentication
4. Roles/permissions
5. Core layout
6. Course system
7. Learning progress
8. Assignments
9. Quizzes
10. Projects
11. Mentorship
12. Messaging
13. Community
14. Admin
15. Payments
16. Analytics
17. Coding execution
18. Realtime
19. Performance optimization
20. Testing
21. Deployment

After each major phase:

* run tests
* inspect database queries
* inspect architecture
* fix performance problems
* commit changes

Do not move forward while foundational architecture is broken.

---

# 49. GIT WORKFLOW

Use meaningful commits.

Examples:

feat(auth): implement authentication

feat(courses): add course management

feat(progress): implement lesson progress tracking

feat(messaging): implement direct messaging

perf(progress): optimize course progress queries

fix(assignments): prevent duplicate submissions

Never make massive meaningless commits.

---

# 50. IMPORTANT PERFORMANCE RULE

Before implementing any feature, ask:

1. Will this execute on every request?
2. Does it query the database?
3. Can this be cached?
4. Can this be asynchronous?
5. Can this be paginated?
6. Can this create an N+1 problem?
7. Can this block a PHP worker?
8. Will this work if 10,000 users perform it simultaneously?
9. Can this work across multiple application servers?
10. What happens if Redis is temporarily unavailable?
11. What happens if a queue worker crashes?
12. What happens if the request is retried?

Design accordingly.

---

# 51. CRITICAL RULES

NEVER:

* execute user code inside PHP-FPM
* process videos through Laravel
* send emails synchronously
* perform large analytics queries on dashboard requests
* load entire conversations
* calculate expensive progress repeatedly
* store production uploads permanently on local disk
* rely on local server state
* trust client-side permissions
* trust payment callbacks without verification
* expose private media without authorization
* perform expensive work inside HTTP requests
* introduce microservices just because the system is expected to scale

---

# 52. INITIAL MVP

Although the architecture must be production-ready, prioritize the initial usable product.

MVP should include:

Authentication

User profiles

Roles

Course management

Learning paths

Modules

Lessons

Video lessons

Text lessons

Course enrollment

Progress tracking

Assignments

Quizzes

Projects

Mentor profiles

Mentor assignment

Direct messaging

Notifications

Admin dashboard

Basic analytics

Payment integration

Responsive student interface

Do not implement advanced AI features initially.

Do not implement a complex coding sandbox in the first iteration unless the execution architecture can be safely isolated.

---

# 53. FUTURE FEATURES

Keep the architecture ready for:

AI learning assistant

AI code review

AI mentor assistant

Automated code assessment

Certificates

Subscriptions

Cohorts

Live classes

Calendar integration

Advanced coding environments

Multiple instructors

Mentor marketplace

Enterprise learning

Organization accounts

Team learning

Corporate training

Mobile applications consuming the API

---

# 54. FINAL ENGINEERING EXPECTATION

Do not optimize for:

"How quickly can I produce a demo?"

Optimize for:

"How can this become a reliable platform serving thousands or eventually millions of learners?"

The application should be capable of starting as a single-server Laravel deployment while having a clear path toward:

Multiple Laravel application servers

Dedicated queue workers

Redis cluster

Managed MySQL

Read replicas

Object storage

CDN

Dedicated realtime infrastructure

Dedicated code execution workers

Search infrastructure

Analytics infrastructure

The architecture should evolve without requiring a complete rewrite.

---

# STARTING INSTRUCTION

Before writing significant application code:

1. Inspect the repository.
2. Determine the current Laravel version.
3. Inspect installed dependencies.
4. Propose the architecture.
5. Propose the database schema.
6. Identify scalability risks.
7. Identify security risks.
8. Identify infrastructure requirements.
9. Create an implementation roadmap.
10. Create the initial project structure.

Then implement the project incrementally.

Do not ask unnecessary questions.

Make reasonable engineering decisions and document them.

Whenever there are multiple technically valid options, choose the option that provides the best balance of:

* scalability
* reliability
* maintainability
* Laravel compatibility
* operational simplicity

The end result must be a **production-grade, scalable Laravel modular monolith for Octavia**, not a tutorial project or a basic LMS CRUD application.
