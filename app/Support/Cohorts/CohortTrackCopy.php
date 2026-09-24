<?php

namespace App\Support\Cohorts;

/**
 * Marketing copy for Cohort 1's ten tracks — "what you'll learn / build /
 * leave able to" bullets pulled from the original pitch deck. Indexed by
 * position (0-9) matching the fixed order SeedCohortCurriculumCommand
 * attaches courses to the cohort in (cohort_courses.order), rather than by
 * course slug or title, since the curriculum JSON's exact wording isn't
 * guaranteed to match this copy's assumptions — the two are authored
 * independently but kept in the same track order by convention.
 */
class CohortTrackCopy
{
    /**
     * @return list<array{learn: list<string>, build: list<string>, outcome: string}>
     */
    public static function all(): array
    {
        return [
            [
                'learn' => ['How the web works: browsers, servers, domains, HTTP', 'Semantic HTML and accessible, SEO-friendly structure', 'CSS layout with Flexbox and Grid, fully responsive', 'JavaScript: the DOM, events, forms, fetching data from APIs'],
                'build' => ['A personal portfolio site', 'A responsive business website', 'An interactive JavaScript app'],
                'outcome' => 'Build and publish professional, mobile-friendly websites for clients or employers.',
            ],
            [
                'learn' => ['Server-side programming and how APIs work (REST, JSON)', 'Databases: SQL, tables, relationships, joins, indexes', 'User accounts: registration, login, password hashing, roles', 'Validation, error handling and secure coding basics'],
                'build' => ['A REST API', 'A login and authentication system', 'A database-driven application'],
                'outcome' => 'Design, build and deploy the server side of real web applications.',
            ],
            [
                'learn' => ['Laptop anatomy: motherboard, RAM, storage, battery, cooling', 'Safe disassembly, ESD protection and professional tool use', 'Fault-finding for no power, overheating, slow performance', 'Replacing and upgrading RAM, SSDs, keyboards, screens, batteries'],
                'build' => ['A repeatable diagnostic checklist', 'Supervised live repairs and upgrades'],
                'outcome' => 'Run a laptop repair service or work in a repair shop with confidence.',
            ],
            [
                'learn' => ['How smartphones are built: boards, screens, batteries, charging', 'Opening devices safely and replacing screens/batteries/ports', 'Reading faults: water damage, no charge, boot loops, network issues', 'Ethics and legality: no bypassing locks on stolen devices'],
                'build' => ['Hands-on repair practice on real devices', 'A fault-diagnosis workflow'],
                'outcome' => 'Handle the most common phone repairs and start a repair business.',
            ],
            [
                'learn' => ['Why email still beats most channels for sales and loyalty', 'Building a list ethically: lead magnets, signup forms, consent', 'Writing subject lines and emails people open and act on', 'Automations: welcome series, follow-ups, abandoned-cart flows'],
                'build' => ['A lead-capture page', 'A full automated email sequence'],
                'outcome' => 'Run email campaigns for a business or offer email marketing as a service.',
            ],
            [
                'learn' => ['Short-form video strategy for TikTok, Reels and Shorts', 'Scripting and storyboarding with AI', 'Generating visuals, voiceovers and captions with AI tools', 'Editing for pacing, hooks and retention'],
                'build' => ['A batch of finished short videos', 'A content calendar'],
                'outcome' => 'Produce professional social video quickly for yourself or paying clients.',
            ],
            [
                'learn' => ['Channel niche research, audience and topic validation', 'An AI-assisted pipeline: idea, script, voice, visuals, edit, publish', 'Thumbnails, titles and descriptions that earn clicks', 'YouTube SEO and monetization rules'],
                'build' => ['A launched channel with a repeatable workflow', 'Your first published videos'],
                'outcome' => 'Run a YouTube content system that saves hours while keeping quality high.',
            ],
            [
                'learn' => ['Core concepts: threats, vulnerabilities, risk, the CIA triad', 'Common attacks: phishing, malware, weak passwords, web vulnerabilities', 'Securing devices, accounts, Wi-Fi and small-business systems', 'The OWASP Top 10 and safe testing in lab environments'],
                'build' => ['A personal and small-business security checklist', 'Lab exercises in isolated environments'],
                'outcome' => 'Spot risks, harden systems and start a path toward security roles.',
            ],
            [
                'learn' => ['How networks work: LAN, WAN, the OSI and TCP/IP models', 'IP addressing, subnetting, DNS, DHCP and ports', 'Routers, switches, access points and cabling', 'Troubleshooting: ping, traceroute and connectivity faults'],
                'build' => ['A working small-office network', 'Troubleshooting exercises on real faults'],
                'outcome' => 'Set up, explain and fix networks, and prepare for entry-level certifications.',
            ],
            [
                'learn' => ['Helpdesk workflow: tickets, prioritization, escalation', 'Windows and common software setup and troubleshooting', 'User accounts, permissions, email and printer support', 'Backups, security hygiene and asset management'],
                'build' => ['A simulated helpdesk with real tickets', 'A documented troubleshooting portfolio'],
                'outcome' => 'Work as an IT support officer or manage IT for a small business.',
            ],
        ];
    }
}
