<?php

namespace App\Support\Cohorts;

/**
 * Marketing copy for Cohort 1's ten tracks — "what you'll learn / build /
 * leave able to" bullets pulled from the original pitch deck, plus the
 * short category tag and bespoke line-icon (raw <svg> inner markup, 24x24
 * viewBox, stroke-based) from the Stitch-designed landing page in
 * cohort/code.html. Indexed by position (0-9) matching the fixed order
 * SeedCohortCurriculumCommand attaches courses to the cohort in
 * (cohort_courses.order), rather than by course slug or title, since the
 * curriculum JSON's exact wording isn't guaranteed to match this copy's
 * assumptions — the two are authored independently but kept in the same
 * track order by convention.
 */
class CohortTrackCopy
{
    /**
     * @return list<array{category: string, icon: string, learn: list<string>, build: list<string>, outcome: string}>
     */
    public static function all(): array
    {
        return [
            [
                'category' => 'DEV',
                'icon' => '<path d="M16 18l6-6-6-6M8 6l-6 6 6 6" stroke-linecap="round" stroke-linejoin="round"/>',
                'learn' => ['How the web works: browsers, servers, domains, HTTP', 'Semantic HTML and accessible, SEO-friendly structure', 'CSS layout with Flexbox and Grid, fully responsive', 'JavaScript: the DOM, events, forms, fetching data from APIs'],
                'build' => ['A personal portfolio site', 'A responsive business website', 'An interactive JavaScript app'],
                'outcome' => 'Build and publish professional, mobile-friendly websites for clients or employers.',
            ],
            [
                'category' => 'DEV',
                'icon' => '<rect height="8" rx="2" width="20" x="2" y="2"/><rect height="8" rx="2" width="20" x="2" y="14"/><line x1="6" x2="6.01" y1="6" y2="6"/><line x1="6" x2="6.01" y1="18" y2="18"/>',
                'learn' => ['Server-side programming and how APIs work (REST, JSON)', 'Databases: SQL, tables, relationships, joins, indexes', 'User accounts: registration, login, password hashing, roles', 'Validation, error handling and secure coding basics'],
                'build' => ['A REST API', 'A login and authentication system', 'A database-driven application'],
                'outcome' => 'Design, build and deploy the server side of real web applications.',
            ],
            [
                'category' => 'HARDWARE',
                'icon' => '<rect height="12" rx="2" width="18" x="3" y="4"/><path d="M2 20h20"/><path d="M9 10h6"/>',
                'learn' => ['Laptop anatomy: motherboard, RAM, storage, battery, cooling', 'Safe disassembly, ESD protection and professional tool use', 'Fault-finding for no power, overheating, slow performance', 'Replacing and upgrading RAM, SSDs, keyboards, screens, batteries'],
                'build' => ['A repeatable diagnostic checklist', 'Supervised live repairs and upgrades'],
                'outcome' => 'Run a laptop repair service or work in a repair shop with confidence.',
            ],
            [
                'category' => 'HARDWARE',
                'icon' => '<rect height="20" rx="2" width="10" x="7" y="2"/><line x1="11" x2="13" y1="18" y2="18"/>',
                'learn' => ['How smartphones are built: boards, screens, batteries, charging', 'Opening devices safely and replacing screens/batteries/ports', 'Reading faults: water damage, no charge, boot loops, network issues', 'Ethics and legality: no bypassing locks on stolen devices'],
                'build' => ['Hands-on repair practice on real devices', 'A fault-diagnosis workflow'],
                'outcome' => 'Handle the most common phone repairs and start a repair business.',
            ],
            [
                'category' => 'GROWTH',
                'icon' => '<rect height="14" rx="2" width="18" x="3" y="5"/><path d="M3 7l9 6 9-6" stroke-linecap="round" stroke-linejoin="round"/>',
                'learn' => ['Why email still beats most channels for sales and loyalty', 'Building a list ethically: lead magnets, signup forms, consent', 'Writing subject lines and emails people open and act on', 'Automations: welcome series, follow-ups, abandoned-cart flows'],
                'build' => ['A lead-capture page', 'A full automated email sequence'],
                'outcome' => 'Run email campaigns for a business or offer email marketing as a service.',
            ],
            [
                'category' => 'AI LAB',
                'icon' => '<polygon points="5 3 19 12 5 21 5 3" stroke-linecap="round" stroke-linejoin="round"/><path d="M19 5l2 2m-2 2l2-2" stroke-linecap="round"/>',
                'learn' => ['Short-form video strategy for TikTok, Reels and Shorts', 'Scripting and storyboarding with AI', 'Generating visuals, voiceovers and captions with AI tools', 'Editing for pacing, hooks and retention'],
                'build' => ['A batch of finished short videos', 'A content calendar'],
                'outcome' => 'Produce professional social video quickly for yourself or paying clients.',
            ],
            [
                'category' => 'MEDIA',
                'icon' => '<circle cx="12" cy="12" r="3" stroke-linecap="round"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z" stroke-linecap="round"/>',
                'learn' => ['Channel niche research, audience and topic validation', 'An AI-assisted pipeline: idea, script, voice, visuals, edit, publish', 'Thumbnails, titles and descriptions that earn clicks', 'YouTube SEO and monetization rules'],
                'build' => ['A launched channel with a repeatable workflow', 'Your first published videos'],
                'outcome' => 'Run a YouTube content system that saves hours while keeping quality high.',
            ],
            [
                'category' => 'SECURITY',
                'icon' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="11" r="1.5"/>',
                'learn' => ['Core concepts: threats, vulnerabilities, risk, the CIA triad', 'Common attacks: phishing, malware, weak passwords, web vulnerabilities', 'Securing devices, accounts, Wi-Fi and small-business systems', 'The OWASP Top 10 and safe testing in lab environments'],
                'build' => ['A personal and small-business security checklist', 'Lab exercises in isolated environments'],
                'outcome' => 'Spot risks, harden systems and start a path toward security roles.',
            ],
            [
                'category' => 'INFRA',
                'icon' => '<circle cx="12" cy="5" r="2"/><circle cx="5" cy="19" r="2"/><circle cx="19" cy="19" r="2"/><path d="M5 17l7-10 7 10" stroke-linecap="round"/>',
                'learn' => ['How networks work: LAN, WAN, the OSI and TCP/IP models', 'IP addressing, subnetting, DNS, DHCP and ports', 'Routers, switches, access points and cabling', 'Troubleshooting: ping, traceroute and connectivity faults'],
                'build' => ['A working small-office network', 'Troubleshooting exercises on real faults'],
                'outcome' => 'Set up, explain and fix networks, and prepare for entry-level certifications.',
            ],
            [
                'category' => 'IT OPS',
                'icon' => '<path d="M3 18v-6a9 9 0 0 1 18 0v6" stroke-linecap="round"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z" stroke-linecap="round"/>',
                'learn' => ['Helpdesk workflow: tickets, prioritization, escalation', 'Windows and common software setup and troubleshooting', 'User accounts, permissions, email and printer support', 'Backups, security hygiene and asset management'],
                'build' => ['A simulated helpdesk with real tickets', 'A documented troubleshooting portfolio'],
                'outcome' => 'Work as an IT support officer or manage IT for a small business.',
            ],
            [
                'category' => 'DESIGN',
                'icon' => '<path d="M4 4l7.07 17 2.51-7.39L21 11.07z" stroke-linecap="round" stroke-linejoin="round"/>',
                'learn' => ['User research: interviews, personas, problem statements', 'Information architecture, user flows and low-fidelity wireframing', 'Typography, color, grids and visual hierarchy', 'Interactive prototyping and usability testing in Figma'],
                'build' => ['A from-scratch mobile app case study', 'A redesign of a real website or app'],
                'outcome' => 'Design and prototype real interfaces, then test and defend your decisions with a case study.',
            ],
            [
                'category' => 'CREATIVE',
                'icon' => '<path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c1.1 0 2-.9 2-2 0-.5-.2-1-.5-1.4-.3-.4-.5-.9-.5-1.4 0-1.1.9-2 2-2h2.5c2.5 0 4.5-2 4.5-4.5C22 6 17.5 2 12 2z"/><circle cx="6.5" cy="11.5" r="1.5"/><circle cx="9.5" cy="7.5" r="1.5"/><circle cx="14.5" cy="7.5" r="1.5"/><circle cx="17.5" cy="11.5" r="1.5"/>',
                'learn' => ['Elements and principles of design, typography and color theory', 'Logo design process and building a brand style guide', 'Layout and grids for flyers, posters and social graphics', 'Working with photography, stock/AI imagery, and simple icons'],
                'build' => ['A complete brand identity kit', 'A social media content pack'],
                'outcome' => 'Design a full brand identity and real client-ready visual content, portfolio-ready.',
            ],
        ];
    }
}
