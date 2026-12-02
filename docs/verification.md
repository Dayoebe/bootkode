# BootKode overhaul verification

The latest edits to courses 1 and 2 are recorded in **Original imported-course content revision — 26 October 2026** at the end of this report. Earlier direct course creation is recorded in **Direct working-course creation — 26 October 2026** below. Earlier pipeline completion evidence is in **Main course-content completion — 26 October 2026**; that section supersedes the earlier live-AI, expansion, worker and outage limits.

Current continuation evidence is in **Q&A original responses and peer participation — 27 October 2026** and **Community replies and saved job alerts — 27 October 2026**, followed by **Learning delivery, clean installation and CI — 27 October 2026** below. The consolidated remaining work is in refactor-roadmap.md.

The original verification baseline was recorded 21 October 2026. This report distinguishes implemented changes, current local checks and outstanding release gates. It does not declare the whole application production-ready.

## Original problems and resulting behavior

- Public signup accepted staff/admin roles; guest registration now creates learner accounts and privileged role submissions fail validation.
- Several finance/CBT/certificate management surfaces relied on navigation visibility. Persistent middleware and component boot guards now protect initial requests and Livewire actions; certificate operations retain course ownership checks.
- Catalogue enrollment could bypass payment. Published/approved availability and the existing WalletService now govern enrollment, purchase, both enrollment records and replay behavior.
- Funding and wallet writes were vulnerable to stale balances and duplicate processing. Verified reference/amount/currency/status, locks and transactions now bind intent, ledger, payment state and receipt. Signed webhook delivery works without a browser session; another user's callback reference is rejected.
- Certificate workflow columns were absent. A forward-only migration preserves historical statuses, tokens and files while adding missing fields. Requests recalculate completion server-side, search remains learner-scoped, and missing historical dates are displayed as unrecorded. PDF rendering keeps PHP execution and remote loading disabled.
- Public statistics computed simulated and private data beyond its rendered aggregates. It now queries only real displayed aggregates and publicly available courses.
- Duplicate welcome areas, competing controls and fixed light finance surfaces were consolidated. Learners see continue-learning before secondary metrics. Shared Blade controls, status feedback, dialogs, focus treatment and semantic tokens serve the existing shells.
- Public discovery now supports `/courses` and course summaries before signup; actual prices, categories and content replace the hardcoded sample progress.
- Implicit caching of private course HTML was removed while explicit offline packs remain supported.

## Design and preservation

The palette uses navy `#0f172a`, teal `#0f766e`, mint emphasis `#8fe388` and slate/white surfaces, with Sora headings and Manrope body text. Tokens are in `resources/css/tokens.css`; historical theme variables and five themes remain in `app.css`. Existing logo assets, roles, enrollment/progress history, course-specific splits, commercial workflows and public credential codes are retained.

The initial sidebar/profile edits and ProfileTabMarkupTest were preserved. Commit `9d4892fa` appeared during the work and included those edits alongside accumulated changes; it was retained without rewriting history. A later independent footer tagline edit is intentionally excluded from the final overhaul commits.

## Automated and build evidence

| Check | Actual result |
|---|---|
| Baseline `php artisan test` | 20 failed, 10 passed, 2 skipped; missing factory, outdated account expectations and registration validation |
| Full `php artisan test` | 61 passed, 227 assertions, no skips, 174.52 seconds |
| Final `php artisan test --filter=LearningIntegrityTest` | 8 passed, 30 assertions after the final legacy-date adjustment |
| `npm run build` | Pass; Vite 7.3.7, Tailwind 3.4.19; existing PostCSS `from` warning remains |
| `php artisan view:cache` | Pass |
| `php artisan route:cache`, then `php artisan route:clear` | Pass; no deployment cache left enabled |
| `composer validate --no-check-publish` | Pass |
| `composer check-platform-reqs` | Pass on PHP 8.4.26 |
| Changed PHP `php -l` | 56 files passed at the comprehensive check; subsequent changed PHP checked again before commit |
| `git diff --check` | Pass at final review |

Critical coverage includes auth/verification/password flows, profile updates/deletion/unique email, guest/staff boundaries, public course filtering/search/empty recovery, protected lessons, free and paid enrollment, insufficient balance, replay/mismatch/receipt rollback, callback ownership, stale payout refund models, learner-scoped progress, certificate completion tampering, request idempotency, legacy token/file compatibility, real PNG/PDF output and AI conversation ownership/provider behavior.

The first two AI privacy tests previously skipped because SQLite was absent; they now use the guarded dedicated MySQL test database with the original assertions retained. The full suite never uses the recovered working database.

## Database evidence

The certificate compatibility migration was verified in the dedicated test database before local application on 20 October. The affected working table was backed up first; its record count stayed at 0 and `CHECK TABLE bootkode_recovered.certificates` returned OK. No destructive command was run against working records. On 21 October, all 38 migrations are applied. The migration also avoids redundant enum alteration when rerun.

## Frontend performance

The baseline public JavaScript entry was 1,132.10 KB before gzip. The public entry is now 0.92 KB, notifications 1.31 KB, and the dashboard-only chart/Trix entry 412.39 KB. These are generated asset sizes, not total page weight: Livewire, fonts and applicable external assets are separate. Proven-unused editor/scanner, duplicate Alpine and Tailwind 4/email packages were removed; no frontend framework or major dependency upgrade was introduced.

## Browser evidence

Browser review uses the installed Chrome and its DevTools protocol at 390, 768, 1024 and 1440px, with synthetic learner/admin fixtures only in `bootkode_test`. Persistent file sessions are required for browser login; the automated suite's array session driver does not persist across HTTP requests. Analytics, Flatpickr and MathJax requests are blocked for this representative layout review; datepicker/math functionality is not certified by it.

The completed run checked **52 page/viewport combinations** and four interactions. Public home, catalogue, login, registration, pricing and About pages were checked at all four widths. Learner dashboard, profile, wallet, enrolled courses, lesson view and certificates were also checked at all four widths. Admin payment configuration, financial rules, certificate management and finance dashboard were checked at desktop width.

Every sampled page reached the requested URL with one primary heading, no broken images, no recorded JavaScript exceptions and no document-width overflow. The mobile public menu opened and closed on Escape; desktop collapse reached an 80px rail; dark mode applied its dark surface; an HTML-like notification remained text. These are representative browser checks, not an exhaustive accessibility audit. Screenshots were visually reviewed. The follow-up confirmed a 44px continue-learning target with no 390px overflow. After transitions settled, dark headings were `rgb(248,250,252)` on `rgb(17,24,39)` surfaces; no JavaScript errors were recorded.

Local review artifacts are ignored under `storage/app/coherence-qa`; fixtures are confined to the test database and removed after review.

## Dependency and integration release gates

`npm audit --json` initially reported 27 vulnerabilities, including 2 critical. Compatible updates and unused-package removal reduced this to **8: 5 high and 3 moderate**, in the retained Tailwind 3 build dependency tree. No forced major upgrade was used.

`composer audit --locked --format=json` reports **62 advisories across 19 packages**. `composer update --with-all-dependencies --dry-run` fails because Composer's security policy excludes the available Laravel 11 versions under the current constraint. No policy suppression or advisory ignore was added. A separately reviewed dependency migration is required for release.

Actual Paystack sandbox settlement, transfers/refunds, OAuth, outbound mail, external uploads and live AI calls were not performed. Provider calls in financial tests are faked; no real payment was simulated as successful in production code. Multi-process financial load/concurrency testing remains a staging requirement; row-lock/stale-model/replay tests do not replace it.

Legal terms/privacy documents were not present as published content; fake links were removed from registration and no legal policy was invented. Obtain and publish organisation-approved policies before launch. Screen-reader testing, an exhaustive WCAG audit and individual operational acceptance of all legacy domains remain outstanding. Certificate-template administration still contains legacy preview/configuration behavior and requires its own persistence review.

## Git delivery

Work uses `refactor/bootkode-product-coherence`, not `main`. The baseline is `d034cad3`. Logical changes are committed separately; no force-push, reset, merge or deployment is performed. The implementation commit inventory is below. The final documentation commit follows it; the final handoff reports the exact pushed HEAD. Remote push evidence is appended after verification.

| Commit | Message |
|---|---|
| b62345e9 | docs: audit BootKode product architecture and critical risks |
| 45c2fa4e | fix(security): restrict registration and protect administrative actions |
| 238ba114 | fix(finance): make funding and course enrollment atomic and replay safe |
| 73edf590 | refactor(ui): establish semantic tokens and shared accessible controls |
| c20b85c2 | feat(courses): add factual public discovery and unify publication rules |
| e656869a | refactor(auth): simplify onboarding and verify account changes |
| 0762c6ba | refactor(layout): focus learner workspace and unify accessible feedback |
| dab1ed2d | refactor(finance): unify operational surfaces and show unavailable states |
| 0b746f46 | fix(finance): enforce payout rules and prevent repeated refunds |
| f47b4d0c | fix(learning): enforce credential eligibility and isolate private progress |
| 9d4892fa | feat: add global notification system and dashboard chart integration |
| 969086a4 | fix(certificates): preserve legacy records and secure asset rendering |
| 2ecaefef | fix(ui): finish theme tokens and accessible learning actions |


A draft PR could not be opened through the connected GitHub app because it returned `UNAUTHORIZED` and requires reauthentication. Git transport is independent; no credential was extracted to work around that boundary. `docs/pull-request.md` contains the prepared review description. Reconnect GitHub or open the branch comparison to create the PR; no merge is authorized.

## Verified GitHub delivery

On 21 October 2026, `637eb3c27db90da6fc135529bee09bc02bf5b94b` was pushed to `Dayoebe/bootkode`, branch `refactor/bootkode-product-coherence`, and `git ls-remote --heads origin refactor/bootkode-product-coherence` returned that exact SHA. HTTPS push lacked credentials; the ordinary SSH push succeeded without changing the configured remote or force-pushing. This final delivery note is a subsequent documentation-only commit, whose pushed SHA is reported in the handoff.

The working tree retains only the independently edited footer tagline. Synthetic browser fixtures were removed (remaining fixture users: 0). The original application server remains available; the owned QA server and browser are stopped. No environment file, payment credential, user record dump or test artifact was committed.

Additional documentation commits: `637eb3c2 docs: record verification evidence and release gates`, followed by `docs: record GitHub delivery verification`.

## Further implementation and verification, 21 October 2026

The first handoff did not finish all feasible work in the original request. This continuation closes additional concrete defects rather than treating the first core-journey delivery as the whole product.

### Resulting behavior

- Certificate templates now persist, edit, preview, delete and switch defaults. Administrator checks run at the service/component boundaries, styles/fonts are validated, and only super administrators assign defaults. An issuance snapshot in existing certificate metadata preserves each approved design after later edits, default changes or template deletion. Historical certificates retain the old rendering and codes/files. Preview content is explicitly unissued and isolated in a sandboxed iframe.
- Both career foreign keys incorrectly referenced the queue `jobs` table. A forward compatibility migration checks all affected records before changing either relation to `job_portal`. The test suite verifies real career applications/saves and refusal to discard unmatched records.
- Career administration now checks roles on HTTP and Livewire requests. Discovery carries no other applicants or private poster email. Applications re-resolve eligibility, reject closed/private/external-method submissions, and create the record/counter atomically with retry protection. Failed persistence rolls back the record and removes a new upload.
- New résumés are stored privately with applicant/admin download checks. Historical public paths retain compatibility; moving any historical public assets remains an explicit backup/migration task. Both affected working career tables were empty at inspection.
- Job-detail save/apply buttons call actual supported actions. Email/phone/external applications use validated destinations; unsupported URL schemes are rejected. Quick apply opens the real form rather than fabricating a cover letter or attachment.
- Community moderation reads/mutations check administrator access. Forging a tab cannot reveal private feedback/users; account actions protect self and higher-privilege accounts. Named community routes open their corresponding tabs.
- Code solutions remain pending with no invented grade. Existing reviewed submissions cannot have their scores cleared by resubmission. The real solve button opens a submission form; a missing difficulty/points metadata record now renders safely without fabricated values.
- Shared headings, feedback, bounded tab navigation, labelled community forms, confirmations and dialog focus/Escape behavior extend to these operational routes. Job alerts and moderator replies truthfully state their unavailable delivery workflows.

### Final checks

| Check | Actual result |
|---|---|
| `php artisan test` on the final continuation source | **88 passed, 374 assertions**, no skips, 46.23 seconds |
| Focused operational tests before the last browser-discovered fix | 26 passed, 136 assertions |
| Final community/link focused checks | 7 passed, 53 assertions; includes nullable challenge metadata and the real submission form |
| `npm run build` | Pass, 5.94 seconds; CSS 280.86 KB, public JS 0.92 KB, dashboard JS 412.39 KB; existing PostCSS `from` warning remains |
| `php artisan view:cache` | Pass |
| `php artisan route:cache`, then `php artisan route:clear` | Pass |
| Changed/new PHP syntax | 18 files passed |
| `git diff --check` | Pass |

Browser evidence adds **20 page/viewport samples**: learner careers/community and administrator templates/jobs/moderation at 390, 768, 1024 and 1440px. Every sample reached its requested path, had one primary heading, and had no document-width overflow, recorded JavaScript exception or error page. Sixteen additional tab transitions covered community, learner careers, job administration and moderation; code submission and Escape were also exercised. A separate **seven-check follow-up** verified template focus trapping, Escape/focus return to Create template, actual browser save/edit/preview, and the job-detail save/apply controls at 390px. Preview and editor remain mutually exclusive. Screenshots of the sampled mobile/desktop pages were visually reviewed.

The initial template-editor timing probes ran before the asynchronous dialog opened; those probes are not accepted as focus evidence. The explicit wait-for-open follow-up confirmed trapping and focus return. Earlier harness interruptions (Node WebSocket flag, snapshot selection and resource timeouts) are also excluded from pass counts. Browser interaction exposed the nullable challenge metadata crash; it was repaired and covered by regression tests before the final full run.

The owned browser was reduced to a single tab after the workstation exhausted memory/swap. External analytics, avatar, icon/font, datepicker and MathJax requests were blocked for the representative layout review; this run does not certify those services/assets. Existing earlier browser evidence remains historical evidence, not a new certification of all legacy routes.

Browser data used a separate `bootkode_browser_test` database; automated tests used `bootkode_test`. Both satisfy the test-database guard. No fixture was added to the working database. The two existing career tables were backed up under ignored `storage/app/db-restore` before migration; their counts stayed 0. `CHECK TABLE` returned OK for both and `certificate_templates`, and both foreign-key targets now read `job_portal`. No historical certificate data was rewritten by the new template-table migration. Both migrations have been applied locally. Synthetic browser users/designs were removed; remaining review users: 0. The owned QA server/browser were stopped and the original port-8000 server was preserved.

During the continuation, independent user commits `85b6c338` (password visibility) and `fb5df279` (footer tagline) appeared on the feature branch. They were preserved without history rewriting. The earlier statement about an uncommitted footer described the first handoff; it is superseded by these subsequent commits.

### Scope still outstanding

This is further implementation, not certification of the complete original request. Dependency release gates, real external-provider acceptance and approved legal content remain. Institutions, marketplace, mentorship and other legacy operations still need their own action/ownership and interaction acceptance. Job-alert delivery and moderator-response delivery have not been built. Historical public résumé files, if imported from another environment, must be backed up and moved before treating them as private. No merge/deployment, production financial transaction, exhaustive screen-reader/WCAG certification or complete legacy-domain acceptance is claimed.

### Continuation commit inventory

- `b85b3b3b fix(certificates): persist designs and preserve issued snapshots`
- `8fd112cf fix(career): secure applications and repair job relationships`
- `df95c344 fix(community): enforce moderation access and real solution submission`
- `build(ui): compile shared operational interface styles`
- `docs: distinguish operational fixes from whole-product acceptance`

Final remote SHA verification is reported in the handoff after the ordinary feature-branch push. No merge or deployment is performed.

## Institution, marketplace and mentorship continuation, 21 October 2026

This continuation implements additional domain boundaries and interfaces; the complete original product request remains open for the domains and integrations listed below.

### Resulting behavior

- Institution operations enforce platform administration on each HTTP/Livewire request. A school administrator receives an active institution membership, not a global academy role. New accounts remain unverified students until the real verification flow completes. Invitation GET requires sign-in and reviews only; CSRF-protected POST checks recipient identity, pending/expiry state and capacity under locks. Wrong-account, revoked, expired and replayed invitations are rejected. Existing global roles are not silently demoted. The school administrator portal reads only their own active administrative memberships; cross-institution operations remain with platform staff.
- Cohort assignments validate active membership in the selected institution. Enrollment services and CSV jobs recheck canonical course availability; CSV role values cannot grant global staff privileges. Working institution, invitation, enrollment and certificate records are preserved.
- Marketplace wallet checkout resolves the session cart, published items, prices and commission on the server. Customer/wallet/order locks, matching debit evidence, minor-unit splits, matching settlement currency, payout replay protection and invoice persistence bind the operation. Full wallet refunds reverse actual credited wallets before restoring customer funds and invoice state; failed recovery rolls everything back. Card payment and partial/external refund settlement are not manufactured by this boundary.
- Seller tools follow existing seller eligibility on every request. Nested platform/content operations retain their respective role gates. Named marketplace destinations now open the corresponding cart, listings, drafts, business orders/withdrawals, administration, reviews or settings section. Ownership searches group their OR clauses beneath the customer/vendor predicate.
- Paid files use private storage and actual paid-customer downloads. Listing images/files now persist, category reads use the pivot relation despite the retained JSON column, failed saves clean up new uploads, and editing metadata preserves existing files. Soft-deleted purchased items retain download compatibility. Public models hide file paths; public review queries include approved reviews only, and selected products recheck publication after Livewire hydration. Cached featured products also recheck publication. Internal administration notes are excluded from customer purchases.
- Mentorship actions requery actual participants and mentor permissions. Paid completion transfers existing NGN funds from the mentee to mentor atomically, records paired ledger IDs and prevents repeated payments/session counters. Insufficient funds roll back completion. Verification remains inside grouped mentor search conditions. Mentor-only parent/nested components enforce roles on each request.
- Real mentor profiles serialize valid accessors/star counts, and historical missing dates render as unrecorded. Rates display NGN consistently. Root headers/feedback and bounded mobile navigation extend to the three domains; nested mentoring panels keep secondary headings. Profile controls open the actual editor. Unpublished mentoring resources have no dead download links. Action feedback in shopping/sessions remains visible through subsequent Livewire refreshes instead of depending on a transient session flash.

### Automated evidence

| Check | Actual result |
|---|---|
| Full `php artisan test` | **123 passed, 514 assertions**, no skips, 47.46 seconds |
| `npm run build` | Pass, 6.21 seconds; CSS 279.11 KB, public JS 0.92 KB, dashboard JS 412.39 KB; existing PostCSS `from` warning remains |
| `php artisan view:cache` | Pass |
| `php artisan route:cache`, then `php artisan route:clear` | Pass |
| Changed/new PHP syntax | **53 files passed** |
| `git diff --check` | Pass |

New regression cases cover invitation ownership/expiry/replay/no automatic login or global promotion, institution membership scope/course eligibility, nested administrator/seller/mentor access, canonical checkout prices, atomic invoice rollback, replay-safe payment and refund reversal, insufficient refund recovery, exact small-amount splits, currency mismatch rollback, customer search isolation, internal-note privacy, paid-owner private downloads after soft deletion, upload persistence/edit retention, public review/publication scope, mentorship privacy, unfunded rollback, stale completion replay, real profile/editor rendering, missing dates, verified search and persistent action feedback.

Automated tests use guarded `bootkode_test`; browser fixtures use separate `bootkode_browser_test`. No schema migration or working-database mutation was needed for this continuation. Previous migration/backups remain historical evidence, not newly performed operations.

### Browser and ledger evidence

Completed Chrome records cover **100 distinct role/page/viewport combinations** across learner discovery/purchases/mentorship, platform institution/marketplace/mentor administration, the scoped institution-member portal, and mentor profile/resources/sessions/selling. Widths are 390, 768, 1024 and 1440px. Affected samples were repeated after fixes; learner seller pages sampled before the eligibility guard are excluded and replaced with authorized mentor samples. All accepted samples reached the requested path with one primary heading, no recorded JavaScript exception/error page and no document overflow.

The final action run passed **23 checks**: five dialog keyboard checks, six marketplace-system tabs, six mentor-dashboard tabs, three business views, cart add/checkout and mentor completion. Together with the 14 institution/marketplace root-tab transitions, this supplies **37 interaction checks**. Each sampled dialog moved/trapped focus, dismissed on Escape and returned to the originating action. The first focus-return probe incorrectly depended on a temporary DOM data attribute removed by Livewire; the final probe uses the actual action identity. Earlier failed/partial probes are excluded from pass counts.

Two isolated fixture runs independently persisted one paid ₦100 marketplace order and a paid mentorship session with paired ₦100 debit/credit. Each learner balance moved from ₦1,000 to ₦800. The final run also visibly retained both success confirmations. Populated cart, customer purchases and vendor orders were repeated at 390px after fixing layouts that empty-state sampling had missed. Six further populated mobile/desktop screenshots were captured and reviewed. Screenshot review then identified undefined mentoring color utilities that left controls/metrics unreadable; these were replaced with shared button/surface styles and received a fresh build and visual check.

The final mentoring style check repeated **12 mobile/desktop page samples** with no overflow, error page, duplicate heading or recorded JavaScript exception. The representative primary control measured 45.6px tall with sampled foreground/background contrast of 5.47:1 in light mode and 6.21:1 in dark mode. These limited measurements do not certify all controls or themes.

One larger browser process stopped when workstation resources were exhausted; completed records were preserved and missing checks resumed in fresh, smaller runs. External analytics, fonts/icons, avatars, datepicker and MathJax requests were blocked for this review. Missing CDN icon glyphs in screenshots are excluded from visual acceptance; external assets, datepicker/math behavior, screen-reader use and an exhaustive WCAG audit are not certified. Local artifacts remain ignored under `storage/app/coherence-qa`.

### Remaining scope and release gates

The earlier dependency audits were reviewed: **8 npm findings (5 high, 3 moderate)** and **62 Composer advisories across 19 packages** remain under the retained major constraints. Dependencies were unchanged in this continuation; these are recorded audit results, not a new advisory feed scan. No suppression, forced upgrade, deployment or real provider charge was used.

Actual gateway settlement/transfers/refunds, OAuth, outbound mail and live AI still need independent acceptance. Institution billing/white-label delivery, unpublished mentor resources, job alerts/moderator replies and other legacy integrations remain incomplete. Historical public paid files, résumés and mentorship attachments require a backed-up private-storage migration before claiming historical-file privacy. New legacy mentorship attachments use private storage, but a complete attachment delivery workflow is not certified here. Previously over-granted institution global roles require an administrator review; no existing role was automatically removed.

Affiliates, messaging/support, instructor authoring and other legacy domains still require action-level and interaction acceptance. This continuation is substantial additional implementation, not whole-product completion. The updated route inventory records current contracts. No working-database record was created or modified for review.

Known synthetic domain users were removed from the browser test database (remaining: 0). Only the owned port-8011 QA server and headless browser were stopped; the original port-8000 application remains running and returned HTTP 200. No environment file, provider credential, private fixture or browser artifact is included in the commits.

### Domain continuation commits

- `a3cd24a2 fix(institutions): scope membership and secure invitation acceptance`
- `cf18fc97 fix(marketplace): bind orders to atomic wallet settlement and private delivery`
- `657dec87 fix(mentorship): enforce participant scope and funded session completion`
- `dcf2cdec build(ui): compile institutional and mentoring interface updates`

The documentation commit records this evidence and remaining scope. The exact pushed HEAD and remote comparison are reported in the handoff after ordinary feature-branch transport; no merge or deployment is performed.

## Support, authoring and affiliate continuation — 22 October 2026

This section supersedes the earlier lack of action-level acceptance for these domains. It adds implementation and evidence; it does not certify the whole product.

### Automated and build checks

- Final `php artisan test`: **154 passed, 651 assertions, 99.74s** on guarded `bootkode_test`.
- Final `npm run build`: passed in **6.42s**; CSS **274.47 KB**, public JavaScript **0.92 KB**, dashboard JavaScript **416.67 KB**. The existing nonfatal PostCSS `from` warning remains.
- `php artisan view:cache`, `php artisan route:cache` followed by `php artisan route:clear`, changed-PHP syntax checks (**65 files**) and `git diff --check`: passed. `node --check resources/js/dashboard.js` also passed.
- Fresh `npm audit --json`: **8 findings (5 high, 3 moderate)**. Fresh `composer audit --format=json`: **62 advisories across 19 packages**. Neither dependencies nor advisory policy were changed. These remain release gates under the retained major constraints.

New regression coverage checks private support/FAQ/feedback search, staff mount/action denials, real private upload and owner download, actual response persistence/status validation, participant-scoped message polling/sending, and forged private-course feedback selection. Authoring cases cover nested component role/ownership checks, cross-course mutations, publication eligibility, protected upload arguments, locked metadata, real document persistence, retained physical files, history-preserving course/lesson/account deletion, role retention and issued verification codes. Affiliate cases cover funded matching debit/split snapshots, exact small amounts, replay-safe credits/counters, configuration authority, banner publication, restricted API payloads, corrected relations/net course analytics and real overview report export. Marketplace regression checks named published product/vendor routes and unpublished 404 behavior.

An intermediate account-deletion check caught normal logout recreating a deleted model by saving its remember token. The final code uses logout without token persistence after successful deletion; blocked removal retains authentication, avatar and learning records. Earlier failures and browser probes are excluded from final pass counts.

### Browser and persistence checks

Final accepted layout records cover **88 distinct role/page/viewport combinations**: learner (support, feedback, messages, course preview, marketplace detail), platform administrator (support/feedback/FAQ, affiliates, course listing/QA), instructor (create/edit/builder/listing/reviews/analytics), and affiliate (dashboard/tools/history/reports/analytics), at **390/768/1024/1440px**. Affected preview, builder, tools and analytics samples were repeated after fixes. Accepted samples reached their intended page with one primary heading, no recorded JavaScript exception/error page, and no document overflow.

The final interaction records add **30 checks**: six learner support/message checks; four staff response/dialog checks; eight authoring/editor checks; eight affiliate tool/banner/clipboard/export checks; and four share-dialog/response-visibility/clipboard follow-ups. The final three sampled dialogs moved/trapped focus, dismissed on Escape and returned focus. Clipboard checks require visible feedback from the actual browser promise, including a truthful denied-access recovery state; no copied email was sent. A real SVG banner returned HTTP 200, and the downloaded overview CSV contains the actual synthetic course, learner, paid status and **₦6.00** commission.

Browser-driven draft creation persisted a new draft and redirected into its builder. Creating a lesson initially exposed a dynamically mounted editor whose inline function never ran. Moving its behavior to `dashboard.js`, using standard Livewire property updates and cleaning up listeners fixed the observed failure. The final run created sections/lessons, switched content/media/settings/assessment tabs and saved real Trix content. Empty and populated fixture editor states were sampled; exhaustive question-type/editor acceptance remains outstanding.

A separate guarded database read verified the actual submitted ticket, resolved support response, responded feedback, participant message and saved lesson content. The real test course purchase debited the learner from **₦1,000 to ₦900** and recorded **₦6** affiliate earnings from the original platform allocation. Replay/rollback/split boundaries have automated coverage; this is internal-wallet evidence, not external settlement.

Screenshot review covered representative support, affiliate tools and course share-dialog states. Visual inspection found narrow controls missed by document-width measurements, and prompted the wrapping/input-width fixes. Analytics/fonts/icons/avatars/datepicker/MathJax/third-party QR requests were blocked for isolated review. Missing external icon glyphs, the QR service, outbound mail, all themes, screen readers and exhaustive WCAG acceptance are not certified. Browser artifacts and private fixtures remain ignored under `storage/app/coherence-qa`.

### Data preservation and remaining work

No working-database schema or records were changed; no migration was required. Browser records were created only in `bootkode_browser_test`. Known synthetic users, their dependent records, category and FAQ were removed afterward (**0 known fixture users remaining**). Only the owned 8011 QA server and 9222 headless browser were stopped. The existing 8000 application and 5173 development server were preserved; the application returned HTTP 200.

New support/feedback attachments are private; historical public files still require a backed-up migration. Removing a lesson file reference deliberately preserves the physical asset. History-linked account deletion now requests support handling; a complete anonymization/archival workflow is separate work. Affiliate settings accurately show server configuration instead of claiming environment writes. Failed/legacy affiliate settlements require administrator review and are never represented as paid. Provider/OAuth/live-AI/mail acceptance, legal content, historical attachment migration, broader analytics/gamification/editor acceptance and the recorded dependency gates remain outstanding. No deployment or whole-product production-readiness claim is made.

Continuation commits:

- `c0d98c0f fix(support): protect private requests and connect response workflows`
- `822ef5b8 fix(courses): secure authoring and preserve learning history`
- `b7d8be31 fix(affiliates): settle verified commissions and restore real reporting`
- `27b4540a fix(marketplace): mount published detail routes and align review access`
- `b90f3277 build(ui): compile course editor and operational interface fixes`

The documentation commit records the evidence and outstanding scope. Ordinary feature-branch push and exact remote HEAD comparison are reported in the handoff; no merge or deployment is performed.

## Recorded learning, rewards and CBT — 22 October 2026

Further inspection found actionable defects beyond the preceding handoff. This continuation implements and verifies those paths rather than treating all remaining work as external setup.

### Final checks

- `php artisan test`: **178 passed, 767 assertions, 95.88s**, using guarded `bootkode_test`.
- `npm run build`: passed in **11.90s**. CSS is **270.27 KB**, public JavaScript **0.92 KB**, dashboard charts/editors **417.46 KB**. The existing nonfatal PostCSS `from` warning remains.
- `php artisan view:cache`, `php artisan route:cache` followed by `php artisan route:clear`, `node --check resources/js/dashboard.js`, changed-PHP syntax checks (**20 files**) and `git diff --check`: passed.
- Dependency files are unchanged. The fresh audit from the preceding same-day continuation was reviewed: **8 npm findings (5 high, 3 moderate)** and **62 Composer advisories across 19 packages**. These remain release gates; no suppression or major upgrade was applied.

New automated cases cover daily reward replay across stale models/requests; negative/stale virtual balances; persisted quest completion and once-only rewards; consecutive streak/gem replay; lesson evidence; reward-store rollback/replay; opt-in/private leaderboard scope and withdrawal; deduplicated owned analytics; real goals/CSV; named reward routes; and truthful legacy service export/unavailable behavior. CBT cases cover course enrollment/access, answer-key exclusion, locked client metadata, persisted attempt reuse, duplicate submission, unstarted/cross-user/forged-answer denial, server expiry, saved answers surviving reload, maximum attempts, true/false grading, rollback, private grading snapshots and question edits after an attempt starts.

### Browser and database evidence

Accepted layouts cover **32 distinct learner/page/viewport combinations**: five reward pages, both historical personal analytics URLs and the CBT page at **390/768/1024/1440px**. The four CBT samples were repeated after removing a duplicate hidden warning heading; completed results also retained one primary heading. Accepted records had no document overflow, error page or recorded JavaScript exception. Pre-exam, active exam and result states received representative interaction/screenshot review; this does not certify every exam state at every width.

The continuation supplies **22 accepted interaction checks**: 20 passing checks for daily claim/replay, all reward tabs, explicit leaderboard participation, supported redemption/replay, four chart periods, goal persistence, a real activity CSV, persisted exam start/answer, confirmation focus/Escape/return and analytics reading the completed grade; plus two passing follow-ups for completed result reload and exclusion of grading keys from the browser snapshot. One initial result probe expected the literal word “Passed” while the interface displayed “Congratulations!”; that failed probe is excluded. The later check verified the displayed 100% result and persisted completion. Tab trapping is supplied by the existing shared modal; the new exam probe explicitly verified focus, Escape and return.

A separate guarded database read confirmed **60 points, 52 coins, 4 gems, one daily reward, one redemption, two saved goals (45 daily minutes / 8 weekly lessons), one answer row and a 100% recorded exam result**. Personal analytics independently read the same 100% result and one enrolled course. A private fixture with higher points remained excluded from the public leaderboard. The CSV contains recorded daily lesson counts and session minutes. No estimated study duration, random game score, fabricated badge or external payment was used.

Both analytics URLs now use the same authorized implementation. Recorded CBT result snapshots take precedence over changed question definitions. Charts come from the existing dashboard bundle and were exercised through filter changes; a bounded data table supplies the same values. Screenshots of rewards, analytics and the exam were reviewed. Third-party analytics/fonts/icons/avatars/datepicker/MathJax/QR resources remained blocked in isolated review; external glyphs/services, all themes, screen readers and exhaustive WCAG acceptance are not certified.

### Preservation and remaining limits

No schema migration or verification record was written to the working database. Fixtures used only `bootkode_browser_test`; the three known synthetic users and dependent records, reward item and category were removed afterward (**0 known fixture users remaining**). Only the owned port-8011 QA server and port-9222 headless browser were stopped. Existing port-8000 and port-5173 processes remained; the application returned HTTP 200.

Stored badges, scores, reward purchases, enrollments, attempts and financial history are preserved. Possible historical duplicate gamification rows are not automatically merged or deleted. The oldest row is canonical for these flows, and future writes serialize on the account. Course/account deletion also protects learning sessions and assessment answers. Standalone CBT retains its authenticated global contract; course-linked exams require enrollment, ownership or platform authority. The current CBT player supports multiple-choice and true/false auto-grading; other question types require a separate grading workflow and are refused before recording an attempt.

No verified game implementation is published. Unsupported reward delivery, special-event awards, achievement broadcasting, reviewed learning-path generation and PDF analytics exports do not report fabricated success. Broader manual grading, historical attachment migration, provider/OAuth/live-AI/mail acceptance, legal content, dependency updates and exhaustive accessibility/theme acceptance remain outstanding. This continuation closes additional real defects; it is not a whole-product production-readiness claim.

Commits:

- `84e52d0a fix(learning): secure rewards and unify personal analytics`
- `83f2d416 fix(cbt): persist authorized attempts and protect grading snapshots`
- `7a243391 build(ui): compile recorded learning and exam interface updates`

The documentation commit records these results. Ordinary branch push and exact remote HEAD verification are reported in the handoff; no merge or deployment was performed.

## Written assessment, owned results and immutable exam-clock continuation — 22 October 2026

### Findings and implementation

The lesson player used a second grading path that exposed answer keys, accepted unrelated assessment IDs, ignored attempt limits and deleted historical answers. Written work could appear scored without a reviewer. CBT management exposed other instructors' resources and participant records, and its clear actions removed real grades. Personal result views loaded unrelated definitions, recalculated historical scores from edited questions and had a broken named summary handler.

The embedded lesson panel and new `lesson.assessments` workspace now use `CbtAttemptService`. Drafts survive reload, the server owns the attempt/deadline, answer shapes/ownership/length are validated and completed submissions replay their recorded result. Multiple selection requires the exact correct set. Written submissions stay pending without a published percentage/pass until all written answers are marked. Missing pass-mark configuration cannot start an attempt or turn a legacy zero score into a pass. Unsupported interaction formats are refused before recording a new attempt.

The new Assessment Reviews queue resolves actual course ownership/platform authority, rejects self-grading and unrelated answers, and bounds marks by the private original rubric. Marks, reviewer/time/feedback, private audit log, final result and eligible rewards commit together. Partial review stays pending; an identical replay returns the recorded result and a changed mark requires formal correction. New lesson progress, lesson rewards and certificate eligibility read actual reviewed results. Parent and nested lesson requests recheck enrollment, publication, course membership and recorded section progress. Historical issued credentials and completion records are not revoked.

Owned result pages retain attempt history, original question/option snapshots, the learner's submitted responses, recorded marks and instructor feedback while excluding grading keys. The shared response projection prevents later question edits from changing what the learner sees. Instructor CBT CRUD, ordering, course choices and participant data are scoped; standalone attempts also prevent deletion of their assessments/questions. The historical summary URL now mounts the owned result component.

### Final automated and build evidence

- `php artisan test`: **197 passed, 865 assertions, 166.46 seconds**; the full guarded MySQL suite includes **19 new assessment regression cases**.
- `npm run build`: passed in **14.20 seconds**; application CSS **256.83 KB**, dashboard CSS **17.91 KB**.
- `php artisan view:cache`, `php artisan route:cache` followed by `php artisan route:clear`: passed.
- `php -l` on **19 changed/new PHP files** and `git diff --check`: passed.
- `php artisan route:list --json`: **283 registered contracts** recorded in the updated inventory.

Production build, Blade cache, route cache/clear, changed-PHP syntax and `git diff --check` passed. Public JavaScript remains 0.92 KB and dashboard JavaScript 417.46 KB. The shared semantic navy/teal tokens, Sora/Manrope typography, existing Blade controls and trapped dialogs are reused; no dependency or framework migration was added. Build warnings about Browserslist data and a PostCSS `from` option remain pre-existing limitations, not suppressed findings.

The new assessment cases cover pending results/rewards/progress/certificate denial; cross-course and revoked enrollment requests; unpublished/locked lesson access; malformed and oversized responses; private question payloads/locked metadata; authorized bounded partial/final review; self/other-instructor/unrelated-answer denial; immutable marks and idempotent review; full rollback on reward failure; saved drafts/maximum attempts/multiple selection; owned summary routes; instructor CRUD scope/history retention; original response snapshots and keys; missing pass configuration; and immutable clocks across saving, expiry and grading. Existing CBT, financial, ownership and learning cases remain enabled.

Fresh dependency audits were reviewed: `npm audit --json` reports **8 findings (5 high, 3 moderate)**; `composer audit --format=json` reports **62 advisories across 19 packages**. Dependency manifests/locks are unchanged. No advisory suppression or forced major upgrade was used.

### Browser and database evidence

Accepted checks cover **32 distinct page/state/viewport samples at 390/768/1024/1440px**, plus **23 workflow/privacy/dialog checks**. The layouts include the lesson assessment list, active written workspace, instructor queue, CBT management, personal result list, embedded course lesson, written response result and selected-choice result dialog. Four repeated queue samples are excluded from the distinct count. Accepted samples have one primary heading, bounded document width, no error page and no recorded JavaScript exception. Screenshots of the learner/reviewer/embedded/result states were inspected.

Native text input saved both written responses; a reload resumed them. Native checkboxes recorded an exact-set passing result. The owning instructor marked real responses through the form; partial review remained pending and final review published 70% with feedback. Learner results and personal analytics read the same records. Submission and instructor-review dialogs were checked for focus, Escape and return. Other instructors could not discover the managed CBT fixture or queue data; direct forbidden-action behavior is additionally covered by automated tests. Final response-card review verified the original selected options and written responses at all four widths without private rubric data.

A separate guarded database read confirmed three actual graded attempts (70%, 100%, 70%), five answer rows, real reviewer/feedback audit entries and two quiz-point transactions totaling **100 points**. Passing the same assessment twice did not duplicate its reward. Analytics counted three complete graded attempts with an 80% average. This was the interactive cohort; the later response-layout cohort used the actual services to prepare its fixtures and is not counted as another native marking-flow exercise.

Initial harness selector/regular-expression probes and an incomplete fixture seed were corrected and excluded from accepted evidence. The full suite also exposed an initial aggregation variable error and a route-parameter boot guard error; both were fixed before the final passing run. Third-party analytics/fonts/icons/avatars/datepicker/MathJax/QR assets were blocked in isolated browser review. External glyph/services, every editor/theme, screen readers and exhaustive WCAG acceptance are not certified.

### Migration and preservation evidence

Database inspection found `learning_sessions.started_at` had an implicit MariaDB `ON UPDATE CURRENT_TIMESTAMP` rule in the working and dedicated databases. Saving answers or grading could overwrite the start with database current time, resetting the deadline and producing misleading duration values. Forward migration `2026_10_22_020000_preserve_learning_session_start_time` changes only the column definition to an explicit `DEFAULT CURRENT_TIMESTAMP` without automatic updates.

The generated SQL was inspected with `migrate --pretend`; the migration ran in `bootkode_test` and `bootkode_browser_test` first. Private schema/full-row backups were then retained under `storage/app/private/backups` with mode 0600. The browser table's two existing rows matched their pre-migration backup field-for-field. The working `bootkode_recovered` table contained **0 rows**, was backed up before the isolated forward migration, and still contained 0 afterward. The affected records were unchanged; no fresh/reset command or fixture insertion ran on that database.

A subsequent real browser attempt kept its original **11:28:54 UTC** start through autosave, submission at **11:28:59 UTC** and final grading at **11:29:07 UTC**. Its recorded elapsed time was five seconds and its configured deadline survived reload. The automated time-advance case also verifies expiry uses the original clock and late answers cannot replace saved responses. The migration preserves historical values; it cannot reconstruct timestamps already overwritten before the fix, and rollback deliberately does not restore the unsafe rule.

### Cleanup and remaining scope

All known synthetic accounts, courses, lessons, sections, assessments, answers, sessions and polymorphic role links from these review cohorts were removed from the dedicated browser database. Cleanup explicitly handles the lesson foreign key's `SET NULL` behavior rather than assuming a course delete removes lessons. The private backups remain retained. Only owned QA processes were stopped; normal application/development listeners were preserved and the application returned HTTP 200.

New attempts support multiple choice, true/false and reviewed text responses for short-answer/essay/fill-blank/assignment/project/Q&A questions. Matching/ordering/drag-drop interaction, formal correction/appeal history and backed-up reconciliation of legacy written answers without attempt snapshots remain outstanding. The queue does not invent attempt sessions for legacy data, regrade issued credentials, reconstruct historical clocks or claim outbound mail delivery. Prior provider/OAuth/live-AI/mail, historical public-file migration, legal, dependency and exhaustive accessibility/theme gates remain open. This continuation is not a whole-product production-readiness claim.

Commits for this continuation:

- `53709a2d feat(assessment): add authorized reviews and retain attempt history`
- `48b0b212 build(ui): compile assessment workspace and result surfaces`

The documentation commit records the accepted evidence and remaining gates. The handoff reports ordinary branch push and exact remote HEAD verification; no merge or deployment is performed.

## Structured questions, scoped authoring and keyboard focus — 22 October 2026

### Findings and delivered behavior

The next inspection found matching questions could be saved with no usable pairs; multiple-choice writes double-encoded JSON and filtered blank options without preserving marking indices; maximum-attempt controls were not saved; and assessment copying/reordering used unscoped IDs. Question statistics recursed through their own accessor. Legacy correctness helpers sorted sequence answers and attempted automatic written-answer marking. The new keyboard check also found focus falling back to the page when Livewire moved a row.

The lesson authoring workspace now provides complete matching, ordering and drag-and-drop forms. Choices retain their indices, including the literal option `0`. Complete unique structured items and valid private keys are required, arrays serialize through model casts once, and maximum attempts persist through the existing field. The contextual named authoring route reuses the same lesson manager. Copies and exact-list reorders resolve actual owned lesson/assessment records; copying all questions is atomic and copies no learner history. Loaded identifiers/definitions are locked in Livewire. Three unused assessment partials were removed after a repository reference search.

Learners use labelled matching lists, native draggable choices backed by those same lists, and sequence buttons with explicit save. Public structured projections omit the original-index permutation; it remains in private attempt grading metadata. Draft positions survive reload and deadline handling. Submission maps to original positions and awards exact credit; incomplete/repeated/wrong matches receive zero, invalid sequences are rejected, and untouched controls do not invent answered questions. Mixed written work still requires manual review. Original question/target/choice labels and marks remain stable after edits. Authorized reviewers can also read the private written reference answer.

The legacy model helpers now enforce exact sets/sequences and refuse automatic marking of written work rather than reporting unconfigured partial credit. No existing answer or credential is automatically regraded. Statistics read actual counts without recursive accessor calls. A small handler in the existing dashboard JavaScript restores focus to the moved learner/author item after Livewire changes the DOM; no new Alpine runtime, sorting dependency or component system is introduced.

### Final automated/build evidence

- `php artisan test`: **215 passed, 979 assertions, 100.31 seconds**. The full guarded MySQL suite includes **18 new structured-question/authoring regression cases**.
- `npm run build`: passed in **7.84 seconds**. Application CSS **256.59 KB**, dashboard CSS **17.91 KB**, public JavaScript **0.92 KB**, dashboard JavaScript **417.87 KB**.
- `php artisan view:cache`, `php artisan route:cache` followed by `php artisan route:clear`: passed.
- `php -l` on **16 changed/new PHP files**, `node --check resources/js/dashboard.js`, and `git diff --check`: passed.
- `php artisan route:list --json`: **284 contracts** recorded in the updated inventory.
- Fresh `npm audit --json`: **8 findings (5 high, 3 moderate)**. Fresh `composer audit --format=json`: **62 advisories across 19 packages**. No dependency manifest/lock changes, suppression or forced major upgrade was applied. Existing Browserslist/PostCSS build warnings remain.

New cases cover every structured format, private permutation exclusion, exact grading and reward replay; incomplete/repeated/invalid/nested answers; saved positions and server expiry; immutable edited definitions/results; malformed legacy setup; untouched controls; sequence movement; atomic submission/copy rollback; author create/edit/copy and array persistence; option removal/zero/index integrity; attempt-setting persistence; cross-lesson copy/reorder denial; locked client definitions; exact ordering/statistics; custom boolean labels/private reference scope; and legacy helper consistency. Existing authorization, financial, learning and manual-grading tests remain enabled.

### Browser and database evidence

Accepted browser evidence covers **28 distinct state/viewport samples** and **21 workflow checks**, with no accepted error page, document overflow or recorded JavaScript exception. The seven states at 390/768/1024/1440px are the author list, assessment form, matching form, ordering form, drag/drop form, active learner workspace and learner result. Screenshots of mobile/desktop authoring, matching, sequence/drop controls and original response results were inspected.

Native assessment submission saved a one-attempt quiz. Native question forms saved all three structured definitions, edits survived a full remount, and copies/reorders persisted. A different instructor's actual authoring request returned 403. Learner controls saved matching selections and arranged the sequence; Chrome's pointer drag interception and native drop dispatch moved the selected choice onto its target. The drop alternative remained labelled and usable after reload. Submission recorded a real **100%, 9/9** result with original submitted-response text; repeated submission did not duplicate rows/reward. The shared confirmation dialog retained Escape/focus-return behavior.

Physical Enter-key activation was verified for learner sequence moves, question moves and assessment moves. Each final check confirmed both changed order and focus remaining on the moved item's enabled control after the DOM update. Initial probes that assumed every partial array serialized as a JavaScript array, or sent an incomplete keyboard event, were corrected and excluded. Semantic position comparison now verifies partial selections and a sequence resume with the same attempt ID. The actual focus regression found during that investigation was fixed before final acceptance.

A separate guarded database read confirmed **three graded answer rows, one 100% completed attempt, one saved active attempt, 50 quiz points and one quiz-point transaction**. Two browser-authored assessments retained a 12-minute duration and one-attempt limit, with four questions each and **zero learner answer rows**. The second is a real atomic copy of the first; copied history is not fabricated. The active attempt was used only to verify saved partial positions/keyboard behavior and received no grade or reward.

Third-party analytics/fonts/icons/avatars/datepicker/MathJax/QR assets were blocked in isolated review. These samples do not certify external glyph/services, all legacy criteria/editor/theme states, screen readers or exhaustive WCAG conformance. The separate focused standalone CBT player retains its existing supported-format contract; structured questions run in the lesson workspace.

### Preservation, cleanup and remaining work

No migration or compatibility conversion ran in this continuation. The working `bootkode_recovered` database remained at **41 migration records**, with **0 known structured fixture accounts/courses**. All temporary accounts, both lessons, owned copied assessments/questions, answer/session/reward data and polymorphic role links were removed from `bootkode_browser_test`; the guarded cleanup reported **0 known fixture accounts/dependencies remaining**. Only owned port-8011/9222 QA processes were stopped. Normal port-8000/5173 listeners were preserved and the application returned HTTP 200.

Malformed legacy structured definitions require explicit instructor setup; no undocumented old shape is guessed or bulk rewritten. Formal mark correction/appeal history, backed-up legacy reconciliation, richer project-file/peer-review delivery and exhaustive acceptance of other criteria editors remain open. Existing provider/OAuth/live-AI/mail, historical public-file migration, dependency, legal and broad accessibility/theme gates remain. Matching/ordering/drag-drop are now implemented for lesson quizzes and are not part of that unsupported-format backlog. No whole-product production-readiness, merge or deployment claim follows from this continuation.

Commits for this continuation:

- `32de09c9 feat(assessment): deliver structured questions and scoped authoring`
- `830e4199 build(ui): compile structured assessment controls and focus handling`

The documentation commit records the accepted evidence and remaining gates. The handoff reports ordinary feature-branch push and exact remote HEAD verification; no merge or deployment is performed.

## Recorded mark correction and learner reconsideration — 22 October 2026

### Findings and implemented boundary

Finalized written submissions disappeared from the review queue and the initial marking service correctly refused overwrites without providing a correction workflow. Learners could read feedback but had no owned request/history path. Structured automatic answers also appeared among manual-review controls. Inspection reused the existing assessment, attempt, answer and role/ownership boundaries; the unrelated project controller is only a legacy stub and was not used to create a parallel submission system.

The existing review service now handles explicit corrections and owner-requested reconsideration for finalized written answers with complete original snapshots. It retains before/after marks, feedback, grader/time and full result snapshots; requires a reason; checks current course/platform authorization and non-self review; locks learner/attempt/answers; refuses stale decisions; and makes exact operation retries safe. Marks accept at most two decimal places, matching their persisted precision. A correction, published result, audit and any resolved request persist together. Automatic/pending/cross-attempt/unsupported historical records cannot use this path.

Learners can request reconsideration from either existing result surface. One request is retained per answer correction version; exact retries do not reopen a decision. Reviewers can correct a mark or uphold it with a reason. Pending/requested/finalized queue filters use actual scoped records. Safe learner history omits keys, rubric guidance, reviewer identifiers, operation/revision data and full private result audits. Result headings refresh from the recorded snapshot when the component renders. Retained personal result requests remain owner-scoped after enrollment ends; this does not reopen lesson access.

Corrections change future pass/progress/new-credential eligibility using original question marks and the original pass threshold. They do not award/claw back rewards, delete completion history, or change issued/revoked credentials, tokens or files. No schema migration, dependency, bulk reconciliation or working-record mutation is introduced. Decisions are visible in results; no external notification delivery is claimed.

### Final automated and build evidence

- Final `php artisan test`: **231 passed, 1,087 assertions, 273.25 seconds** on guarded `bootkode_test`. There are **16 new correction/review cases**, including snapshot bounds, precision, ownership/self-review, exact replay, stale decisions, owner requests, upheld/corrected history, atomic rollback, safe projection and issued-credential/completion/reward preservation.
- Final `npm run build`: **passed in 5.86 seconds**. Public JavaScript remains **0.92 KB**; the dashboard entry is **418.00 KB**, app CSS **256.59 KB** and dashboard CSS **17.91 KB**. No additional runtime or dependency was added. The existing PostCSS `from` warning remains; the final build did not emit the earlier Browserslist warning.
- **7 changed application/test PHP files** passed syntax checks; dashboard JavaScript passed `node --check`. Blade compilation, route cache/clear and `git diff --check` passed. Route inventory remains **284 routes**.
- Fresh dependency audits remain **8 npm advisories (5 high, 3 moderate)** and **62 Composer advisories across 19 packages**. Advisories were not suppressed and no forced major upgrade was used.
- Runtime verification used PHP **8.4.27**, Laravel **11.46.1**, Livewire **3.6.4**, Tailwind **3.4.19** and Vite **7.3.7**. The working application returned **HTTP 200** after final checks.

### Authenticated browser acceptance

Accepted Chrome evidence contains **44 distinct responsive state samples** at **390/768/1024/1440px** and **21 workflow checks**, with no unhandled browser exception, internal-error page or horizontal page overflow in those accepted samples. Samples cover owned recorded results, request disclosures, personal-result dialogs, pending/requested queues, review dialogs, correction forms, reasoned decisions, stale errors, corrected history and scrolled correction controls. Actual 390/1440 screenshots were inspected, including native field errors and publication controls.

Native forms created two owner review requests without changing the original 70% result. The reviewer corrected one answer from 3 to 2 points (60%) and upheld the other request with an explanation. A second browser tab then changed the first mark from 2 to 1 point (50%); the stale first tab's attempted replacement was refused and Reload cleared its old correction context. Both learner result surfaces displayed 50%, both correction reasons and the recorded request decisions. Other instructors could not list these results; learners received 403 from the staff route. Invalid score errors remained associated with the score field and did not change the saved mark.

Physical Enter opened the correction and focused its bounded score field. Cancel/publication returned focus to the correction control; request/decision replacement focused the corresponding response. Shift+Tab stayed inside the review dialog. Browser testing found that disabling the dialog opener during loading made Escape return focus to the body; the opener now retains focus with a loading opacity state, and the repeated physical Escape check returned to the correct row trigger.

Early harness attempts read a slow server response before it settled and compared the decimal HTML bound `4.00` to the literal `4`; these are excluded from accepted evidence. Final checks await request completion and compare numeric bounds. External analytics, fonts, icons and avatar/CDN assets were blocked during browser QA. Interface screenshots therefore use fallbacks and contain unavailable external icons. This is targeted light-theme/Chrome interaction acceptance, not complete assistive-technology, every-theme or every-browser certification.

### Persistence, cleanup and delivery

Private browser-database evidence records two correction events, unchanged initial review history, final **50% / 5 of 10 points / not passed**, request decisions **corrected/upheld**, and **zero open requests**. The original passing-result reward remains **50 points with one quiz point transaction**. The separate submitted written exercise remains pending, and all three submitted answer records retained their original response text.

Known fixture accounts **30–32** from the initial timing run were removed before the accepted run. Final fixture accounts **33–35**, their known course/lesson/assessment/question records and dependent session/answer/enrollment/reward/role links were removed from `bootkode_browser_test`. Explicit dependent-row checks returned zero. Private evidence stays in ignored QA storage. Only owned QA Chrome/server processes **23136/23131** were stopped after checking their command markers.

Read-only counts and SHA-256 row fingerprints matched before/after for working users, courses, lessons, assessments, questions, attempts, answers, credentials, reward ledger and all **41 migration records**. No fixture account was present in `bootkode_recovered`. On resuming after the environment restart, neither development listener was running; Laravel **8000** and Vite **5173** were restored after checking port state. Final listeners were **10907/10935** and working HTTP was 200; QA ports 8011/9222 were closed.

Code/build commits:

- `54e8ef74 feat(assessment): retain mark corrections and review decisions`
- `89dd7f5a build(ui): compile recorded-mark focus handling`

The documentation commit records this evidence and the remaining limits. Delivery uses an ordinary feature-branch push followed by exact remote HEAD verification; it does not merge or deploy the application.

Remaining feasible assessment work includes richer private project-file/peer-review delivery, exhaustive criteria-editor acceptance and backed-up reconciliation of legacy attempts/definitions without complete snapshots. Provider/OAuth/live-AI/mail acceptance, historical public-file migration, dependency/legal gates and broad accessibility/theme acceptance also remain open. Formal owner reconsideration and explicit correction history for supported finalized written attempts are now implemented; the whole-product request is not declared production-ready.


## Private project/assignment submissions — 22 October 2026

### Implemented boundary

Inspection found file requirements without a real saved learner-file workflow, private manual grading options in public/resumed question projections and project/assignment criteria editors with incomplete validation and scope. The implementation reuses existing attempts, answers, authoring and review services. Configured deliverables and assignments accept private draft files with original instructions/limits; required work is validated before normal submission. Expiry retains only actual saved work. Original file/word requirements and private grading guidance are available to authorized reviewers. Submitted work remains pending until genuinely marked.

Fresh authorization, learner/attempt locks, deadlines, real-byte MIME validation, positive size, extension/count/word bounds, duplicate replay handling, failed-write cleanup, private filesystem visibility, hash checks and owner/reviewer-only downloads cover the boundary. Learner snapshots, including old resumed attempts, omit grading notes/sample answers/rubrics. Submitted files cannot be replaced or removed. No schema migration, dependency, automated execution/file grading or historical regrade is introduced. Legacy attempts without upload rules preserve their original text-only contract.

### Automated, build and route evidence

- Final `php artisan test`: **251 passed / 1,244 assertions / 74.01 seconds**, using guarded `bootkode_test`. This includes **19 submission-integrity cases** and **one configuration-output case covering all 24 config files**. Coverage includes access/ownership, original constraints, replays/rollback, deadlines, required files, byte/type/size/hash validation, safe projections, private visibility, retained downloads and file-only pending/reviewed results.
- Isolated `npm run build`: **passed in 9.04 seconds**. App CSS is **256.86 KB** (`app-y6N7-v5i.css`), dashboard CSS **17.91 KB**, public JS **0.92 KB** and dashboard JS **418.00 KB**. This build excludes concurrent Course Content Studio changes and reproduces the browser-accepted asset hash. The existing PostCSS `from` warning remains.
- **14 owned PHP files** passed syntax checks; existing dashboard JavaScript passed syntax validation. Blade compilation, route cache/clear and diff checks passed. The delivered route inventory contains **285 routes**, including the new verified `assessment.submission-file` download. A separate concurrent studio route in the shared checkout is outside this delivery.
- Fresh audits retain **8 npm advisories (5 high, 3 moderate)** and **62 Composer advisories across 19 packages**. No advisory suppression or forced major upgrade was used.

The first isolated PHP command encountered an incomplete temporary vendor copy. Replacing that disposable copy with a link to the existing installed dependencies allowed compilation checks to run; the full suite above ran in the shared checkout before concurrent import tests were added. No dependency installation/update was performed for this phase. Composer's linked application autoload resolves shared source, so these compilation checks are not represented as a fully independent PHP source environment. Owned application sources were compared byte-for-byte between checkouts.

### Actual browser and storage acceptance

Chrome accepted **82 checks: 52 distinct responsive state samples at 390/768/1024/1440px and 30 workflow checks**. Native author forms created/copy/moved project criteria and created an assignment; learner forms uploaded real TXT, ZIP and PDF files. Checks covered private drafts, another reviewer's draft denial, duplicate attachment, removal/revoked URL, resume, required-file blocking, submission, unrelated instructor denial, private grading guidance, manual **8/10 and 7/10** marks and learner **80%/70%** results. A mobile retake saved/left/resumed with its file and remained ungraded while the earlier result stayed 80%. Initial-review completion focused the queue filter. Native TXT/PDF downloads and an authenticated ZIP response matched original bytes, attachment headers and private/no-store policy. Small files display their actual bytes.

Byte comparison exposed a real defect: a newline before `<?php` in `config/affiliate.php` prefixed binary responses while Content-Length truncated their final byte. Removing that byte fixed all three downloads; no affiliate values changed. A subsequent real-storage probe verified **private visibility, mode 0600 and matching SHA-256** after explicitly setting private visibility. The browser run preceded that final storage option and a later read-only original-requirements paragraph in the review dialog; the probe and final full suite cover those final changes respectively.

390/1440 screenshots were inspected; intermediate widths received layout/action sampling. Accepted samples had no page overflow, internal-error page or unhandled exception. External analytics/fonts/icons/avatars were blocked, producing fallback fonts and unavailable CDN icons. This is targeted Chrome/light-theme interaction acceptance, not complete screen-reader/every-theme/every-browser certification. Local PHP upload limits remain **2 MiB**, even where instructor settings permit more; actual displayed/enforced limits use the strictest configured bound.

### Persistence, cleanup and scope

Isolated browser records contained **three attempts**, **four saved files**, **two finalized answers**, final results **80%/70%**, and an active retake with no result. Only the two real finalized results awarded rewards: **100 points across two quiz transactions**. Author-created questions stored JSON objects rather than encoded JSON strings and had no fabricated answers. Known fixture accounts 36–38 and their course/assessment/session/answer/enrollment/reward links were removed from `bootkode_browser_test`; dependent counts and known private-file directories returned zero. The later filesystem probe used a rolled-back test transaction and deleted its own file. Private evidence stays in ignored QA storage; temporary Livewire uploads retain normal cleanup without deleting another user's uploads.

Read-only row counts and SHA-256 fingerprints of working users, courses, lessons, assessments, questions, attempts, answers, credentials, reward ledger and **41 migration records** matched before/after. No fixture was inserted into the working database. Only owned browser/server processes were stopped; existing development listeners and the concurrent Vite hot file were preserved. Concurrent AI/content-import source, tests, documentation and generated working assets remain outside these commits.

Q&A/peer-review settings are still configuration, not a completed participation workflow. Backed-up legacy reconciliation, other criteria-editor acceptance, review notification delivery and existing provider/dependency/legal/historical-file/accessibility gates remain open. Delivery is an ordinary feature-branch push with exact remote HEAD verification; no merge, deployment or whole-product readiness claim follows.


### Resumed runtime check — 23 October 2026

After the interrupted delivery resumed, the four submission commits were intact and the index contained no staged work. Concurrent content-import source/docs/styles remained as uncommitted work. The existing Laravel listener on 8000 and Vite on 5173 were retained; the current hot file was not changed. MySQL/MariaDB was inactive with no 3306 listener, and the homepage returned HTTP 500 with MySQL connection refused. `sudo -n /opt/lampp/lampp startmysql` was refused because this session requires an interactive administrator password. Database directories belong to mysql, so no unprivileged alternate server, permission change or database reconstruction was attempted.

An administrator must run `sudo /opt/lampp/lampp startmysql` before current HTTP/database acceptance can be repeated. The earlier 251-test, browser and record-preservation evidence above was obtained on 22 October with the database running; it is not presented as a fresh 23 October test run. This runtime blocker does not change the committed source/build acceptance or authorize any destructive database operation.

## Authenticated redesign acceptance — 23 October 2026

Branch: `feat/bootkode-dashboard-redesign`. The exact route inventory is 223 authenticated endpoints, including 208 GET endpoints; guest RedirectIfAuthenticated middleware is excluded. The [page checklist](dashboard-redesign/page-checklist.md) maps 116 directly resolved views and distinguishes source review from browser coverage. The [implementation report](dashboard-redesign/implementation-report.md) records changes, deliberate exceptions and delivery limits.

- Full `php artisan test` snapshot after correcting migrated Blade expressions: **264 passed, 1 failed, 1,368 assertions** in 230.82s, using `bootkode_redesign_ui_test`. The unrelated, pre-existing uncommitted course importer fails `test_changed_source_revision_requires_explicit_new_draft` (`skipped` versus expected `conflict`). Import services/tests were not changed or weakened by the redesign.
- Final affected assessment/profile/navigation run: **30 passed, 200 assertions**. Final expanded navigation/verification run: **5 passed, 76 assertions**, including direct and revoked-role directory protection, unverified wallet rendering and the verified-profile redirect. These final focused runs cover repairs made after the full-suite snapshot. Tests/browser fixtures use only databases ending `_test`; the working database received no migrations or fixture writes.
- `npm run build` succeeds both in the working checkout and an isolated checkout of committed source. Only isolated source assets are staged; the user's initial generated CSS and current working manifest are preserved separately. Existing PostCSS `from` metadata warning is recorded; it does not fail the build.
- `php artisan view:cache` succeeds. **389 compiled Blade templates pass PHP syntax checks**; repaired modal, lesson sidebar, verification alert and HTTP 400 views were checked again. Changed PHP component/test files pass `php -l`. `git diff --check` passes for authored changes.
- **108 deduplicated browser checks across 68 route names/public URLs**: seven roles at 390/768/1024/1440px; populated learner states also at 360/1366px. [Results](dashboard-redesign/evidence/browser-checks.json) record status, widths, interaction outcomes and uncaught page errors. Expected 403s cover learner access to All Users and affiliate access to global affiliate settings. The checked final states have no horizontal page overflow or uncaught page errors.
- Actual interactions: full menu search, drawer Escape, 80px rail toggling, nine profile view tabs, five profile edit tabs, 40 Tab-key steps inside the trapped drawer, focus return, transaction export Escape, admin quick actions, associated course-draft validation and dark mode. Public home, catalogue and login return 200. Existing focused exam/print layouts, every populated/error/editor state, third-party mathematical rendering and live gateway/provider delivery are not certified by these browser checks. Third-party requests were blocked in isolated browser runs; local icon CSS/fonts loaded.
- Intermediate implementation defects included a Blade/Alpine directive collision, two Blade expression insertions, mobile widget/navigation overlap and narrow finance/certificate/list overflow. They were corrected and affected checks repeated. Two pre-existing incomplete Blade blocks and verification component discovery were also repaired. No redesign regression is knowingly left as the importer baseline failure.
- Current dependency review: Composer reports advisories in **19 packages**; npm reports **8 vulnerabilities (5 high, 3 moderate)**. No forced upgrades or advisory suppressions were applied. Compatible security maintenance remains required before production release.
- Git remote remains `https://github.com/Dayoebe/bootkode.git`. Ordinary HTTPS push attempts fail because this session cannot read Git credentials (`could not read Username ... No such device or address`). Local commits remain available; no successful push, PR or deployment is claimed.


## Final redesign continuation — 23 October 2026

- Isolated branch source and compatible runtime: **262 tests passed, 1,347 assertions**, 59.32s. The isolated run excludes uncommitted course-content code.
- Final complete working tree: **275 tests passed, 1,426 assertions**, 63.77s. The user's untracked importer test received a fresh HTTP factory plus preventStrayRequests; assertions and importer behavior remain intact.
- New DashboardWorkspaceRegressionTest: **6 passed, 27 assertions**, covering saved résumé/dashboard data, eligibility support, actual interview aggregates, private record scope, ownership and revoked staff access.
- **306 deduplicated browser checks across 112 routes/public URLs**; 294 HTTP 200 records, 2 expected 403 boundaries, 10 additional successful interaction records. Seven role shells retain four-width coverage; 45 additional workspace routes were checked at 390/768/1024/1440px. Twenty affected-page checks and updated interactions also pass against isolated source/assets. No unresolved overflow, uncaught page errors or unexpected server errors remain in the recorded states.
- Interview tabs/chart/date filter, all system-status tabs, blog SEO/editor, résumé sections/preview/Export Escape/focus return/dashboard return, and profile/drawer checks passed. Chart data uses explicit test fixtures. The evidence JSON and screenshots are under dashboard-redesign/evidence/.
- **387 compiled Blade PHP files passed syntax checks** after repairing both dynamic mentorship dialog labels; **592 changed dependency PHP files** passed syntax checks. Working-tree and isolated production builds, Blade cache, Composer validation/platform checks and staged whitespace checks pass. Audits intentionally exit nonzero: Composer retains **5 advisories in 2 packages**, npm **8 vulnerabilities (5 high, 3 moderate)**. No suppression/forced major update.
- Browser data used bootkode_redesign_ui_test; final suites used bootkode_dashboard_continuation_test. An inconsistent bootkode_test migration ledger was left intact. No working-database migrations or fixtures. Isolated fresh download hit GitHub DNS timeout; copied installed dependencies passed install dry-run/version checks.

This supersedes the initial redesign failure/dependency counts. It does not certify every parameterized/conditional page, provider/gateway delivery, upload/editor edge case or full assistive-technology/contrast behavior. Details and reproducible limits: dashboard-redesign/continuation-report.md and dependency-maintenance.md.

Final delivery: local commits 1250b93d (compatible dependency security), 0cbd0869 (workspace repairs/recorded analytics), f0e6b3a6 (release assets/evidence). `GIT_TERMINAL_PROMPT=0 git push -u origin feat/bootkode-dashboard-redesign` exited 128: `fatal: could not read Username for 'https://github.com': terminal prompts disabled`. No push/PR/deployment success is claimed. The remote and authentication configuration remain unchanged.

## Automated course-content acquisition — 26 October 2026

Extended the existing uncommitted Course Content Studio implementation on `feat/course-content-system`. Reused the current course, section, lesson, assessment/question, authoring-access, AI-provider and usage models/services. Existing unrelated course-expansion source/tests were preserved. No enrollment, progress, payment or issued-certificate semantics were changed.

### Automated and build evidence

- Final `php artisan test --compact`: **321 tests passed, 1,547 assertions**, 177.45 seconds. This is the complete working tree, including the two preserved pre-existing course-expansion tests. Tests ran against the guarded `bootkode_test` database.
- Focused source/provider/pipeline run before the final added repeated-submission case: **58 tests passed, 175 assertions**. Final full-suite results supersede that intermediate count. After the final compatibility guard, a focused run covering legacy skipped-run ownership, selected-subset identity and preserved manual edits passed **3 tests / 14 assertions** (32.48 seconds). The extra regression is additional to the full-suite count.
- `npm run build`: passed, 10.81 seconds; no new frontend dependency or Alpine runtime.
- `php artisan view:cache`, `php artisan route:cache`, `php artisan route:clear`, `composer validate --no-check-publish`, changed/new PHP syntax checks, targeted Pint formatting and `git diff --check`: passed. Route cache was cleared after its verification.
- Fresh dependency review: **6 Composer advisories across `laravel/framework` and `firebase/php-jwt`; 4 moderate npm advisories**. Audit exit status remains nonzero. This feature does not suppress advisories or force incompatible upgrades.

Focused cases cover source discovery/unknown sources; full-licence and per-file/ancestor notice checks; truncated trees; deterministic bounded selection; original identifiers/attribution; safe HTML/code; dry-run; actual draft relationships; owner/subset identity; partial and completed replay; changed-revision conflict/separate draft; retained manual edits; failed-job recovery; revoked/cross-owner access; processing locks; locked reviewed revision; provider disabled/missing configuration; malformed JSON/answer keys; separate daily quota; retained successful stages; server-owned quiz types/weights/ownership/price/publication; real project criteria; CLI generation/replay; and repeated Studio submissions sharing one run. Dedicated network tests reject hostile schemes/hosts/credentials/ports/private DNS answers, verify DNS pinning and redirect refusal, and enforce body byte limits without relying on Content-Length.

### Live source, queue and browser evidence

The official freeCodeCamp source at revision `d6d7c30c60750ad0118635ddfd0cec37810d2b92` was inspected live: complete BSD-3-Clause root notice, ancestor Git trees, Algorithms directory and selected challenge files. The current adapter only accepts this reviewed block. Other curriculum blocks/assets and the separate Odin Project licence are outside its support.

An isolated server on port 8015 and `bootkode_content_browser_test` verified instructor browser preview → database queue dispatch → real `queue:work course-content` worker → persisted two-lesson draft → existing course builder → rerun skipped without a duplicate course. A subsequent live CLI import with a different three-lesson selection created a separate draft and confirmed that **all three lessons contain the complete licence notice**. The earlier two-lesson fixture predates the final per-lesson-notice repair; it was deliberately not overwritten by reruns. Both drafts remained unpublished, unapproved and absent from `Course::publiclyAvailable()`; the isolated database contained no enrollments or certificates.

The final Studio was rendered at **390, 768, 1024 and 1440px**. Each width had one primary heading, no document overflow, real existing form-control styling and an explicit disabled AI action. Screenshots were inspected at mobile/desktop sizes. Browser interaction verified the required-preview error, real licence preview, queue feedback, retained run history, actual editor navigation and duplicate status. Student access returned **403**. There were no page JavaScript errors in the checked layout states. This is targeted browser evidence; other themes, screen-reader acceptance and live AI output are not certified.

Evidence lives under ignored `storage/app/course-content-qa`: final test/build/audit outputs, browser script/results/screenshots, queue-worker output, live CLI output and database projections. These are verification artifacts, not product seed data.

### Data, setup and remaining limits

The additive run-tracking migration already existed and was **already applied to `bootkode_recovered` when audited**. This continuation added no migration and ran no working-database migration or fixture seeder. A final read confirmed **zero `content-qa.*@example.test` fixture users in the working database**. All browser/course fixtures and fresh migrations were restricted to `bootkode_content_browser_test`; tests used `bootkode_test`. Production `.env` credentials were neither printed nor changed.

Deploy/review the existing forward run migration where pending, with normal backup safeguards. Run the dedicated connection's worker:

```sh
php artisan queue:work course-content --queue=course-content --timeout=600 --tries=2
```

It uses a 960-second database reservation; job timeouts are 600 seconds and processing locks expire after 900 seconds. Multiple-host workers require shared atomic cache storage. Public GitHub fetching requires cURL/DNS access and remains subject to source rate limits. AI needs `BOOTKODE_AI_ENABLED`, a supported configured provider, server-side key/model and the documented separate course-generation quota.

No paid/live AI generation was performed. Blueprint, lesson, quiz/project generation and recovery were verified with deterministic HTTP/provider fixtures. Human factual, source-reference, pedagogical and assessment-key review remains required before the normal quality/approval workflow. Arbitrary repositories, unreviewed curriculum blocks, source media/assets/package uploads and automatic publication are unsupported. Existing dependency and broader provider/release gates remain open.

### Git delivery

Local feature commits: `e25fe574` (pipeline), `c5aa7da6` (Studio/CLI/tests), `02846526` (documentation/build). Ordinary `git push --set-upstream origin feat/course-content-system` was attempted with interactive prompts disabled and failed: GitHub HTTPS username/credentials were unavailable. No force push or reset was used. At that checkpoint, the existing expansion command/service/test and their documentation paragraph remained uncommitted; they are now integrated in the main course-content completion below.

## Runtime log follow-up — 26 October 2026

A later log review found a **current MySQL outage**, after the course-content verification completed. `storage/logs/laravel.log` contains repeated local `SQLSTATE[HY000] [2002] Connection refused` errors while rendering the public footer. XAMPP reports MySQL stopped; no MySQL process or TCP listener on port 3306 was present. `php artisan queue:failed` also cannot query its table. The earlier `testing` warnings/errors came from the recorded negative-path test runs; they do not establish a current provider or import failure. The current application is not declared operational.

`sudo -n /opt/lampp/lampp startmysql` failed because an administrator password is required. The service remains blocked on an operator starting MySQL through XAMPP or the normal administrator command. No database initialization, restore, migration, credential change or record change was attempted. The protected MySQL error log could not be inspected, so the cause of the service stopping is not established.

The public 500 view also depended on the database-backed application footer, causing a second exception while rendering the original failure. Replaced only that error view with standalone Blade using existing semantic tokens/panel/button styling. It makes no database/authentication lookup and removes the invented support address and ambient animation. `ErrorPageResilienceTest` invokes Laravel's exception renderer with all Eloquent connections forbidden: **1 test / 6 assertions passed**. `npm run build` passed (6.48 seconds); view cache, PHP syntax and diff checks passed. A separate debug-disabled test server returned HTTP **500** with the intended safe message and no SQLSTATE disclosure while MySQL remained unavailable. This verifies error handling, not recovery of the application. The database-dependent suite and live workflows cannot be freshly verified until MySQL is restored.

The outage response was also exercised in Chrome at **390/768/1024/1440px**: one primary heading, no document overflow, expected HTTP 500 and safe generic message. The mobile screenshot was inspected. The temporary port-8016 QA server was stopped afterward; the user's port-8000 server was preserved.


## Main course-content completion — 26 October 2026

This continuation supersedes the earlier live-AI, expansion, worker and MySQL blockers above. MySQL is available again; the current public home request returns HTTP 200. Recent `testing` log warnings/errors are expected negative-path coverage, not evidence of a new working-database outage.

### Current implementation and regression evidence

- Full guarded `bootkode_test` suite: **332 passed / 1,602 assertions**, 91.64 seconds. New expansion cases exercise saved-section recovery, completed replay, concurrent locks, edited legacy snapshots, edits during generation, role/ownership changes, Studio actions, cross-instructor denials and additive licence repair. Provider coverage rejects truncated structured responses.
- `npm run build`: passed in **5.94 seconds**. Existing asset hashes were retained alongside the updated manifest/current CSS. No dependencies or migrations were added.
- Final Blade cache, route cache/clear, Composer validation, targeted Pint (12 files), changed/new PHP syntax (13 files) and whitespace checks passed. After the notice-formatting adjustment, the focused attribution checks passed **2 tests / 26 assertions**; the full-suite count above is unchanged. Fresh audits retain **6 Composer advisories across Laravel/JWT and 4 moderate npm advisories**. No advisory was suppressed.
- Course generation and expansion now share locked quota/usage accounting. Strict JSON schemas fixed malformed output found by the real configured provider; server-side validation still rejects invalid lesson/answer structures. Module output tokens are configurable and bounded; no vendor/model is hardcoded or replaced.
- History shows real categories and validation/quality issues, runs the existing quality checks, and offers expansion/retry alongside the actual editor link. Fresh role and current course access are enforced for every action. No scan or job grants approval/publication.

### Configured live provider and authenticated browser

The actual environment-configured Groq provider/model successfully generated one course through the CLI/service and another through authenticated browser → database queue → real worker → actual course builder. Both were isolated to **`bootkode_content_acceptance_test`**, each with **2 modules, 4 lessons, 2 quizzes and 1 capstone project**, unpublished and unapproved. The generated marketing topics demonstrate use of the existing category system beyond programming. No acceptance fixture was inserted into the working database.

The initial real attempts exposed timeouts, malformed structures and truncated/incorrect answer shapes that deterministic fixtures did not reveal. Failed attempts persisted no course, counted toward the unchanged quota, and retained successful validated stages. Final strict-schema calls completed successfully without weakening validation. This is delivery/integration proof, not certification of factual accuracy or educational quality.

Authenticated browser evidence at **390 / 768 / 1024 / 1440px** records one primary heading, no document overflow and no JavaScript errors in the checked states. Mobile/desktop screenshots were inspected. Interaction also verified the actual category, a real quality finding (missing course thumbnail), queue feedback, completed counts and navigation to the newly generated draft's builder. Evidence: ignored `storage/app/course-content-acceptance/browser-results.json`, screenshots, `browser-worker.txt` and `live-generation-schema.txt`.

### Recovery of the existing failed expansion

The existing failed `ai_expansion` run **3**, linked to working draft course **1**, was inspected against its saved original lesson snapshots. Before changing it, a private mode-0600 backup of the run and course/sections/lessons was written to `storage/app/course-content-acceptance/backups/working-expansion-20261026-142547.json` (SHA-256 `1dbdf839cbd31db45c8835128b7ee9c8dd70536307283a82e327082e6ddb015c`). No learner/history record was removed or reset.

The managed worker resumed the same run, retained two successful sections across a transient provider failure, and completed its remaining section. The result is **3 sections, 10 lessons, 3 quizzes, 12 questions**. A backup comparison verifies all original lesson IDs and original text, and the existing course description, are preserved. The course remains unpublished and unapproved.

A second private backup (`backups/completed-before-attribution.json`) preceded the explicit additive legacy-notice command. It restored the missing full verified BSD notice in nine older lessons; all ten now carry the complete notice. Idempotent repair is regression-tested. Current projections and preservation booleans are in `working-after.json`; backup contents stay out of Git.

### Persistent worker and remaining release limits

`bootkode-course-content.service` is installed as an enabled, active systemd user service. `Linger=yes` allows operation beyond logout; MySQL/provider/network availability remains required. The repository contains the portable template at `deploy/systemd/bootkode-course-content.service`. The worker was restarted with final code, processed an already completed run without duplicate content/provider usage, and records RUNNING/DONE in its private log. Queue reservations, 600-second job timeout, 900-second overlap locks and retry backoff remain explicit.

Course output still needs human factual/assessment review, missing assets and normal quality/approval checks. Additional source adapters, unreviewed content/assets/packages, automatic publication and broad accessibility/theme certification are outside this delivered slice. Dependency advisories and Git remote authentication remain separate release limits; no production deployment is claimed. The older expansion source/tests are now integrated into this feature rather than left as unrelated work.


### Completion delivery status

Local commits: `035fefbb` (strict AI output/shared quota), `b5b23d99` (expansion/review UI and safety regressions), `70797953` (managed worker, build and live evidence). The final ordinary `GIT_TERMINAL_PROMPT=0 git push --set-upstream origin feat/course-content-system` again exited 128: `fatal: could not read Username for 'https://github.com': terminal prompts disabled`. The feature is committed locally; remote delivery remains blocked by missing Git HTTPS authentication. No reset, force push, replacement remote history or deployment was attempted.


## Direct working-course creation — 26 October 2026

The supplied super-admin account was authenticated through the real application. Three original courses were then persisted through `CourseGenerationService` in **`bootkode_recovered`**, owned by editor ID 1:

| ID | Course | Structure | Assessments |
|---|---|---|---|
| 4 | Build Your First Responsive Website | 3 modules / 9 lessons | 3 quizzes / 1 capstone |
| 5 | Spreadsheet Skills for Better Business Decisions | 3 modules / 9 lessons | 3 quizzes / 1 capstone |
| 6 | Digital Marketing: Plan, Create and Measure Your First Campaign | 3 modules / 9 lessons | 3 quizzes / 1 capstone |

The courses contain approximately 9,000 words of original teaching text with worked examples, practice tasks, feedback and check cases. There are **36 multiple-choice questions with answer explanations** and **three 100-point manual-review project criteria**. New Web Development, Data Analysis and Digital Marketing categories use existing category resolution. Every course and lesson remains a draft; course approval/public availability is false, and mechanical public quality endorsements are disabled pending editorial review.

Three original vector covers and actual downloadable materials were saved: the website reference ZIP, fictional 12-order CSV and campaign worksheet. The spreadsheet check figures were independently calculated: all line values 97000, completed value 85500, channel values 23500/36500/25500. The reference website was tested in Chrome: quote cases 15000/35000/65000, rejected blank/negative/fractional input, no JavaScript errors and no overflow at 390/768/1024/1440px. The curriculum links to verified official MDN/Microsoft/Google references as optional further reading; third-party course bodies were not copied.

Before writes, existing course/section/lesson/assessment/question records and learning/wallet/certificate fingerprints were backed up privately. The first insert rejected an invalid quiz difficulty value and rolled back atomically; mapping question difficulty to the existing `easy` enum resolved it without changing the schema. Before/after checks confirm the two old courses and recorded history remain unchanged. No learner accounts, enrollments, payments, marks or issued certificates were fabricated. Private originals, backups and projections are under ignored `storage/app/course-authoring-20261026`; credentials are absent from the curricula and Git.

Creation exposed a quality-scanner false positive on escaped HTML examples and the outline's creation-time sorting. The scanner now reads actual attributes with DOMDocument/LIBXML_NONET, ignores code/pre descendants and avoids treating search text as rendered HTML. Real missing files still fail. The outline follows stored curriculum order with deterministic ID tie-breakers. Regression checks cover both behaviours. Final full guarded test suite: **336 passed / 1,615 assertions**, **75.46 seconds**. Blade cache, changed PHP syntax and whitespace checks pass. No frontend dependency, schema or UI styling was changed.

Authenticated desktop checks opened all three actual builders, first/final lesson content and each final lesson's quiz/capstone manager with HTTP 200. All six asset requests returned HTTP 200 with real bytes; the web HTML example remained escaped instructional content. Browser artifacts are in the same private directory. Automated checks do not establish human factual/pedagogical approval, full screen-reader acceptance or publication.


Final responsive review: **12 actual builder/page-width combinations** (three saved courses × 390/768/1024/1440px) passed on fresh loads with one main heading, no document overflow, no JavaScript errors and correct visible module order. Long course titles exposed a toolbar flex-width defect; bounded title sizing/wrapping resolved it without concealing page content. Screenshots and `layout-results.json` retain the evidence. The initial resize-based probe also captured a shared-shell cross-breakpoint state difference; the recorded acceptance matrix uses fresh loads at each width.

The final frontend build passed in **6.35 seconds** and Blade cache passed after the toolbar adjustment. The full-suite count above precedes that layout-only change; the rendered matrix verifies the final markup. Original asset hashes were preserved. Course records/materials are present in the working database/storage and an additional private export contains all three completed curricula. The temporary verification session file was removed after browser checks.

Software fix commit: `12cf0992` (rendered-media detection and curriculum order). Ordinary push again failed because GitHub HTTPS credentials are unavailable; course creation itself succeeded locally and is independent of remote Git delivery. No publication, force push or working-database migration was performed.


## Assessment authoring stays in the lesson — 26 October 2026

Removed the “Open assessment authoring workspace” link and AssessmentManager's standalone layout/header mode. Existing `lesson.assessments.manage` URLs retain their name/path but enforce current editor/course access and redirect into the correct course builder with `lesson` and `tab=assessment`. dashboard.js reads only supported tab names and keeps tab/lesson location state synchronized during in-page navigation. Mobile icon-only tab controls retain accessible names. The learner assessment route and grading/persistence rules are unchanged.

Authenticated Chrome verification against the actual working account exercised the reported lesson 26 URL: it lands in course 4's builder with the Assessment region visible and one primary heading. Create/cancel remains in that lesson. Content, Media, Settings and Assessment switches all pass. Lesson 34 verifies quiz-question edit/cancel, assessment edit/cancel, project-criterion edit/cancel and return-to-list in place. Selecting lesson 26 from the outline retains the assessment view, updates the URL and loads its own assessment list. No working assessment or learner record was saved/changed by these checks.

Browser testing caught a stale-list DOM morph despite correct server create-state output. A keyed view container fixes list/create/edit/questions replacement. The final recorded flow passes without JavaScript errors. Fresh assessment-tab layouts at **390/768/1024/1440px** have one main heading and no document overflow; screenshots were inspected. Assignment and Q&A criteria still use their existing embedded managers; this browser run did not exercise their authoring controls or full screen-reader acceptance. Evidence is under ignored `storage/app/assessment-inline-20261026` (`browser-results.json`, screenshots, build and test logs).

Final guarded `_test` suite: **339 passed / 1,628 assertions**, **95.54 seconds**. Three new regressions cover the authorised redirect/correct lesson, guest/learner/cross-owner refusal, embedded header and create/edit/question views. Production build passed in **6.20 seconds**; Blade cache, route cache/clear, changed PHP syntax and whitespace checks pass. Existing generated asset hashes were retained. No schema, dependency or working-database migration was introduced.


Delivery: source commit `a0fefd6d`, build/evidence commit `480afe76`. Ordinary push was attempted and GitHub HTTPS authentication remains unavailable (`could not read Username`); the local UI fix is committed. The rebuilt Trix bundle preserves a significant space inside an existing template literal, also present in the previous bundle. Git attributes exclude end-of-line space diagnostics for generated JavaScript only; source whitespace checks stay enabled and the complete feature diff now passes. No bundled string content was altered.
## Original imported-course content revision — 26 October 2026

Directly revised the two pre-existing imported drafts in bootkode_recovered: course 1, Practical Algorithms with JavaScript (11 lessons), and course 2, JavaScript Data Structures: Arrays and Objects (13 lessons). Each has three ordered modules, three five-question quizzes and one 100-point project criterion. The 22 original lesson IDs, all original section/assessment/question IDs, existing slugs and immutable source-run records remain intact. Both courses and their lessons remain drafts; public quality labels are disabled. Corrected pairing indices, binary-search trace/failure contract, inventory row schema, repeated-letter permutation convention, copying depth and implementation-specific complexity explanations.

Before the working write, an additive migration of the dedicated bootkode_editorial_revision_20261026_test database and a clone of only the inspected course graph exercised the same locked edit with a synthetic QA author confined to that test database. Payload SHA-256 matches the working application. Existing author access, validation and learning-history guards pass; all stored MCQ correct/incorrect option positions are checked through Question::isCorrectAnswer. Working edits were backed up before the transaction. Before/after fingerprints confirm unrelated course graphs, enrollment/progress/answers, wallets/transactions, issued certificates and course_content_runs are unchanged. No working-database migration or learner fixture was created.

The actual shipped ZIPs were extracted into temporary directories and executed with Node.js: algorithms **15,428 passing checks**, data structures **392 passing checks**. The checks run original teaching snippets and reference implementations, with deterministic sort cases, independent binary-search/set comparisons, exhaustive bounded disjoint-pair matching, position-permutation enumeration, inventory shape/non-mutation and catalogue stock-boundary/copy tests. They do not execute imported third-party solutions. The catalogue test harness normalizes both VM-realm actual and expected values before comparison. Lesson/schema/input bounds are explicit; this is evidence for the taught contracts, not arbitrary inputs or production workloads.

The local quality scan reports no broken local materials; remaining findings are unpublished lessons and external URLs not remotely checked. Quality review/approval remains pending. No application source, dependency, schema or frontend build output was changed; the previous full application suite/build results remain recorded above, while this data revision uses the dedicated database replay and executable-content checks. Private backups, authored payload, exports and browser evidence are under ignored storage/app/original-course-revision-20261026.

Authenticated Chrome checked all **24 saved lessons**, including their rendered teaching text and full notices. Both final lessons expose their five-question quiz and actual capstone brief inside the existing Assessment tab. Eight builder/width combinations (two courses × 390/768/1024/1440px) pass with one primary heading, no document overflow and no JavaScript errors; representative desktop/mobile screenshots were inspected. Four final cover/ZIP HTTP requests return 200 with matching SHA-256/bytes. Both final ZIPs contain course-specific guides and were extracted and executed again after guide review. Browser-result and final-asset manifests retain the evidence.

A final read-only verification checks all 24 lessons and 30 MCQ keys, full verified source notices, draft exclusion from discovery, unchanged unrelated/history/source records and unchanged saved course rows after browser inspection. All pass. No authoring save, learner enrollment, submission, mark or payment was performed in browser verification. Full learner participation, remote-link health, every legacy UI control/theme and assistive-technology acceptance are outside this targeted editorial check.

## Groq integration and single application log — 27 October 2026

Read the actual provider/configuration/services/routes/views/tests and working Git state. Existing Groq credentials/model remain server-side; no key was printed, moved into browser state or committed. The configured provider successfully answered a live plain connection prompt and strict JSON-schema probe. The final operator command returned a verified result in 1,827 ms; the authenticated administrator also exercised the actual Studio connection button successfully. These checks send fixed synthetic text without course/learner context and create no course, conversation, enrollment, payment or mark. Earlier isolated full-generation acceptance remains documented above; this continuation did not generate another course.

Added AiConnectionService, bootkode:ai-check, a super/academy-admin-only Studio button (two attempts/minute), locked safe result state and explicit configured/verified copy. Provider 400/401/403/404 failures now have actionable safe messages; response bodies/keys remain excluded. Coding Mentor's boot guard checks current roles on every Livewire request. Eight new regressions cover strict response validation, no network for missing/disabled configuration, command exit status, administrator throttling, instructor refusal, credential/body privacy and role revocation. Focused run: 17 tests / 64 assertions passed. Final full guarded test suite: **347 passed / 1,671 assertions**, **185.91 seconds**.

Authenticated Chrome verified the real connection button and Studio-to-mentor navigation. Fresh Studio and mentor loads at **390/768/1024/1440px** (eight combinations) have one primary heading, no document overflow and no JavaScript errors. Screenshots were inspected. Production build passed in **12.44 seconds** with the existing PostCSS from-option warning. Existing generated assets were retained; current manifest/output hashes are unchanged. Blade cache, changed-PHP syntax and git diff --check pass. This is targeted acceptance, not every legacy control/theme, assistive technology or future AI output.

Log inventory found **137** extra .log files: old test/build/browser/server captures and course-content-worker.log. Checked active writers, changed both the installed systemd unit and repository template to journal output, reloaded/restarted the worker gracefully, then archived the inactive captures into **storage/app/diagnostics/legacy-logs-20261027.tar.gz** (0600; every member SHA-256 verified before removal from storage/logs). storage/logs now contains only laravel.log, whose content was retained. Application environment/example/default select the single channel. Worker console output is available through journalctl --user -u bootkode-course-content.service; no second application log is created.

Latest local ERROR records were MySQL connection refusals at 08:05–08:06 UTC (09:05–09:06 Lagos), while the queue worker was starting. A fresh SELECT 1 against bootkode_recovered, /login HTTP 200 and active worker confirm the current connection is healthy. XAMPP's non-root status helper cannot read the root/mysql-owned PID and therefore misreports stopped; TCP/SQL/process checks provide the actual evidence. No database restart, reset, destructive migration or log truncation was performed. Expected testing-environment negative-path warnings are distinguished from current local failures. Private browser/connection evidence is under storage/app/groq-integration-20261026 (work began 26 October and final checks completed 27 October).

## Q&A authoring and private peer participation — 27 October 2026

### Current scope and implementation

The checkout had advanced since the earlier remaining-work audit: Course Content Studio, its working migration, managed worker, real provider acceptance, subsequent Groq checks and logging consolidation were already committed. The working tree was clean at `f923bb02`. This continuation uses `feat/qna-participation` and does not regenerate courses, publish working drafts, call AI or send external notifications.

Inspection confirmed Q&A's double-encoded options, incomplete nested authoring validation and disconnected participation/approval settings. `QnaResponseService` and `QnaDiscussionService` now extend existing private attempts, answer records, authoring and official-review services. New versioned topics support distinct saved original responses with original count/character limits, instructions and sharing rules. Blank/duplicate/short/oversized work cannot complete a required topic. Expiry records only actual saved work. Unicode at the full permitted character boundary fits the existing text column. Legacy text-only attempts retain their private original contract.

Sharing requires an explicit learner action after submission. Eligible peers must submit complete original responses to that same topic. Original approval settings govern both shared text and feedback. Current account, actual enrollment/lesson and reviewer ownership are checked on requests. Mutations lock the actor/answer, compare the original session snapshot, preserve history and handle exact retries; stale moderation is refused. Pending/rejected feedback and its moderation explanation are not disclosed to the response author. Safe projections exclude private evaluation criteria, official grades/feedback, files, email addresses and audit actor identities. Official marks/rewards remain with the existing instructor-review service. Owners can withdraw through retained personal results after enrollment ends without reopening course access. No migration, dependency or automatic historical conversion is introduced.

### Automated and build evidence

- Final `php artisan test`: **373 passed / 1,795 assertions / 91.20 seconds**, against guarded `bootkode_test`. There are **26 new Q&A/title-markup cases** covering validation, original/resumed snapshots, pending/final official results, sharing/feedback approval and privacy, ownership/current roles, exact replay, stale decisions, rollback, retained withdrawal, optional-work bypass refusal, Unicode storage, locked author context, scoped object authoring and escaped titles/text. Existing financial, credential, project-file and learning regressions remain enabled.
- `npm run build`: **passed in 8.06 seconds**. Active app CSS **217.04 KB**, dashboard CSS **17.91 KB**, public JS **0.92 KB**, dashboard JS **419.48 KB**. Active manifest/output hashes match the previously committed outputs; no generated-asset change is needed. Previously committed older hashed assets removed by Vite's clean build were retained. The existing PostCSS `from` warning remains. No additional runtime or palette is introduced.
- **12 changed/new PHP files** passed syntax checks. Blade compilation, route cache/clear and `git diff --check` passed. Current route inventory: **287 routes**, including verified `assessment.discussion`. Existing authoring URL redirects and private offline-cache exclusions remain in place.
- Fresh dependency audits report **2 moderate npm advisories** (`@tailwindcss/typography`, `postcss-selector-parser`) and **6 Composer advisories across 2 packages** (5 in `laravel/framework`, 1 in `firebase/php-jwt`). Laravel findings include a critical severity; these remain release gates. This phase changes no package, major version or advisory configuration. Older larger audit counts are historical.

### Browser acceptance and limits

Accepted Chrome evidence contains **87 checks: 60 distinct responsive state samples at 390/768/1024/1440px and 27 workflow checks**. Native forms create, copy, move and edit Q&A topics; Enter-key moves retain an enabled move control; cancellation retains saved content and a new form clears old editing state. Learners save/resume two original responses, encounter required-response validation, submit actual pending work, explicitly request sharing and give retained peer feedback. The course owner approves sharing/feedback and awards a genuine **8/10 / 80%** mark through Assessment Reviews. Stale moderation, unrelated-instructor refusal, unsubmitted-peer exclusion, private pending feedback and official-grade/feedback exclusion from the peer board were exercised. Retained personal results withdraw sharing after enrollment removal, restore focus to the response and leave the original mark intact; peers then lose the shared response and feedback.

Actual 390/1440 screenshots were inspected, including author forms, approved feedback, recorded results and the final withdrawn-peer state. Accepted samples have one primary heading and no document overflow/error page. Initial harness probes measured an in-progress responsive transition, checked focus before the post-morph animation frame and expected a different valid required-response message; those probes are excluded. An interrupted run was restarted on the same guarded disposable fixtures. One final read timed out under concurrent test load and was repeated. Strict selectors for the final navbar and duplicate Cancel controls were narrowed in follow-ups; accepted records include those repeated checks, with no duplicated state samples. Follow-ups record zero unhandled JavaScript errors; the earlier interrupted harness counter is not represented as a persisted whole-run JavaScript audit.

Visual inspection found a real double-escaped ampersand in the shared navbar title. Plain-text normalization plus escaped output fixes it, and a regression verifies that script markup still cannot execute. External analytics/fonts/CDN resources and service workers were blocked in browser QA; locally hosted icons remained available. This is targeted Chrome/light-theme acceptance, not full theme, assistive-technology, every-browser, load or offline-pack certification. Sharing is optional, one feedback entry per peer/response is retained, feedback is capped at 100 entries and the board paginates ten responses. Closed sharing requests cannot silently reopen. No external notification delivery is claimed.

### Persistence, cleanup and runtime

Private database evidence records **two submitted attempts and two answer records**. One result is finalized at **80%**, the other remains pending with no published percentage. Original response text is retained. The single real passing result produced **one 50-point quiz reward**, plus its existing 10-coin/75-XP rewards; peer actions produced no reward or grade. Sharing history retains approval, peer feedback and withdrawal. Two native-authored topic records store JSON objects, and the edit updates only its actual owned definition.

Known fixture users **41–45**, their isolated course/category/section/lessons/assessments/questions and dependent records were removed from `bootkode_browser_test`. Checks returned zero known users, answers, attempts, reward data/ledger and enrollment/progress links. No working fixture was created. Read-only counts and SHA-256 row fingerprints match the pre-change baseline for working users, course/lesson/assessment/question graphs, attempts/answers, wallets/ledger, credentials, content runs and all **42 migrations**. Private screenshots, synthetic fixtures and evidence remain in ignored `storage/app/qna-acceptance`.

After the environment interruption, MySQL was healthy and neither development listener was running. Laravel 8000 and Vite 5173 were restored after checking port state. Vite's explicit IPv6-host hot URL was malformed, so the owned dev process was rebound to loopback IPv4; no source/configuration change was needed. Working homepage and development assets were checked again. Only the owned private QA server was stopped; normal development services remain. `storage/logs` still contains only the retained `laravel.log`.

The consolidated roadmap supersedes older statements that Studio and versioned Q&A/peer participation are unimplemented. Notification delivery, backed-up historical-data/account-lifecycle work, unsupported product promises, broader accessibility/theme coverage, existing dependency findings and deployment/editorial/legal gates remain. Branch delivery does not merge, deploy or publish courses.


## Community replies and saved job alerts — 27 October 2026

### Result and boundaries

Implemented original retained administrator replies to owned community requests, actual native portal notices, real saved job criteria/frequency/pause/removal, bounded public-job match receipts and optional queued email. Current ownership/account/role, public visibility, salary currency/hidden salaries and deadlines are checked server-side. Replay does not duplicate a reply or job receipt; failed source/notice/receipt writes roll back together. No-match checks do not invent delivery timestamps. Original publication time is not used as a lossy cursor.

New email opt-ins default off and are shared between local forms and Notification Preferences. Queued jobs recheck actual source, account and preferences, defer quiet hours/weekends and keep generic private-portal messages. Array/log mailers remain unavailable, and transport acceptance is distinguished from mailbox delivery. Queue/transport failures retain safe retry states without provider bodies or credentials. Central preference saving locks and merges current keys; native quiet-hour validation is fixed. Test delivery explicitly reports unavailable instead of calling a missing class. The native job-sort control now uses explicit directions instead of toggling a string into a boolean. See notification-delivery.md for operations and limits.

### Automated/build verification

- Final full `php artisan test`: **402 passed / 1,929 assertions / 264.59 seconds**, guarded `bootkode_test`. **29 notification cases** cover private access/current roles, retained replies, real responder/time, replay/rollback, email opt-in/unavailable/transport/retry/source rechecks, safe errors, matching visibility/currency/hidden salaries/deadlines, zero bounds, durable receipts, old-draft publication, bounded batches, owner scope, quiet hours/weekends, native preference validation/merging and revoked accounts. Financial, learning, credentials, Q&A and existing domain regressions remain enabled.
- Earlier focused run: **28 passed / 125 assertions / 223.23 seconds**. A later deadline-recheck case is included in the full 402-test run. Initial failures found an incorrect route name and invalid render-time validation handling; both were fixed. An obsolete career test expecting alert unavailability now verifies blank validation and actual owned persistence. No assertion was relaxed to conceal a failing supported rule.
- Final `npm run build`: **passed in 6.07 seconds**. App CSS **216.94 KB**, public JS **0.92 KB**, notifications JS **1.31 KB**, dashboard CSS **17.91 KB**, dashboard JS **419.48 KB**. Active app CSS changes to app-DStiIVrb.css; older unrelated committed hashes removed by Vite's clean build were retained. Existing PostCSS `from` warning remains. No package or additional runtime was added.
- Syntax checks passed for **18 changed/new PHP source/test/config files** and six Blade files. `view:cache`, route cache/clear and `git diff --check` passed. Normal route contracts remain unchanged; console delivery commands are additive.
- Fresh audits: **2 moderate npm advisories**, in @tailwindcss/typography and postcss-selector-parser; **6 Composer advisories across 2 packages**, five in laravel/framework (including critical) and one low firebase/php-jwt advisory. No dependency range, security policy or suppression changed. These findings remain release gates.

### Browser evidence and limits

Accepted Chrome evidence contains **68 checks**, comprising **44 responsive state samples at 390/768/1024/1440px and 24 workflow checks**. Native forms save the local opt-in, actual private staff reply and a real owned job alert; matching records only the eligible public NGN job and a repeat records none. Frequency changes restore focus, paused controls disable checks, resume/filter reload uses saved criteria, unrelated users cannot read private replies or saved filters, and the existing notification center shows actual generic notices. Native notification opening reaches private owned feedback. Central preferences reflect both local opt-ins and retain quiet-hour edits through a real form/reload; removal deletes only the owned saved alert. Separate native checks switch sorting in both directions.

Reply dialogs trap keyboard focus and return it on Escape; text is escaped, including literal script markup. Screenshot review found an unoutlined reply textarea; the final field has a visible 1px border/focus ring and bounded layout at all four widths. Actual 390/1440 screenshots were inspected for the reply, saved alerts, job page and preference form. Samples have no document overflow; the main states have one primary heading and no error page. Both accepted runs record zero unhandled JavaScript errors.

Earlier harness runs selected the wrong moderation label, compared decimal strings rather than numeric salary values and selected a hidden navbar copy of the notification form. Those runs are excluded; accepted records select the actual controls and visible form. An updated small follow-up covers the final sort/field changes. External origins and service workers were blocked; legacy externally generated company-avatar fallbacks therefore did not load in QA. This is targeted Chrome/light-theme native interaction acceptance, not all themes, screen readers, browsers, load, offline packs or every older preference/channel/editor interior.

### Persistence, cleanup and operation

The new migration was first verified in dedicated bootkode_test and bootkode_browser_test. Before local application, a private 0600 backup retained the affected schema/rows and all original migration rows; working job-alert storage did not exist and community_feedback had zero rows. Guarded forward application of only 2026_10_27_100000_add_notification_delivery_records succeeded in **403.28ms**. Working migrations are now **43**. CHECK TABLE returned OK for job_alerts, job_alert_deliveries and community_feedback; all three remain empty. Original selected working columns/rows have identical counts/SHA-256 fingerprints, and all **42 original migration rows** are unchanged. No fresh/reset or synthetic working fixture was used.

Private acceptance evidence records one actual retained reply with its real fixture administrator/time, one saved alert, one matching job receipt and two native notices. Opted-in email states are unavailable under the array transport. Known final fixture users **52–54**, their feedback/jobs/alerts/receipts/notices and dependent reward/role/activity records were removed only from bootkode_browser_test; targeted cleanup checks returned zero. Earlier failed harness fixtures were also removed before reseeding. Synthetic credentials, snapshots and screenshots stay ignored under storage/app/notification-acceptance.

Read-only working commands report zero due alerts and zero recorded emails needing review, with no records/messages changed. The new automatic-alert flag remains false; the pre-existing newsletter schedule remains intact. The owned private QA listener on 8013 was stopped after acceptance. Normal Laravel 8000 and Vite 5173 listeners were absent at the final runtime check and were restored only after confirming the ports were free. The working homepage, Vite client and dashboard entry return HTTP 200, and public/hot contains the valid IPv4 loopback URL. storage/logs retains only laravel.log.

No external mail was sent. Live SMTP/mailbox, production asynchronous worker/scheduler and deployment configuration still need separate acceptance. SMTP cannot promise exactly-once email across a crash after provider acceptance. Existing review/reconsideration, CBT reminder and achievement stubs are not implemented by this phase; push/SMS remain unconnected. Historical files/accounts/attempt reconciliation, broader theme/accessibility/editor acceptance, dependency findings and deployment/editorial/legal gates remain. Branch delivery does not merge, deploy or publish courses.

Implementation commit: **7b726f67**, on **feat/notification-delivery**, following the already pushed Q&A branch commits. Repository delivery preserves feature-branch history; no merge, deployment or course publication is performed.


## Learning delivery, clean installation and CI — 27 October 2026

### Implemented behavior

Written-result finalization, reconsideration requests, upheld decisions and explicit corrections now create actual private portal notices through the existing review service. Current active/verified reviewer roles and source ownership are checked; source history and notices commit together. Original responses, private marking guidance, grades, feedback and review reasons are excluded from generic notification payloads. Recipients read their actual retained results or authorized review queue. Durable learning-event receipts survive notice deletion and prevent retries from recreating the same event.

CBT reminders use the active Assessment/recorded-attempt model, enrolled published/approved course scope, supported single-answer automatic questions, nonempty choices, a configured pass mark, a stored upcoming deadline and an untaken eligible attempt. Unassigned global quizzes and lesson-linked assessments are excluded. Existing primary/historical enrollment sources remain supported. Current frequency, changed deadlines, enrollment withdrawal, account state, current question format and attempts are rechecked before queued email. Notification links must match the configured application host, with restricted local/testing loopback aliases; a forged request Host cannot grant destination authority. This phase does not change attempt deadline enforcement.

Course-review reminders reuse actual completed enrollments, original reminder counters and existing review records. Frequency, individual/global opt-out, future-course opt-out, completion and reviewed-course exclusion are enforced. Superseded queued reminders and reminders above a newly selected minimal limit are cancelled. A signed expiring GET only shows confirmation; POST requires CSRF and a separate record/expiry-bound HMAC. Native review forms now save/display the real comment, lock review/course context, resolve actual ownership inside writes and stop the actual reminder only after a real review. Accordion controls are named and polling pauses during editing.

Existing milestone definitions now use recorded completions, distinct lessons, ended sessions and actual final percentage aggregates. Persisted owned badges/achievements supply private notices/history; forged/foreign awards are refused. Account locks serialize award creation and source/notice rollback. Milestones add no extra currency or credentials. The notification and preference implementation preserves official marks, original result history, existing rewards, completions and issued/revoked credential records.

### Automated, build and runtime evidence

- Final full local `php artisan test`: **430 passed / 2,078 assertions / 106.71 seconds**, guarded bootkode_test. **28 new learning-delivery cases** cover atomic marks/notices/receipts/awards, partial versus final grading, reconsideration/correction replay and ownership, current reviewer/owner state, source cancellation, CBT timing/enrollment/visibility/attempt and takeable-question constraints, forged notification-host rejection, course-review frequency/completion/statistics, expiring record-bound confirmation and opt-out, actual native review writes, persisted achievement ownership, real automatic results/milestones and current queued reminder preferences. Existing financial, credential, Q&A, private-file and other regression suites remain enabled.
- Earlier full checkpoints passed **427/2,063**, **428/2,069** and **429/2,071**. Added cases verify superseded review email/current minimal preference, forged notification-host rejection and CBT question/pass-mark eligibility including queued cancellation. Final focused learning checks passed **28 cases / 149 assertions / 47.76 seconds**. A prior learning/gamification selection passed **39 cases / 215 assertions / 113.72 seconds**.
- `npm ci --ignore-scripts` succeeded and final `npm run build` passed in **15.40 seconds**. Active output remains app CSS **216.94 KB**, public JS **0.92 KB**, notifications JS **1.31 KB**, dashboard CSS **17.91 KB**, dashboard JS **419.48 KB**. Active hashes match the previous committed assets, so no generated asset update is needed; older tracked hashes removed by Vite's clean build were retained. The existing PostCSS `from` warning remains.
- Syntax checks passed for **29 changed/new PHP source/test/config files and seven Blade files**. The initial comprehensive application/config/route/migration/test PHP scan also passed. Composer strict validation/platform checks, Blade compilation, route cache/clear, workflow YAML parsing and `git diff --check` passed. Runtime route inventory is **289**.
- Actual working homepage, Vite client and dashboard entry return **HTTP 200**. The owned QA listener on 8017 was stopped. The normal Vite process was temporarily paused under measured memory pressure and restored; Laravel 8000 was restored after confirming its listener was absent. A second existing development process subsequently wrote a correctly bracketed IPv6 loopback URL to public/hot; its actual client/dashboard entries also return HTTP 200. Both existing development processes were preserved. Only laravel.log remains in storage/logs; private captures stay under storage/app.

### Native browser acceptance

Accepted Chrome evidence contains **65 passing checks: 48 responsive samples at 390/768/1024/1440px and 17 workflow checks**. Actual native forms persist preferences, finalize a written mark at **5/10 / 50%**, request reconsideration, retain an upheld decision and publish a correction to **6/10 / 60%**. The learner sees the corrected mark/history and private feedback without the private marking guidance/reference. The reminder opens the owned active CBT interface; its native answer/submission records **10/10 / 100%**, not an expired or fabricated result.

Rewards history correctly combines the two final percentages into an **80%** average. The isolated learner has exactly three records: First Steps, Good Student and High Achiever. The initial harness incorrectly expected a perfect-average milestone from the separate 100% attempt; that failed expectation is excluded and corrected by checking the actual two-result aggregate. Another member cannot read that private milestone history. Nine durable learning receipts are retained, with eight remaining PortalEvent notices after the opened CBT notice is removed; native notices use unavailable email state under the array mailer. The separate pre-existing CourseReviewNotification emitted during the real course review is not a PortalEvent transport-state record and is excluded from that assertion.

Signed unsubscribe GET is read-only, an unconfirmed POST receives **419**, and the actual native CSRF confirmation updates only the original reminder. The real course-review form displays the retained comment and completes its reminder. All responsive samples have one primary heading and no document overflow/error page. Actual 390/1440 screenshots were inspected for review dialogs, corrected results, milestone history and public confirmation. Visible borders/focus rings extend the existing review textareas. Inspection also found duplicate shell/component welcome feedback in rewards; the empty local-feedback block is now omitted and the existing action-feedback regression selection remains passing.

An initial harness was interrupted under memory pressure before recording accepted checks; subsequent runs used one authenticated context at a time. A radio click initially targeted the screen-reader-only input rather than its visible label. Follow-ups completed the same original attempt through the label, without deleting/replacing its history. A later transport-state check included the separate legacy course-review notification; the final check scopes actual PortalEvent records. Failed expectations are retained privately but excluded from browser-accepted.json. The final follow-up records zero unhandled JavaScript errors; it is not represented as a persisted whole-session JavaScript audit across all interrupted harnesses.

External origins and service workers were blocked in QA; some existing public icons/logo fallbacks did not load. This is targeted Chrome/light-theme/native-form acceptance, not all themes, assistive technology, every browser, load, offline packs or every legacy notification/editor interior. No new public achievement broadcast, push or SMS delivery is certified.

### Migration, preservation and historical inventory

The new receipt migration was verified in bootkode_test and bootkode_browser_test before working application. A **0600 private baseline/raw backup** protects users, original learning/course/attempt/credential/financial/reward records, preferences, notices and all original migration rows. Guarded application of only **2026_10_27_160000_create_learning_notification_receipts** succeeded in **268.66ms**. Working migrations are now **44**; CHECK TABLE returned OK and the new receipt table contains zero working rows. Selected existing rows have identical counts/SHA-256 fingerprints and all **43 original migration rows** are unchanged. No fresh/reset or test fixture was used against working records.

Known browser fixture users **55–57**, two isolated courses/sections/lessons/assessments/questions and all owned attempts, answers, awards, reward ledger/data, notices/receipts, reminders, course reviews/analytics, roles/activity and enrollment/progress links were removed only from bootkode_browser_test. Targeted checks return zero. Synthetic credentials, signed links, raw snapshots and screenshots remain ignored under storage/app/learning-notification-acceptance; they are not committed or uploaded to CI.

The read-only working inventory found **zero** known job-application résumé/feedback/support attachment references, **zero** files in the checked public résumé/feedback/support directories, **zero** submitted or active assessment sessions, **zero** unmatched submitted written answers and **zero** duplicate keyed quiz/lesson point-reward groups. Its report preserves the two active working accounts. No historical file move, reconciliation, anonymization or record deletion was needed for this snapshot. Other environments and other file families still require their own inventory; account archival remains an unimplemented product/retention workflow.

Working dry-run commands report zero eligible CBT/course-review reminders with no records changed. Both new delivery schedule flags remain false. Existing newsletter scheduling remains intact. No external email, payment, OAuth or other provider message was sent. Live default-queue mail/scheduler/worker acceptance, backup restoration, other legacy families, broader UI/accessibility/editor acceptance, unsupported billing/games/reward/path promises and human editorial/legal/publication decisions remain release work.

### Clean installation, CI and security gate

Real GitHub Actions runs first exposed an incomplete committed vendor installation: **5,908 generated dependency files**, plus generated bootstrap package/service manifests, were tracked despite ignore rules. Composer could trust their stale installed metadata and fail when Artisan needed a missing framework class. The first git-archive reproduction included those files and was not clean. Inspection of the exact locked upstream source confirmed the expected files; a temporary source preference did not address the tracked snapshot and was removed. Generated dependencies/manifests are now untracked with local copies retained. Normal locked dist installation, package discovery and the application CI job pass from a clean checkout. No vendor patch, dependency major migration or advisory-policy bypass is included.

Workflow actions are pinned to verified commit SHAs, repository permissions are read-only and checkout credentials are not retained. The application job uses PHP 8.4/Node 22 and a dedicated restricted MariaDB bootkode_test account, array mail/cache/session and disabled schedules. It runs lockfile installation, metadata/platform/syntax checks, build, guarded PHPUnit/JUnit, Blade and route-cache checks. The independent audit job runs both Composer/npm audits, preserves their reports and fails on actual findings. Initial installation errors were separated into named steps and safe package diagnostics to make failure review possible without suppressing it.

For exact final code commit **2895daad9425617c1d2d533cb844458baf0f620e**, GitHub run **40529190609** records **Tests and build: success** and **Dependency release gate: failure at Audit locked PHP packages**. See [the actual final code run](https://github.com/Dayoebe/bootkode/actions/runs/40529190609). Earlier feature checkpoint **957b2754** (run **40525582911**) and clean-installation checkpoint **809933d3** also passed the application job. The local 430-test count is local evidence; the public job status is not presented as downloaded remote JUnit contents.

The compatible parser 6.1.5 backport removes the two npm findings; current npm audit reports **zero vulnerabilities**. Composer still reports **six advisories across two packages**, five in laravel/framework (including critical) and one low firebase/php-jwt advisory. A policy-preserving update dry run cannot resolve them under Laravel 11 and the locked Socialite JWT requirement. No ignore/suppression, forced major update or security-policy change was made. A separately reviewed supported-framework/dependency migration remains required before release. Exact workflow/setup and upstream advisory links are in continuous-integration.md.

Implementation is committed as **957b2754**, with destination/CBT eligibility hardening in **2895daad**, on **feat/learning-notification-delivery**, following the independent CI/dependency hygiene commits. This branch is delivered for review; it is not merged, deployed or used to publish courses.

## Soft-skills and nontechnical course creation — 28 October 2026

Added these actual courses directly to bootkode_recovered using the existing authorised editor and CourseGenerationService:

| ID | Course | Category | Structure |
|---|---|---|---|
| 7 | Workplace Communication: Listen, Write and Speak Clearly | Soft Skills | 3 modules / 6 lessons / 3 quizzes / 1 capstone |
| 8 | Time Management: Plan a Realistic Week | Soft Skills | 3 modules / 6 lessons / 3 quizzes / 1 capstone |
| 9 | Teamwork and Collaboration: Build Trust and Handle Disagreement | Soft Skills | 3 modules / 6 lessons / 3 quizzes / 1 capstone |
| 10 | Customer Service Essentials: Understand, Respond and Follow Through | Customer Service | 3 modules / 6 lessons / 3 quizzes / 1 capstone |
| 11 | Critical Thinking and Practical Problem Solving | Soft Skills | 3 modules / 6 lessons / 3 quizzes / 1 capstone |

Approximately **10,330 words** of original teaching content cover the 30 lessons. Every lesson has its own goal, concept explanation, worked scenario, practice task and feedback. There are **60 MCQs** with four distinct options, one keyed answer and an explanation, plus **five 100-point manual-review capstone criteria**. Each module distributes correct answer positions across all four positions. Existing Question::isCorrectAnswer verifies every keyed and incorrect position; AssessmentSubmissionService validates project definitions and all assessment totals reconcile. No copied third-party curriculum body or fabricated achievement/result was added.

The identical payload was created successfully in the dedicated **bootkode_soft_skills_20261028_test** database using a synthetic QA author confined to that database before working insertion. Original working course/section/lesson/assessment/question rows, existing categories and learning/financial/certificate/source-run fingerprints were backed up privately and compared before commit. A read-only post-write verification confirms preservation, saved counts, all lesson teaching sections, draft exclusion from Course::publiclyAvailable(), disabled public quality endorsements and no browser-induced course saves. No working-database migration/reset was run. All new courses and lessons remain unpublished/unapproved drafts; current scan findings are unpublished lessons and missing human-review dates, with zero broken local materials.

Fifteen actual material files were created: five original SVG covers, five four-page PDF workbooks and five editable Markdown/text versions. PDF text was extracted to verify titles, activities and rubrics; a representative rendered page was inspected. The installed Dompdf renderer uses local text only with remote resources/PHP disabled. Independent checks confirm time-capacity arithmetic (225 planned-task minutes, 195 selected, 30 remaining, 30-minute gap for a new 60-minute request), the 20-minute meeting agenda, six-case shares (50/33.3/16.7 percent), and weighted-option totals (10/10 then 14/13). These are explicitly fictional teaching cases, not observed business/customer outcomes.

No application source, schema, dependency or frontend asset changed for this data-only operation. Existing software-suite/build evidence above remains historical; this batch uses dedicated test-database persistence, domain grading/definition checks, numerical checks, PDF extraction and actual browser verification. Private payload/backups/exports/evidence are in storage/app/soft-skills-20261027 (authoring began 27 October; final creation and verification 28 October). The local server had stopped across sessions; it was restarted on 127.0.0.1:8000. A cold page-load timeout was retried with an extended navigation timeout rather than changing application behaviour. Verification captures remain outside storage/logs.

Final authenticated Chrome evidence covers **all 30 saved lessons**, each with the intended goal/explanation/example/practice/feedback; **five inline final quiz/capstone panels**; and **15 material requests returning HTTP 200 with matching SHA-256 bytes**. Fresh builder loads at **390/768/1024/1440px** cover **20 course/width combinations**, each with one primary heading and no document overflow. The completed browser run reports no JavaScript errors, and representative desktop/mobile screenshots were inspected. The retained manifest has 71 check records. An interrupted run was resumed from recorded checks without recreating any courses. Existing narrow outline add-row controls retain their legacy panel-overlap limitation; this content-only batch does not certify every editor control/theme or learner submission path.

The final read-only check after browser completion passes: new course rows unchanged by inspection; old courses/categories/history/source runs unchanged; 30 valid draft lessons, 60 gradeable MCQs and five valid project definitions; totals and discovery exclusion correct. Changed private PHP scripts pass syntax checks and the documentation diff passes whitespace checks. Only laravel.log remains in storage/logs.


## Course editorial audit — 28 October 2026

The [course audit](course-content-audit-20261028.md) records the reviewed 10 courses / 81 lessons, 15,820 passing algorithm checks, three verified PDF workbooks and 3 passing offline-notice tests. Initial full-suite result was 432 passed / 1 failed during a concurrent Vite build; repeat verification and live cleanup are pending MariaDB recovery. No saved-course or browser acceptance claim is made before successful application.

Database follow-up: all 6,143 regular files were preserved in a separate physical copy. Recovery modes 1–6 on an isolated copy failed at system-space page 0. Course edits remain prepared and unapplied; see the linked audit for preservation paths and recovery limits.

## Personalised learning onboarding — 2 November 2026

Implemented Phase 0 and Phase 1a from the [ecosystem ledger](learning-ecosystem/implementation.md): one private, optional, editable learning profile on the existing table, guided account-to-profile entry, dashboard/coach/menu links, strict PHP validation and self-report/evidence separation. The entire transformation is not complete.

Evidence:

- Baseline: **433 tests passed / 2,087 assertions**. Implementation suite: **444 passed / 2,180 assertions**, 115.38 seconds. Final focused check after readable validation labels: **16 passed / 107 assertions**. Existing tests were retained; the registration redirect expectation was deliberately changed to the verified profile route.
- All runs used independent MariaDB at port 3312 and explicit `_test` schemas. The new migration passed forward/rollback/reapply preservation checks on a synthetic legacy profile. Every original value remained unchanged; the six new columns were null after the initial forward migration. No working-data migration, reset, seed or editorial updater was run.
- `npm run build` passed (12.98 seconds; existing PostCSS missing-`from` warning). `php artisan view:cache`, named route inspection, syntax checks for all 11 changed/new PHP files, browser-script syntax, focused Pint and `git diff --check` passed.
- Authenticated Chrome: **24 responsive states passed** at **390 / 768 / 1024 / 1440px**. Each width checked interests, starting point, validation, goal/preferences, save confirmation and student dashboard. Search retained category selections; Back retained inputs; saved values reloaded; step/save headings received focus; field errors were associated and visible; each state retained one visible h1 and no document horizontal overflow. No uncaught JavaScript or local HTTP 5xx errors were recorded.
- Screenshots were captured for all states and representative mobile/desktop form screens were visually inspected. Runner: `tests/Browser/learning-profile.mjs`; local evidence: `/tmp/bootkode-ecosystem-browser/evidence/results.json` and sibling screenshots. External fonts/analytics/MathJax and service-worker behavior were excluded from this targeted run; the temporary router selected production assets independently of the developer Vite runtime. An earlier partial run lost its temporary server at the final dashboard check; the complete rerun above passed.

Limits/release gates:

- A fresh read-only PDO connection to the configured working database `bootkode_restored_20261028` on port 3308 failed. Real-data restoration/verification and an affected-profile/schema backup must precede a normal forward migration. The October 28 pending editorial payload remains outside this slice.
- Current Composer audit reports **7 advisories across 3 packages**, including a critical Laravel report (two reports cover the email-rule issue). npm audit reports **4 vulnerable dependency entries: 1 high / 3 moderate**. No advisory was suppressed and no major dependency migration was introduced. Release is not cleared.
- No live Groq completion or new provider integration was tested by this form-only slice. Existing server-only Groq configuration is retained; no AI tokens/costs, credentials, marks, competence, course content, payment success or certificate claims were manufactured.
- Dedicated diagnostics, evidence-correct coach scoring, general catalogue matching/prerequisites/roadmaps, demand intelligence, learner-safe staged generation and the remaining design/QA phases are still open. Four-width targeted acceptance does not establish all-theme, screen-reader, production-data or full-product acceptance.

See [validation.md](learning-ecosystem/validation.md) for commands, isolated database names, setup, migration boundary and dependency report locations.

Delivery: audit commit `27c96668`, implementation `f4508c25`, verification/roadmap documentation `2e422a15`. Ordinary GitHub push failed for unavailable HTTPS authentication (`could not read Username for 'https://github.com'`). No deployment or remote delivery of the new implementation is claimed; the local branch retains the commits for an authenticated push.

## Career & Opportunity Intelligence — 2 November 2026

The first integrated career slice is implemented; the complete module remains open. It adds reviewed mandatory/preferred requirements, private evidence claims/admin review and current eligibility/application checks, the shared Career Centre/reviewer interfaces, published course options, consented configured-provider advice and draft extraction. Existing resumes, portfolios, mock interviews and mentorship are reused. External search no longer invents match scores/popularity or treats provider visits as applications, and credential-bearing logging/shared learner cache state is removed.

- **Final full suite: 476 passed / 2,304 assertions (143.97s).** The preceding core suite passed 474 / 2,295 and the career-focused run passed 39 / 155; the final suite adds source-summary privacy and approved/legacy-issued certificate compatibility coverage. Legacy private-upload/rollback fixtures now authenticate their actual owner; their behavioral assertions remain.
- **Chrome: 29 responsive states passed at 390/768/1024/1440px**, including a real saved internal application, reviewer changes, live eligibility recalculation on revisit, optional preferred gaps, source review, consented advisor response and original safe provider URLs. No uncaught JavaScript, local HTTP 5xx or document overflow was recorded. Screenshots/JSON: `/tmp/bootkode-career-browser-evidence`; runner: `tests/Browser/career-intelligence.mjs`.
- Final production build passed (6.41s, existing PostCSS warning); Blade compilation, named routes, changed-PHP/browser syntax, focused Pint and whitespace checks passed. External providers were explicitly stubbed for browser/HTTP tests; fonts/analytics/MathJax/service workers were outside targeted acceptance. The host's Vite dev server was temporarily stopped to relieve memory pressure for the completed browser run, then restarted.
- The additive career migration preserved all original vacancy/application values on an independent `_test` schema, passed empty rollback/reapply, and refused a destructive rollback once evidence existed. All synthetic database writes used separate MariaDB on port 3312. No working database migration, data replacement or environment-file edit was performed.

The working recovered database service remains unavailable on port 3308; restore/verify it and take affected-record backups before applying the branch's forward migrations. Live Groq/Adzuna, provider commercial licensing/account limits, broader theme/assistive-technology acceptance and the existing dependency release gate remain open. The current audit still reports 7 Composer advisories across 3 packages and 4 npm vulnerable entries (1 high/3 moderate). No security finding is suppressed and no release/deployment success is claimed.

See [the career ledger](learning-ecosystem/career-intelligence.md) for component/migration names, setup, exact boundaries and the unfinished pathway/demand, employer and counselling phases.

Git delivery: `6037e195`, `2987634f`, `342754d1` are the source delivery units on `feat/career-opportunity-intelligence`. An ordinary push failed for unavailable GitHub HTTPS authentication (`could not read Username`). Code and documentation remain local for a credentialed ordinary push; no deployment is claimed.

## Production preparation and app reliability — 2 November 2026

Completed coherent milestones on `fix/production-deployment-readiness`; the entire premium-app/career roadmap is not marked complete. Details: [production readiness](deployment/production-readiness.md), [deployment checklist](deployment/first-release-checklist.md), [backup/restore](deployment/backup-and-restoration.md), [app audit and delivery](app-experience-milestone.md).

### Database and recovery

The requested `sudo ./xampp start` ran. XAMPP initially reported MySQL started, then its InnoDB system tablespace failed checksum validation; the separate old BootKode datadir had the same page-0 failure. Neither original was deleted, overwritten with an empty schema or put through fresh/reset migration commands. A private physical copy was retained; current table files were imported into a new isolated MariaDB 10.4 instance and rebuilt into the existing configured schema. All **138 tables / 605 rows** matched the independent logical restore, with **237 foreign-key checks**. The two existing onboarding/career forward migrations passed on a restored `_test` copy before local application; **133 business-table original-field hashes** were preserved and all **46 migrations** are recorded. A later pair of independent restores of the migrated snapshot matched **139 tables / 607 rows**, every canonical row hash and CHECK TABLE.

The actual working database is the user-managed `bootkode-database.service`, loopback **3308**. Main application credentials were recreated with privileges scoped to the BootKode schema. The original XAMPP 3306 engine remains corrupt and is not the app connection. PHP/Artisan/public-route checks used the actual restored schema without private fixtures. Runtime directory world-write bits were removed, existing web/deploy identities received targeted ACLs, and private environment/backup files remain private. The original ACL/service state is retained outside the checkout.

Private recovery proof: `/home/olamilekan/.local/share/bootkode/recovery-20261102/` (working/restore/preservation JSON and SQL backup). Independent verifier/build/browser evidence: `/home/olamilekan/.local/share/bootkode/verification-20261102/`. An interrupted temporary `/tmp` verifier was replaced with a persistent private test service; failed connection-refused runs are not counted as passing code verification.

### Current automated and runtime results

- **509 tests passed / 2,454 assertions, 178.15 seconds** in the final full run. Dedicated MariaDB 10.11 schema `bootkode_production_test` on loopback 3312; array cache/session/mail and test queue isolation. This includes existing authentication/admin/owner access, financial verification/rollback/replay, file validation/private access, certificates and learning integrity plus the new production/background/offline coverage. Provider HTTP/mail tests use controlled failures/fakes, not live transactions or API success claims.
- The ordinary local **`php artisan test` also passed 509 / 2,454**, 492.38 seconds, on MariaDB 10.4 at port 3308 using the separate `bootkode_deployment_test` schema. Ignored private `.env.testing` now uses a dedicated test account restricted to that schema; an attempted harmless table creation in the working schema was denied. The original test environment file is backed up privately. This makes normal test execution independent of the temporary verifier service. No test fixture was inserted into the working schema.
- Final credential/DSN redaction follow-up: **11 / 45**, 22.78 seconds, including a non-HTTP Cloudinary DSN; all **37 changed PHP files** passed syntax checks.
- Earlier production baseline: **500 / 2,407**, 93.15 seconds. New offline focused coverage: **9 / 46**. Test runtime variation reflects workstation conditions; it is not an application-speed benchmark.
- Locked `npm ci --ignore-scripts` and production Vite builds pass. Compatible Symfony Mime 7.4.22 and NPM transitive security fixes applied without a framework major upgrade or new application dependency. Existing PostCSS missing-`from` warning remains.
- Separate **clean Composer `--no-dev --prefer-dist --optimize-autoloader` install passed**, with package discovery and production-environment config/route/Blade cache commands in an isolated copy. It used a newly generated private test key and a dedicated `bootkode_release_check_test` database; no production host was deployed. With APP_ENV=production and APP_DEBUG=true, effective debug stayed false. Preflight correctly blocked the unconfigured runner and unsupported framework instead of claiming readiness.
- The actual bounded cron wrapper processed queued `CheckCourseMedia` work in the synthetic browser database with its 256 MiB PHP cap; the job saved a QA result and reported no failed jobs. No live provider work was run through the working database. Generation now also has unique dispatch plus staged/processing locks; repeated submission coverage asserts one queued job.
- Changed PHP syntax, JavaScript/shell syntax, focused Pint, Blade/route compilation, Composer metadata/platform checks and `git diff --check` pass. Production cache commands were isolated from the working environment. No destructive migration, application dependency, DNS/hosting purchase or production deployment was performed.
- Current dependency audit: **six Composer advisories across two packages**, including critical Laravel; **zero NPM advisories**. Release is blocked. The read-only preflight is not an advisory scanner, provider/backup monitor or proof of public-root/TLS configuration. CI security policy was not suppressed.
- A current-tree scan found no current configured secret literal or private `.env` tracked in the 1,108-file scan. It is not a full Git history/high-entropy scan and does not guarantee that historical logs/provider dashboards never held sensitive data. Production exception/logging tests verify redaction without fabricating an always-clean history.

### Browser, performance and limits

**38 authenticated responsive states** passed at **360 / 390 / 430 / 768 / 1024 / 1440 / 1920px**, with no uncaught page JavaScript errors or local HTTP 5xx. Real CSRF/session login, actual Livewire navigation/back history, online course access, both Trix editors after asset separation, bounded outline controls, queued media QA and offline library rendering were exercised in `bootkode_app_browser_test`. Actual service-worker navigation/read caching, offline completion, reconnection/backend persistence, lost acknowledgements, events written during a reply, session expiry and account switching passed. Logout cleanup was tested with Clear-Site-Data removed from the real response so the JavaScript fallback had to clear IndexedDB. Injected denial of offline metadata storage leaves the online course usable and reports an explicit failure. Screenshots were inspected, including the 390px reader and 1440px editor; the discovered outline overlap was corrected and bounded by an assertion.

The tracked dashboard entry fell **419,482 → 213,564 bytes (49.09%)**; equal-method gzip **124,513 → 72,450**. Trix JS/CSS are not requested on a non-editor learner dashboard. This is an asset-size improvement, not a claim that all page traffic or LCP fell by that percentage. The offline library summary/pagination test verifies that full lesson manifests are not loaded for the list.

Browser performance/query headers are local synthetic observations only; external analytics/fonts/MathJax were excluded and the dataset was small. Field LCP <=2.5s / INP <=200ms / CLS <=0.1, representative load/capacity, real Android/iOS install/lifecycle/eviction, all media variants, all themes/interiors and full screen-reader acceptance remain open. The QA score remains the existing editorial aggregate; unchecked links require manual review and do not become verified merely because a scan saved. Browser storage can be evicted or unavailable; online confirmation remains authoritative. No blanket offline video, payment, wallet, quiz submission or private HTML support is claimed.

### Release and continuation gates

Current engineering assessment **63/100, blocked**. Resolve supported Laravel/JWT dependencies, provider cron/pcntl/runtime limits, encrypted off-host database/files/key restoration, HTTPS/SMTP/payment/AI/vacancy staging acceptance, and representative load/device/accessibility acceptance. Keep large video outside the application host and build outside the 2 GiB serving account. No Redis, persistent worker, production deployment or GitHub delivery is assumed. The next app milestone covers larger dashboard/course query graphs, safe conditional chart loading and remaining learning journeys under slow/interrupted connections. Earlier career C2–C4 work stays open.

### Local delivery and service handoff

Source commits: `eee04b8a` (compatible security patches), `8556793b` (production workloads/configuration/runbooks), `6dd7ad74` (queue uniqueness/reservations), `efeb8241` (service-URL credential redaction), and `b381df7a` (app/offline milestone). An ordinary push of `fix/production-deployment-readiness` failed because GitHub HTTPS authentication was unavailable (`could not read Username`; terminal prompts disabled). These commits remain local; no remote delivery or deployment is claimed.

After verification, the temporary browser and MariaDB verifier services were stopped; their private evidence/data were retained. The working database service on 3308 and restored Vite development service on 5173 are active. The existing local application on 8000 returns HTTP 200 for `/`, `/login` and `/up`, and the Vite client returns 200. Working migration status records the two rehearsed forward migrations as ran. Root runtime directories are 770 and private `.env`/`.env.testing` are 600. Production assets are built and committed; `public/hot` remains an ignored local-development file and must not be shipped.

## Premium app milestone 2 — 3 November 2026

Baseline before changes: **509 tests / 2,455 assertions** in 160.41 seconds; Vite production build, Composer metadata/platform checks, both npm audits, all 46 working migrations and empty failed-job inspection passed. Composer still reports **six advisories across two packages**. The working MariaDB service is active on port 3308 with 139 tables; the restored snapshot has no learner enrollments/completions, so no production-data speed claim is made.

Focused implementation evidence:

- `StudentDashboardPerformanceTest`: **4 passed / 16 assertions**. Six courses with four published lessons and one completion each render through exactly six queries; progress is 1/4 and the second lesson is next. The profile omits the built chart asset while the student dashboard requests it. Rendering creates no gamification row. Injected failure of the system-status query leaves the primary learner workspace available with an explicit retry state. A three-day streak uses one query.
- Existing dashboard résumé regression: **1 passed / 3 assertions**. Existing dashboard navigation: **5 passed / 76 assertions**.
- Production build: shared dashboard JavaScript **213,564 → 5,312 bytes** (72,294 → 1,748 gzip-9). The route chart entry is 210,009 bytes / 71,384 gzip-9. Nineteen chart views request it through Livewire assets. Chart-route total JavaScript is not claimed to be 97.51% faster; the saving applies to non-chart authenticated routes.
- Final full suite: **513 passed / 2,471 assertions**, 119.78 seconds, on the explicit `bootkode_deployment_test` schema. Production build, Blade compilation, route cache build/clear, changed-PHP syntax, focused Pint and `git diff --check` pass. Composer metadata/platform checks pass; both npm audits report zero advisories. The existing Vite PostCSS missing-`from` warning remains.
- Authenticated Chrome: **32 responsive states passed** at **360 / 390 / 430 / 768 / 1024 / 1440 / 1920px**, including dashboard/history/course at every width, offline completion/reconnect at 390px, retry/account/logout/storage boundaries, editors at 390/1440px, queued media QA and offline library. There were no uncaught JavaScript errors, local HTTP 5xx responses or horizontal overflow, and every captured page retained one visible primary heading. Representative 390px and 1440px dashboard screenshots were inspected. Evidence: `/home/olamilekan/.local/share/bootkode/verification-20261103-m2-final2/`.
- Synthetic dashboard headers recorded 46 queries and 91.82–117.55 ms across the seven primary widths (the isolated other-account state used 40 queries). This is one synthetic enrollment on loopback, not a production throughput claim. Local LCP/CLS readings are diagnostic only: some 1024px-and-wider states exceeded CLS 0.1, so field Core Web Vitals/layout-stability acceptance remains open. The harness excluded external analytics/fonts/MathJax and did not measure INP.

One invalid multi-file test command left two PHPUnit processes racing `RefreshDatabase` on the same dedicated `bootkode_deployment_test` schema. It produced 25 setup failures and zero assertions. Both processes were stopped, only that `_test` schema was rebuilt through all 46 migrations, and subsequent single-process focused tests passed. The working database was not targeted and this setup incident is excluded from application regression counts.

Remaining gates: throttled end-to-end learner journeys, representative course-graph timing, the observed layout-shift investigation, physical-device PWA, field LCP/INP/CLS, assistive technology/themes and dependency/provider/payment release acceptance. Composer still reports six advisories across Laravel and `firebase/php-jwt`, including a critical Laravel advisory; no finding is suppressed and release is blocked pending a separately reviewed supported-major migration. See [milestone 2](app-experience-milestone-2.md).

Local delivery commits: `28c2b7fe` (implementation/tests/build) and `9fab76a6` (documentation/evidence) on `feat/premium-app-experience-milestone-2`. An ordinary push failed because GitHub HTTPS credentials are unavailable (`could not read Username`); the branch remains local and no deployment is claimed.

## Premium app completion — 3 November 2026

The supported dependency migration is locked at Laravel 12.70.2, Socialite 5.31.0 and `firebase/php-jwt` 7.2.1 with Livewire 3.8.11. `composer validate --strict`, platform checks and `composer audit --locked` pass; both npm audits report zero advisories. No advisory ignore, audit-policy change or forced unrelated major update was used.

Application evidence:

- Final complete suite: **521 tests / 2,519 assertions**, 134.85 seconds, against the explicitly guarded `_test` database. New coverage includes bounded dense assessment graphs, owned independent notes/bookmarks, atomic completion/certificate replay and numbering, consent-aware analytics and PWA install/cache/update contracts.
- Dense workspace comparison: a small course and an 8-section/40-lesson/12-assessment course stay within the bounded query guard. This is a graph-scaling regression, not a production latency/capacity benchmark.
- Complete 390px learner journey: note and bookmark persist independently; an assessment answer survives reload, submits and passes; the next lesson opens; final completion persists; and a certificate is visible. Evidence: `/home/olamilekan/.local/share/bootkode/verification-20261103-completion/`.
- Final authenticated Chrome matrix: **32 responsive states** pass at 360/390/430/768/1024/1440/1920px, including dashboard/history/course, offline completion/reconnect, lost acknowledgement, account/logout/storage boundaries, both editors, queued media and offline library. No uncaught JavaScript error or local HTTP 5xx is recorded. Maximum local CLS is **0.0544**, below the harness's 0.1 gate; maximum diagnostic local LCP is **1,152 ms**. Evidence: `/home/olamilekan/.local/share/bootkode/verification-20261103-completion-final-responsive/`.
- Accessibility sampling at 390px and 1440px finds no duplicate IDs, unnamed buttons, unlabeled fields or tested controls below 44px. Skip-link focus is visible, reduced-motion transition duration is zero and sampled primary/secondary/accent/action text in light/dark/sepia/ocean/forest is at least 4.5:1.
- MathJax is absent from the shared authenticated shell and requested by CBT. Marketing tags are absent by default and render only with saved collection plus marketing consent. The PWA uses one install/update controller and a versioned cache; private course HTML remains outside implicit navigation caching.

The focused dashboard test initially expected the production chart filename while an independently started Vite development server had created `public/hot`. The route behavior was correct in the real browser; the guard now accepts the Vite source URL in hot mode and the manifest hash in production mode. Livewire state is explicitly flushed between the two simulated route requests. The user-started Vite process was not stopped.

External acceptance remains: physical Android/iOS install/update/eviction, field LCP/INP/CLS and representative load; target-host cron/pcntl/TLS/proxy/storage; encrypted off-host database/files/APP_KEY restore; live SMTP, Paystack, OAuth, AI, vacancy and media providers; and a remote CI run. These prevent a production-ready claim even though the repository-controlled premium-app work and local dependency gate are complete. See [premium app completion](app-experience-completion.md) and [production readiness](deployment/production-readiness.md).

Local delivery commits are `b8db8d59`, `b776235e` and `6de12be1` on `feat/premium-app-completion`. The ordinary `git push -u origin feat/premium-app-completion` failed because GitHub HTTPS credentials are unavailable (`could not read Username`). The branch remains local; no remote CI or deployment is claimed.

## Learner project portfolio and showcase — 4 November 2026

Database safety: `.env.testing` targets `bootkode_deployment_test` on the isolated test connection, and `Tests\TestCase` refuses non-SQLite database names that do not end in `_test` or `_testing`. `RefreshDatabase` exercised the additive portfolio migration only on that test schema. No migration, fixture or record change was run against the recovered working database.

Verification evidence:

- Final focused suite: `php artisan test tests/Feature/PortfolioShowcaseTest.php --colors=never` — **7 passed / 38 assertions**, 32.50 seconds. Coverage includes private-default create, owned update/delete/reorder, all project-ID action boundaries, forged bulk selection, HTTP(S)-only link validation, escaped learner/project text, public/private project filtering, account profile privacy and verified-student access.
- Portfolio plus dashboard navigation regression: **12 passed / 107 assertions**, 39.12 seconds. This retained role-aware dashboard shortcuts, primary-role precedence, learner navigation boundaries and verification redirects.
- `npm run build` passed with Vite 7.3.7 in 6.45 seconds. The portfolio Blade utilities produced the new tracked app CSS hash; the existing PostCSS missing-`from` warning remains.
- All eight changed PHP entry points passed `php -l`; `php artisan view:cache`, focused route inventory for `portfolio.show`/`portfolio.public`, and `git diff --check` passed.
- Isolated headless Chrome acceptance passed the authenticated manager and public showcase at **390/768/1024/1440px**. All eight states retained one visible primary heading, no horizontal overflow, no unnamed or sub-44px feature controls, no browser exceptions and no local HTTP 5xx. The manager opened its create form and rendered both owned fixtures; the public showcase rendered only the explicitly published fixture. The 390px and 1440px screenshots for both surfaces were visually inspected. Evidence is retained privately at `/home/olamilekan/.local/share/bootkode/verification-20261104-portfolio/`; the test-only user/projects/session were removed afterward.

Limits: the complete application test suite was not rerun, and the browser pass did not perform a keyboard-only or screen-reader session. The forward migration still requires the normal backed-up deployment rehearsal/application, and no commit, push or deployment was performed.

## Dashboard shell refresh — 4 November 2026

Scope: shared authenticated sidebar, header, theme selector and mobile bottom-navigation presentation only. `DashboardNavigationTest` passes **5 tests / 82 assertions** against `bootkode_deployment_test`; the focused navbar escaping regression passes **1 test / 3 assertions**. Blade caching, the changed PHP syntax check and `git diff --check` pass. The production Vite build passes in **8.66 seconds** with application CSS **224.40 KB**; the existing nonfatal PostCSS `from` warning remains.

Authenticated Chrome checks pass at **390/768/1024/1440px** using only the dedicated `_test` database. All four samples have one visible primary heading, exact viewport/content widths, no horizontal overflow, no unnamed shell buttons, no visible shell control below the 44px target, and no recorded page/server error. At 390/768px the drawer moves focus to Close, reports an unmatched navigation search and returns focus to its opener after Escape. At 1024/1440px the persisted sidebar collapses to the 84px token and expands again. Screenshots and machine-readable results are stored outside the repository under `/home/olamilekan/.local/share/bootkode/verification-20261104-dashboard-shell/`.

Page interiors, provider integrations, payment/enrollment behavior, all theme variants and full screen-reader/assistive-technology acceptance are outside this phase and remain unchanged or unverified.

## Role dashboard homepages — 4 November 2026

The focused dashboard suite passed **20 tests / 183 assertions** in 28.02 seconds against the explicitly configured `bootkode_deployment_test` database. This covers all seven role routes and shared homepage hero/chart surfaces, one page-owned h1, mentor relationship scoping, foreign instructor course filters, allow-listed public filter state, Livewire role revocation, honest unavailable signals, the existing dashboard navigation/workspace regressions and learner query/failure isolation.

`npm run build` passed with Vite 7.3.7 in 5.71 seconds. The tracked application CSS is 229.55 KB and route-scoped charts remain 210.01 KB; the existing nonfatal PostCSS missing-`from` warning remains. All eight changed PHP/test entry points passed `php -l`; `php artisan view:cache` and `git diff --check` passed.

Authenticated headless Chrome covered the learner, instructor, mentor, content-editor, affiliate-ambassador, academy-admin and super-admin homepages at **390/768/1024/1440px**: **28/28 states passed** with HTTP 200, one visible primary heading, no horizontal overflow, no unnamed or sub-44px homepage controls, no browser exceptions or local HTTP 5xx, and at least one rendered chart or labelled empty-chart state per role. The zero-data learner/instructor/mentor/editor/affiliate fixtures correctly showed empty chart states; the academy/super-admin fixture rendered recorded user-growth data and an honest empty revenue/completion state. Representative mobile/desktop screenshots were visually inspected. Evidence is retained privately at `/home/olamilekan/.local/share/bootkode/verification-20261104-dashboard-home/`.

The fixture used only the dedicated test database and was removed after the browser run. The complete application suite, all theme variants, keyboard-only/screen-reader sessions, populated chart datasets for every role, live analytics providers and production field performance remain unverified in this phase.

## Dashboard brand and theme alignment — 4 November 2026

The sidebar and role-homepage hero now share one semantic chrome palette. Light mode resolves to the public app's exact navy/mint pair (`rgb(7 21 45)` / `rgb(143 227 136)`); dark, sepia, ocean and forest each override the same background, surface, border, text, muted and accent variables together. The focused homepage/navigation suite passed **10 tests / 147 assertions** against `bootkode_deployment_test`, including a source-level regression contract for the shared palette. The changed PHP test passed `php -l`; `npm run build` passed with Vite 7.3.7 and the existing nonfatal PostCSS missing-`from` warning.

An authenticated 1440px Chrome pass covered all five themes using a synthetic super-admin in the dedicated test database. In every theme the computed sidebar and hero backgrounds matched exactly, title and accent contrast exceeded 4.5:1, the page retained one h1, and content width equalled viewport width. Light, ocean and forest screenshots were visually inspected; all five screenshots and computed results are retained privately under `/home/olamilekan/.local/share/bootkode/verification-20261104-dashboard-theme/`. The synthetic user was removed after the run. This targeted pass does not replace the earlier multi-width role matrix or certify every legacy interior under every theme.

Follow-up correction: the separate dark chrome colours were removed after review showed they kept the sidebar and hero dark in light mode. Both surfaces now directly alias the active theme's `bg-secondary`, `bg-tertiary`, border, text and accent variables. The replacement browser evidence and focused checks below supersede the colour results in the preceding paragraph.

The replacement authenticated pass verified light, dark, sepia, ocean and forest at 1440px after colour transitions settled, plus light mode at 390px. For every theme the body resolved to `bg-primary`, while the sidebar, header, hero, reporting toolbar and representative homepage cards all resolved to the same `bg-secondary`; their text and accents matched the active theme variables. Light mode rendered all five shared surfaces as `rgb(255 255 255)` at both checked widths. All states retained one h1 and exact viewport/content widths. Title and accent contrast remained above 4.5:1. Light desktop/mobile and settled dark screenshots were visually inspected. Replacement evidence is retained privately under `/home/olamilekan/.local/share/bootkode/verification-20261104-dashboard-theme-total/`.

## Dashboard homepage content expansion — 5 November 2026

All seven role homepages now render a shared, role-specific workspace guide with four to six existing named-route destinations and a three-step factual workflow. The focused dashboard regression suite passed **21 tests / 229 assertions** against `bootkode_deployment_test`, including each role marker, a representative role route, minimum work-area coverage, the shared hero/chart contract, ownership/filter guards, honest unavailable states and the existing navigation/performance regressions.

`npm run build` passed with Vite 7.3.7 in 14.09 seconds; application CSS is 233.44 KB and the existing nonfatal PostCSS missing-`from` warning remains. The changed PHP test passed `php -l`; `php artisan view:cache` and `git diff --check` passed.

Authenticated Chrome verified the six-item super-admin guide at **390/768/1024/1440px**. It resolved to one, two, two and three card columns respectively; the workflow resolved to three columns at 1440px and one below it. Every state retained one h1, exact viewport width, no horizontal overflow, six named 44px-or-taller guide links, three workflow steps, no browser exception and no local HTTP 5xx. Light guide/card surfaces matched `bg-secondary`/`bg-primary`; a separate dark check matched the corresponding dark tokens. Light mobile/desktop and dark desktop captures were visually inspected. Evidence is retained privately under `/home/olamilekan/.local/share/bootkode/verification-20261105-dashboard-content/`; the synthetic `_test` user and local session were removed afterward.

The complete application suite, keyboard-only/screen-reader acceptance, all seven roles in a new browser matrix and production field performance were not rerun for this content-only continuation. The earlier seven-role/four-width browser matrix remains the broader route evidence.

## Dashboard briefing expansion — 5 November 2026

Each of the seven role homepages now adds four role-specific data-source explanations, a four-item practical checklist and three existing supporting resources inside the shared workspace guide. The focused dashboard regression suite passed **21 tests / 271 assertions** against `bootkode_deployment_test` in 385.56 seconds. The role-route contract verifies every briefing marker, all four explanation cards, all four checklist items, all three resource links and a representative resource route for every role, alongside the existing authorization, factual-signal, navigation and learner-performance regressions.

`npm run build` passed with Vite 7.3.7 in 12.79 seconds; application CSS is 236.06 KB and the existing nonfatal PostCSS missing-`from` warning remains. The changed PHP test passed `php -l`; `php artisan view:cache` and `git diff --check` passed.

Authenticated Chrome verified the super-admin briefing at **390/768/1024/1440px**. Every width rendered four source-labelled explanation cards, four checklist items and three named 44px-or-taller resource links. The briefing and support areas moved from one column at 390px to two columns from 768px, while retaining one h1, exact viewport width and no horizontal overflow. No browser exception or local HTTP 5xx was recorded. Light mobile/desktop briefing and support captures were visually inspected; a separate dark-mode computation matched `bg-secondary` and `bg-tertiary`. Evidence is retained privately under `/home/olamilekan/.local/share/bootkode/verification-20261105-dashboard-briefing/`; the synthetic `_test` user and browser session were removed afterward.

The complete application suite, a repeated seven-role browser matrix, keyboard-only/screen-reader acceptance and production field performance remain outside this focused increment.

## GitHub verification trigger correction — 5 November 2026

The three latest feature-branch workflow runs (`41985065562`, `41986586619`, `41989434887`) were inspected through GitHub's current Actions API. In all three runs, **Tests and build passed**; the workflow failed only at **Dependency release gate → Audit locked PHP packages**. A current local `composer audit --locked --format=json` confirms seven newly reported Symfony advisories across `http-foundation`, `http-kernel`, `routing` and `yaml`. The regression tests were therefore not removed and the dependency audit was not ignored or converted to a passing result.

`Verify BootKode` now runs automatically for pushes to `main` and pull requests targeting `main`, and remains manually runnable through `workflow_dispatch`. Feature-branch pushes no longer start the release workflow or generate repeat failure mail while work is still in progress. The Composer advisory gate remains mandatory before merge/release; this trigger change does not claim that the advisories are resolved. `git diff --check` and workflow-file inspection passed locally. The branch push itself is intentionally not expected to create a GitHub Actions run under the corrected trigger.

## Dashboard visual depth — 5 November 2026

The final focused dashboard suite passed **22 tests / 316 assertions** in 57.94 seconds against the explicitly configured `bootkode_deployment_test` database. It covers all seven role homepages, the modern hero/live-strip/metric-grid contracts, Lagos-time and browser-network behavior, absence of dashboard keyframe animation, authorization and relationship scoping, filter rejection, honest unavailable states, shared navigation/workspace behavior and learner query/failure isolation. The changed PHP test passed `php -l`.

`npm run build` passed with Vite 7.3.7 in 14.81 seconds. Application CSS is 243.74 KB and the authenticated dashboard entry is 6.17 KB; the existing nonfatal PostCSS missing-`from` warning remains. Blade compilation and `git diff --check` pass.

Authenticated Chrome verified the super-admin homepage at **390/768/1024/1440px** in light mode and at 1440px in **light, dark, sepia, ocean and forest**. Every responsive state retained one h1, exact viewport width, no horizontal overflow, no sub-44px homepage control, four distinct metric-card tones, three distinct work-area tones, a client-initialized Lagos-time/browser-status strip and no browser exception or local HTTP 5xx. Across all themes, hero and live-strip backgrounds matched `bg-secondary` and `bg-tertiary`; sampled hero and priority-panel contrast exceeded 4.5:1. Light mobile/desktop and dark desktop captures were visually inspected. Evidence is retained privately at `/home/olamilekan/.local/share/bootkode/verification-20261105-dashboard-visual-depth/`; the synthetic `_test` user and local server were removed afterward.

This increment does not claim a new seven-role browser matrix, keyboard-only/screen-reader certification, physical-device acceptance or production field performance. The route-level test covers all seven role templates, while the authenticated visual pass uses one authorized super-admin surface to verify the shared presentation system.

## Dashboard profile account centre — 9 November 2026

The final focused profile suite passed **13 tests / 80 assertions** against the explicitly configured `bootkode_deployment_test` database. Coverage includes the modern view and edit-route contracts, owned profile updates and deletion, unique email and current-password validation, rejected visibility values, retention of guarded learning history, and a forged public Livewire user property that cannot redirect a mutation to another account. Source contracts also verify the four view panels, three edit panels, unique local Alpine state, arrow/Home keyboard navigation, real password/session forms, and removal of the old Vue directives, fake two-factor action and global cache action.

`npm run build` passed with Vite 7.3.7 in 8.72 seconds; application CSS is 258.18 KB and the authenticated dashboard entry remains 6.17 KB. The existing nonfatal PostCSS missing-`from` warning remains. Blade compilation and changed-PHP syntax checks passed during implementation; final repository checks are recorded in the delivery handoff.

Authenticated Chrome verified view mode at **390/768/1024/1440px**, edit mode at 1440px and **light, dark, sepia, ocean and forest** at 1440px. Every responsive state retained one h1, exact document width, four view tabs with one visible panel, four factual snapshot cards, no duplicate IDs, no Vue directives, no sub-44px visible profile control, and no browser exception or local HTTP 5xx. The edit workspace exposed three labelled panels and 20 labels. The password dialog received focus, dismissed with Escape and returned focus. Global sidebar controls remained interactive after direct and Livewire navigation at mobile and desktop widths. Sampled hero/completeness contrast exceeded 4.5:1 in every theme, and reduced motion resolved profile transitions to 0 seconds.

A separate clean-viewport geometry check confirmed zero overlap: at 1440px the sidebar occupied 0–280px, the header and main started at 280px, and the hero began below the 73px header; at 390px the sidebar was fully off-canvas, the main began below the header and horizontal overflow was zero. Clean light view/edit captures were visually inspected. Evidence is retained privately under `/home/olamilekan/.local/share/bootkode/verification-20261109-profile-redesign/`.

This focused increment does not certify a full application suite, screen-reader session, physical device, destructive account actions in the browser, external Cloudinary upload or production load. No migration or working-database mutation was used for verification; the synthetic account existed only in the dedicated `_test` database and was removed after the final run.

## Enterprise hardening — 17–24 November 2026

Focused tests passed **15 tests / 133 assertions** on the dedicated test database. Coverage includes the complete publishing ability map, denial across blog/page/content/newsletter administration routes, direct denial for every protected component, exact content-editor HTTP scope, role revocation between Livewire requests, authenticated and role-scoped image upload, persisted-only page analytics, unscored interview completion, cross-account completion rejection and active Laravel 12 schedule registration. The uncontended complete suite passed **547 tests / 2,887 assertions** in **115.17 seconds**. An earlier complete run encountered a competing test-database reset; its eight migration-bootstrap failures all passed in an isolated **14-test / 66-assertion** rerun before the clean complete rerun.

`php artisan schedule:list` lists newsletter, gamification reset, review analytics, withdrawal processing, job alerts, CBT reminders and review reminders from `routes/console.php`. Listing proves registration, not host cron execution; withdrawal processing is wired but disabled by default. Composer updated Laravel to **12.73.0** and resolves compatible Symfony 7.4 releases against an explicit PHP **8.2.12** platform. `composer validate --strict`, PHP 8.2 `composer check-platform-reqs`, the unsuppressed locked Composer audit and `npm audit --audit-level=moderate` all pass with **zero advisories**.

The production asset build, Blade compilation, changed-PHP syntax and diff checks pass. Targeted Chrome review at 390, 768, 1024 and 1440px found one primary heading, no document-width overflow and no local page/JavaScript error on the page-analytics and interview-results surfaces; a learner request to blog administration returned 403. The browser showed the explicit analytics and assessment unavailable states instead of invented visitors, revenue, Core Web Vitals or interview scores. This is representative layout evidence, not exhaustive accessibility or browser certification.

Live provider delivery, host scheduler execution, automated withdrawal acceptance, production traffic analytics and human interview assessment remain separate operational capabilities and are not claimed by this implementation.

## Context-aware AI form assistance — 25 November 2026

The restored PHPUnit 11 harness refuses non-SQLite databases whose names do not end in `_test` or `_testing`. The complete current suite passed **9 tests / 31 assertions** on `bootkode_deployment_test` with PHP 8.4.28. Coverage includes bounded contextual prompts, strict structured response requests, HTML/executable-block removal, list normalization, separate daily quota enforcement, safe provider failures, disabled configuration, usage metadata, persistent course/blog authorization, preservation and replacement confirmation, category mapping, unchanged publication state, and rich-text synchronization dispatch. Provider calls are faked; this does not establish configured-provider acceptance.

`npm run build` passed with Vite 7.3.7 in 6.16 seconds; application CSS was 256.42 KB and the dashboard entry was 6.49 KB. The existing nonfatal PostCSS missing-`from` warning remains. `php artisan view:cache`, changed-PHP syntax checks and `git diff --check` passed. `composer validate --strict`, the unsuppressed locked Composer audit and `npm audit --audit-level=moderate` passed with zero advisories. Composer itself emitted its PHP 8.6 `spl_object_hash` deprecation when invoked by the system PHP; application tests and Laravel checks used PHP 8.4.

Authenticated headless Chrome used a synthetic super-administrator only in `bootkode_deployment_test`. The course AI review dialog was opened at **390/768/1024/1440px**. Every width retained exact viewport bounds, no document overflow, a visible unavailable-provider state, Escape dismissal and focus return to the invoking control. The course page and 390/1440 dialog captures were visually inspected. At 1440px, blog authoring rendered its complete-article control and the existing Trix content editor with the AI synchronization marker. No provider request or working-database write was used; the synthetic account and temporary test server were removed afterward. Screenshots are retained locally under `storage/app/ai-assist-*.png`.

The configured live provider, generated-preview/apply interaction with a real paid response, all five themes, screen-reader output, physical mobile devices and production rate/account limits remain separate acceptance gates. Newsletter HTML assistance remains deferred until a sanitized template boundary exists.

## Course learning workspace — 26 November 2026

The complete current suite passed **15 tests / 63 assertions** in **33.16 seconds** on `bootkode_deployment_test`. The three new workspace tests cover enrolled rendering, unenrolled denial and cross-account isolation of private notes/bookmarks; the existing AI authoring tests remained green. Changed PHP syntax, Blade compilation and `git diff --check` pass. `npm run build` passed with Vite 7.3.7 in **5.94 seconds**; application CSS is **262.01 KB** and the existing nonfatal PostCSS missing-`from` warning remains.

Authenticated Chrome passed at **390/768/1024/1440px** using a temporary enrolled account and four-lesson course only in the dedicated `_test` database. Every width had one visible lesson h1, exact document/viewport width, the dedicated learning shell, no visible control below 44px, rendered long-form content, code, image and responsive table, and no browser exception or local HTTP 5xx. At 390/768px the course drawer moved focus to Close, dismissed with Escape and returned focus to Map. At 1024/1440px curriculum collapse/expand worked. The 1440px pass saved a private note, copied the code text through the Clipboard API, advanced to the next lesson with the `lesson` query updated and heading focused, then returned to the previous lesson. Mobile and desktop viewport/full-page screenshots were visually inspected under `/tmp/bootkode-learning-browser-screenshots` before fixture cleanup.

The temporary account, instructor, course records and local server are removed after verification; the temporary browser package and fixture scripts were moved to trash. `npm audit --audit-level=moderate` reports zero vulnerabilities. The current locked Composer audit reports **5 advisories affecting 3 Symfony packages** (`http-kernel` 7.4.23, `mailer` 7.4.22 and `routing` 7.4.23), all requiring compatible patched releases. They are a release gate and were not suppressed or bypassed as part of this interface redesign. Physical devices, screen-reader output, live external media, assessment-provider acceptance, AI-provider acceptance and production field performance remain separate limits.

Lesson-selection follow-up on 27 November adds route-level coverage for choosing a second published lesson and for the honest zero-published-lesson state. The focused course suite passes **5 tests / 24 assertions**. Authenticated Chrome clicked the second course-map lesson at **390px and 1440px**, reached the canonical `?lesson=` URL, rendered the second lesson marker, and exposed that lesson as the current step with no browser exception or local HTTP 5xx. Both captures were visually inspected. The fixture existed only in `bootkode_deployment_test`.

Operational content correction on 27 November: the published and approved **Critical Thinking and Practical Problem Solving** course had six substantive lesson records (`79`–`84`) whose `published_at` values were all null, so the learner query correctly returned no lessons. The exact course and lesson attributes were first preserved in the private local backup `storage/app/private/operational-backups/2026-11-27-course-11-lessons-before-publication.json` (40,122 bytes; SHA-256 `2099a078694c0523f54bd79f33939df05cc47255d0fcfa99acc1b6da6dcd80bb`). A guarded transaction then published only those six records. A read-only post-change query confirms the course has exactly lesson IDs `79`–`84` and all six now resolve through the published scope. No other course or lesson was changed. This database verification is not a new authenticated browser pass.

PDF overlay correction on 27 November: the combined course-workspace and universal-viewer suites pass **16 tests / 78 assertions**, including the new lesson/course document overlay contract; the complete current suite passes **28 tests / 125 assertions**. Authenticated Chrome at **390px and 1440px** clicked a temporary lesson PDF and confirmed a bounded modal viewer iframe, the original course URL, one browser tab, no browser exception or local HTTP 5xx, and focus return to the invoking action after close. The measured dialogs were **366.59 × 776.47px** inside a 390 × 844px viewport and **1,209.59 × 840px** inside a 1,440 × 1,000px viewport, leaving the lesson visibly present behind the popup. Both captures were visually inspected. The generated account, course, enrollment, lesson and PDF existed only in `bootkode_deployment_test` and were removed after the check.

Lesson-navigation correction on 27 November: the focused course workspace suite passes **7 tests / 33 assertions**, including child-to-parent Previous/Next dispatch and the explicit **Next Lesson** label; the complete current suite passes **29 tests / 128 assertions**. Authenticated Chrome at **390px and 1440px** selected lesson 2 through the lesson-interface Next action and returned to lesson 1 through Previous. In each direction the lesson marker and canonical `lesson` query changed together, with no browser exception or local HTTP 5xx. The temporary account, course, enrollment and two lessons existed only in `bootkode_deployment_test` and were removed after the check.

## Universal authenticated file viewer — 27 November 2026

The focused viewer suite passed **10 tests / 48 assertions** against `bootkode_deployment_test`. It covers an enrolled PDF view and byte-range response, denial of view/content/download to an unenrolled account, bounded indexes and storage prefixes, MIME mismatch refusal, legacy DOC fallback, real OpenXML signatures for DOCX/PPTX/XLSX, executable/external SVG removal, assessment-owner isolation, support-owner isolation, and private/missing learning-material behavior.

Authenticated Chrome used generated real PDF, DOCX, PPTX, XLSX, CSV, Markdown, text, SVG, WAV, PNG and MP4 files attached only to a temporary `_test` course. PDF passed at **390/768/1024/1440px** with exact document/viewport width and all visible controls at least 44px; multipage navigation and search located the fixture marker. DOCX structure, PPTX slides, XLSX/CSV cells and all media rendered. The course overlay opened the same viewer, Escape dismissed it, focus returned to the invoking View link, and the dedicated return action preserved the selected lesson query. No browser exception or local HTTP 5xx remained. Mobile PDF and desktop PDF/DOCX/PPTX/XLSX captures were visually inspected.

The complete current suite passes **25 tests / 111 assertions** on the same dedicated test database. `npm run build` passes with the existing nonfatal PostCSS missing-`from` warning. Optional chunks are dynamically loaded; the production build reports approximately 1.46 MB for PPTX, 1.24 MB for the PDF worker and 500 KB for XLSX before gzip, while the viewer entry itself is approximately 12 KB. `npm audit --audit-level=moderate` reports zero vulnerabilities. Changed-PHP syntax checks pass. Blade compilation and diff checks are repeated in the delivery handoff.

The unsuppressed locked Composer audit still reports **5 advisories affecting 3 Symfony packages** (`http-kernel` 7.4.23, `mailer` 7.4.22 and `routing` 7.4.23). This viewer did not alter Composer packages, and the advisories remain a release gate rather than being ignored or represented as green.

These checks do not certify screen-reader output, physical devices, production object storage/proxy range behavior, very large real-world documents, external media embedded inside presentations, or production field performance. Legacy DOC/RTF/PPT/XLS intentionally remain download-only.

## Lesson global-menu restoration and audit refresh — 30 November 2026

The focused course workspace suite passes **7 tests / 36 assertions** on `bootkode_deployment_test`. Its enrolled-workspace contract now verifies the shared dashboard-navigation container, mobile dashboard navigation and the learning-topbar menu trigger while retaining enrollment denial, lesson selection, Previous/Next dispatch, honest empty content, private notes/bookmarks and document overlays.

Authenticated Chrome passed at **390/768/1024/1440px** with a temporary learner, course and two lessons only in the dedicated test database. At 390/768px the standard bottom navigation was visible, the learning-topbar menu opened the shared sidebar, Escape closed it and focus returned to the trigger. At 1024/1440px the sidebar remained visible and ended before the lesson heading, so it did not cover content. Every width retained one visible h1, the explicit Next Lesson action, exact document/viewport width, and no browser exception or local HTTP 5xx. The fixture and temporary server were removed afterward.

Static audit evidence is recorded in `product-audit.md`: 294 routes, 114 models, 210 Livewire components, four current test files/29 test methods after 65 test files were removed, five locked Composer advisories across three Symfony packages, zero npm vulnerabilities, sparse policy coverage, non-persistent document operations, and the largest PHP/Blade maintenance hotspots. This is broad static inspection plus focused lesson verification, not whole-product browser, provider, infrastructure, penetration-test or production certification.

The complete **current checked-in** suite passes **29 tests / 131 assertions** in 39.64 seconds. Blade compilation, PHP syntax and diff checks pass. `npm run build` passes in 23.46 seconds with the existing nonfatal PostCSS missing-`from` warning and large optional viewer chunks. Passing this reduced suite does not replace the 65 removed regression files or clear the Composer release gate.

## Symfony security patch — 1 December 2026

The isolated `fix/symfony-security-patches` branch updates only the affected Symfony family and required lockstep packages within the existing Laravel 12.73.0 and PHP 8.2.12 platform boundary: `http-foundation` and `http-kernel` to **7.4.25**, and `mailer`, `mime`, `routing` and `var-dumper` to **7.4.24**. No advisory ignore, security-policy change, framework major upgrade or application-source change is included.

The unsuppressed locked Composer audit reports **zero advisories**. `composer validate --strict --no-check-publish`, PHP 8.2 `composer check-platform-reqs` and `npm audit --audit-level=moderate` pass. The complete current checked-in suite passes **29 tests / 131 assertions** in **36.65 seconds** on the guarded `_test` database. Production asset build, Blade compilation, route cache build/clear and `git diff --check` pass; the existing nonfatal PostCSS missing-`from` warning and large optional viewer chunks remain.

This clears the locally reproducible dependency finding, but the dependency-only patch does not itself restore regression coverage or certify production. It still requires review and green remote application/dependency CI for its exact commit before the release gate is closed on `main`.

## Regression coverage restoration — 1 December 2026

Commit `b2f70ed8` had deleted 65 files under `tests`: 58 Feature/Unit test files, `tests/TestCase.php`, one licence fixture and five browser-harness files. On the stacked `fix/restore-regression-coverage` branch, all 58 Feature/Unit files and the required freeCodeCamp BSD licence fixture are restored; `tests/TestCase.php` was already present with the dedicated-database guard. This leaves only four `.mjs` browser scripts and their state-reset seed script absent. Those five scripts assume external synthetic records, a temporary Playwright installation and older UI copy/selectors, so they are not represented as current browser proof.

The first complete run passed 508 tests and exposed 30 failures: 26 were the deliberately withheld licence fixture, one was a real five-query workspace budget regression, two were test contracts moved during the lesson-workspace and cleanup refactors, and one assessment-file fixture incorrectly assumed an auto-increment ID of `1`. The licence fixture was restored; publishing coverage now excludes only the intentionally removed, unimplemented page-template and localization components; learning integrity targets the current private `LessonToolsPanel`; and the file fixture derives its private path from the persisted session ID. The query fix reuses already eager-loaded enrollment and offline-pack records while retaining database fallbacks for direct or rehydrated Livewire requests.

The final guarded MySQL `_test` suite passes **538 tests / 2,914 assertions** in **103.53 seconds** across **62 test files**. A focused course workspace, learning integrity and notification run passes **47 tests / 239 assertions**; the isolated universal viewer run passes **10 tests / 48 assertions**. Changed PHP syntax checks pass. No working-database reset, seed, migration or browser fixture mutation was used. This is automated PHP regression evidence only: the five historical browser harness files, responsive browser acceptance, remote CI, review/merge and production deployment remain separate gates.

## Honest document operations state — 1 December 2026

The protected `/content/settings` surface previously kept every value only in Livewire memory, exposed six simulated save/reset/backup actions, promised nonexistent notification and scheduled-backup behavior, and displayed invented version, storage usage and last-backup values. There is no document-policy settings table, complete revision model/table, backup job, private backup record, retention worker or tested restore workflow in the current application.

The `fix/document-settings-integrity` branch removes those controls and claims. Super and academy administrators now receive a read-only readiness view containing only the real document-table count and latest saved document timestamp, plus an explicit unavailable state and the concrete prerequisites for enabling policy, revision, notification and backup operations. The existing persistent Livewire authorization guard remains in force; no settings, document or backup record is mutated by rendering this view.

Three new regressions cover the authorized HTTP route and actual record projection, absence of all simulated mutation methods/copy/metrics, direct learner denial and role revocation between Livewire requests. The complete guarded MySQL `_test` suite passes **541 tests / 2,939 assertions** in **102.52 seconds** across **63 test files**. This change does not claim that backups, revisions, notifications or restores now exist, and no working-database migration or write was performed.

Authenticated headless Chrome also verified `/content/settings` at **390/768/1024/1440px** with a synthetic academy administrator in `bootkode_deployment_test`. Every viewport returned HTTP 200, retained one primary heading and no page-level horizontal overflow, displayed the readiness and unavailable states, omitted the former fake controls/metrics, and recorded no browser exception or console error. Mobile and desktop viewport captures plus the document-readiness panel were visually inspected; full-page captures were not used for layout conclusions because fixed navigation is repositioned by Chrome's full-page capture mode. The synthetic account and local server were removed after verification. Keyboard-only, screen-reader, physical-device, remote CI and production acceptance remain unverified.

## Self-contained browser harness restoration — 1 December 2026

The four historical browser runners and their PHP seed command are restored with a shared utility. Every run generates unique accounts and scenario records in `bootkode_deployment_test`, confirms the authenticated generated user ID in rendered metadata, blocks non-loopback service requests, records viewport screenshots/results, and executes fixture cleanup in `finally`. The seed command separately refuses a non-testing application environment, a database name without `_test`/`_testing`, an unknown scenario, a non-temporary manifest or an existing manifest. Cleanup validates fixture markers before deleting only the recorded IDs and generated certificate files. A source-contract regression keeps these boundaries and the four-width matrix visible.

Authenticated Chrome passed these current journeys at **390/768/1024/1440px**:

- learning profile: **24 states** covering interests, Back-state retention, starting evidence, required-goal validation, save/reload and dashboard linkage;
- career intelligence: **20 states** covering mandatory/preferred requirements, pending evidence, human review, requirement republication and evidence-based eligibility;
- complete learning: **12 states** covering private notes, bookmarks, assessment answer persistence/resume/pass, next-lesson navigation, explicit completion confirmation and certificate visibility;
- application reliability: **21 states** covering dashboard/profile Livewire history, course workspace, no-assessment next-lesson navigation and the honest document-readiness state.

Every recorded state retained one visible primary heading and no document-width overflow; no local HTTP 5xx or uncaught browser error remained. Representative mobile/desktop learning-profile, career, certificate and document-readiness captures were visually inspected. The browser work exposed and repaired nested lesson navigation targeting, unstable progress-based child keys, assessment accordion state during Livewire morphs, a crowded 1440px lesson-stat layout, and a completion redirect that hid the successful transition; completion now visibly confirms success before the learner follows a normal certificate-library link.

The focused harness/workspace regressions pass **9 tests / 81 assertions**. The complete guarded MySQL `_test` suite passes **543 tests / 2,984 assertions** in **145.50 seconds**. Production assets build successfully with Vite 7.3.7; the existing nonfatal PostCSS missing-`from` warning remains and application CSS is **268.85 KB**. Blade compilation, route cache build/clear, changed PHP and browser-script syntax checks, and `git diff --check` pass. `composer validate --strict --no-check-publish`, the unsuppressed locked Composer audit, PHP 8.2 production platform checks and `npm audit --audit-level=moderate` pass with zero advisories/vulnerabilities.

These are synthetic loopback acceptance results, not physical-device, screen-reader, field-performance, live-provider, payment, mail, production-load, remote-CI or deployment evidence.

## Enterprise authorization matrix and CourseView service boundary — 2 December 2026

Cross-domain user, role, course, interview and platform administration now resolves through `EnterpriseAccessMatrix`. The 18 named sensitive routes under this matrix require authentication, verified email and the declared ability; `RequireEnterpriseAbility` is registered as persistent Livewire middleware. The affected components also recheck their ability in the Livewire boot lifecycle, and narrower operations such as final course approval authorize the concrete action again. The documented ownership matrix preserves the existing publishing, course-owner, learner-enrollment, institution-membership, marketplace-policy, wallet and private-file boundaries rather than treating a global role as record access.

`CourseView` now delegates ordered lesson lookup to `CourseWorkspaceQuery`, progress and section-unlock calculation to `CourseProgressProjection`, and atomic synchronization of `course_enrollments` plus historical `course_user` progress to `UpdateCourseProgress`. The component remains the enrolled-workspace orchestrator and retains assessment and certificate completion boundaries. The new service characterization covers sequence, adjacent and accessible lessons, section/course percentages, unlock thresholds, both enrollment records and invalid progress.

The focused authorization, course authoring, navigation, interview, queued quality-control and workspace suite passes **52 tests / 394 assertions**. The complete guarded MySQL `_test` suite passes **555 tests / 3,143 assertions** in **125.86 seconds**. Changed PHP syntax and Pint checks pass for 21 files. Blade and route caches build; the route cache was cleared afterward. `git diff --check` passes. The production Vite build passes in **39.59 seconds** with the existing nonfatal PostCSS missing-`from` warning and previously documented large optional document-viewer chunks.

The unsuppressed locked Composer audit reports no advisories; strict Composer validation, PHP 8.2 production platform requirements and `npm audit --audit-level=moderate` pass, with npm reporting zero vulnerabilities. No advisory policy or ignore was added.

Authenticated loopback Chrome passed the complete-learning journey at **390/768/1024/1440px**: **12 states** covering private lesson tools, persisted/resumed assessment completion, next-lesson scope, explicit course completion and the issued certificate. An initial multi-width run recorded one Livewire client exception at 1024px after the visible assessment and certificate states had completed. A clean isolated 1024px retry and a fresh four-width run could not reproduce it; the fresh run completed with no captured browser or local HTTP 5xx error. The application-reliability journey then passed **21 states** at the same four widths, including dashboard/profile history, course workspace/next lesson and the honest document-readiness state. Every retained state had one primary heading and no document-width overflow. Representative mobile and desktop course, certificate and document-readiness captures were visually inspected.

All browser accounts, courses, assessments, progress, certificates and files were generated only in the dedicated test database and removed by the guarded fixture cleanup. The temporary local server was stopped. This evidence does not certify physical devices, screen readers, live providers, payment/mail delivery, production load, remote CI, merge or deployment.
