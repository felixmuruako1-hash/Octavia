# Future: Employer Ecosystem & Learner Skill Profile

This document exists so a real product decision doesn't get made by accident, mid-refactor, three files deep in a PR. It records the shape of a future capability that the current positioning work (learn → practice → build → get feedback → master → gain experience → create opportunity) points toward, without building it now. Nothing described here is implemented beyond what's noted as shipped.

## What's actually built today

`App\Domain\Partnerships` (`PartnerInquiry`, `SubmitPartnerInquiry`) is a single form: a company describes what it needs, the inquiry lands in `partner_inquiries`, and a human reads it. No matching, no scoring, no candidate visibility, no learner-facing signal that a company looked at anything. That's deliberate — it's the smallest thing that makes the "Companies Need Skilled People. Octavia Develops Them." message on the homepage true rather than aspirational.

## What is not built, and shouldn't be until explicitly requested

### Employer talent portal

Companies self-serve: post an opportunity (expertise, experience level, engagement type, headcount, location, remote/hybrid/on-site), browse consenting candidates, manage a pipeline. This is a genuine second product surface — its own auth/permission model for company users, its own admin surface, its own abuse/spam considerations. Not a `Partnerships` domain extension; a new one.

### Learner skill profile

A verified, learner-owned record aggregating: courses completed, tracks completed, projects, assignment history, assessment results, mentor feedback, practical experience/internships, certificates, and a portfolio. This is the object a matching engine would eventually read from and companies would eventually view (with consent). It touches `Learning`, `Courses`, `Assessments`, `Assignments`, `Mentorship`, and `Certificates` — read-only aggregation across five existing domains, which is exactly the kind of cross-domain reporting `DATABASE.md`'s aggregate-table pattern exists for (a `learner_skill_profiles` read model maintained by queued listeners, not computed per-request).

### Matching / competency scoring / candidate search

Anything that ranks or filters learners against a company's stated requirements. This is where consent, fairness, and data-minimization concerns concentrate — it should not exist before the learner skill profile it would read from does, and should not be built speculatively.

### Placement/internship management

Tracking an internship from offer through completion (status, supervisor, outcomes feeding back into the skill profile). Depends on the talent portal existing first.

## The conceptual pipeline, for whenever this gets built

```
Company defines required skills, experience level, engagement type
        ↓
Company submits an opportunity (today: a PartnerInquiry; future: a structured Opportunity)
        ↓
Octavia reviews requirements
        ↓
Learners matching the requirement are identified (future: from the skill profile)
        ↓
Learner consent is required before any company sees their profile — never automatic
        ↓
Company reviews consenting candidates
        ↓
Interview / selection (external to Octavia, or lightly tracked)
        ↓
Internship / employment outcome, optionally recorded back onto the learner's profile
```

The load-bearing constraint on every step below "Company submits an opportunity": **consent is not a checkbox on account creation, it's a per-opportunity decision**, and companies never get standing/unrestricted access to the learner pool. Positioning copy throughout the product (`partners/create.blade.php`, the homepage partners section) already commits to this — "not every learner is automatically available for recruitment" — so the eventual implementation has to match what's already been promised.

## Why this isn't a `Domain/Employers` folder yet

Building the domain skeleton without the matching/consent logic behind it would produce dead routes and empty tables — worse than not having it, because it implies a promise the product doesn't keep. Per `ARCHITECTURE.md`'s domain-boundary discipline, a new domain earns its directory when there's real behavior to put in it.
