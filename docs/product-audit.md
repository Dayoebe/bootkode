# BootKode product audit

Audit started 20 October 2026. This is a large existing product: 273 baseline routes, 86,450 lines of application PHP, seven dashboard roles, and multiple commercial and education domains. Static inspection establishes risks; only the verification report establishes tested behavior. Do not interpret this audit as production certification.

## Audit refresh — 30 November 2026

The current tree exposes **294 routes**, **114 models**, **210 Livewire components**, about **90,341 lines of application PHP**, and about **76,939 lines of Blade**. This refresh found the following current priorities:

1. **Release security gate:** `fix/symfony-security-patches` updates the affected Symfony packages within the supported Laravel 12/PHP 8.2 set, and the local unsuppressed locked Composer audit now reports zero advisories. npm also reports zero moderate-or-higher vulnerabilities. Green remote CI for the exact patch SHA is still required before this gate is closed on `main`.
2. **Regression-coverage recovery:** commit `b2f70ed8` removed 65 test-support files and 10,533 lines. The stacked regression branch restored all 58 deleted Feature/Unit files and their licence fixture; `fix/restore-browser-harness` now restores the remaining four browser runners and seed command, with one shared runner utility. The fixtures generate unique records only after checking `APP_ENV=testing`, a `_test`/`_testing` database and a temporary manifest, then remove only their recorded IDs/files. The complete guarded suite passes 543 tests / 2,984 assertions, while current browser evidence covers learning-profile, career-review, complete-learning and application-reliability journeys at 390/768/1024/1440px.
3. **Truthful operations resolved locally:** `Content/Partial/DocumentSettings` no longer exposes in-memory save/reset actions, a nonexistent manual-backup job or invented version, storage and last-backup values. The protected route now shows only the recorded document count/latest change and an explicit unavailable state until persisted policies, immutable revisions, private backup storage, retention and restore evidence exist.
4. **Authorization consistency resolved locally:** `EnterpriseAccessMatrix` now declares cross-domain user, role, course, interview and platform abilities; matching named routes use persistent middleware and affected Livewire components repeat the decision after hydration. `authorization-matrix.md` records the separate ownership/service boundaries, while role, inactive-account, route and revocation regressions prevent navigation-only confidence. Publishing retains its already tested granular matrix.
5. **Maintainability foundation implemented:** `CourseView` now delegates ordered lesson queries, progress/unlock projections and transactional current/legacy enrollment updates to three characterized domain services, reducing the component from 1,140 to 1,048 lines without changing its route or persistence contracts. `ResumeBuilder`, `User`, `DashboardSearchService` and the largest Blade files remain future characterization-first extractions; their size alone is not authorization for a rewrite.

The strongest next product improvement is a real editorial revision workflow for course, lesson, blog, page, and AI-assisted content: immutable draft revisions, author/reviewer identity, diff preview, approval notes, and explicit rollback. It directly improves the new AI drafting experience while keeping publication human-controlled. Follow it with a content-quality preflight (heading structure, broken links, missing alt text, unsupported claims, lesson prerequisites, and mobile preview) and an operations readiness centre driven only by real queue, scheduler, provider, backup, and webhook evidence.

## Current status

The current consolidated backlog is in [refactor-roadmap.md](refactor-roadmap.md). Course Content Studio and Groq connectivity have later recorded implementation/live acceptance, Q&A/peer participation is implemented for new versioned topics, and community replies/saved job alerts now have actual private portal delivery with optional queued email. Learning result/review/reminder/achievement delivery and the premium app repository work are implemented. The 1 December dependency patch supersedes the 30 November advisory count locally: npm and the unsuppressed locked Composer audit are clear on the patch branch. The stacked regression, document-integrity and browser-harness branches restore the removed regression surfaces and remove the simulated settings/backup claims. The 2 December continuation adds the explicit enterprise authorization/ownership matrix and the first characterized hotspot extraction; remote CI remains pending. Dated findings below retain audit history; they do not override that current refresh. No whole-product or production certification is implied.

## Baseline and safety

- Branch started at `d034cad3` on `main`; work uses `refactor/bootkode-product-coherence`.
- Pre-existing changes: sidebar collapse markup, local profile tabs, `ProfileTabMarkupTest`, compiled CSS and manifest. Those changes were preserved. During the work, commit `9d4892fa` appeared on the feature branch and included the original source/test edits along with accumulated implementation; it was retained without rewriting history.
- Baseline runtime was PHP 8.4.26 with Laravel 11.46.1. Current lock is Laravel 12.70.2, Livewire 3.8.11, Tailwind 3.4.19 and Vite 7.3.7 after the reviewed supported-stack migration. Tailwind 4 plugins are listed but the active PostCSS pipeline remains Tailwind 3.
- Baseline `npm run build`: passes; stale Browserslist, PostCSS `from`, and 1.13 MB JavaScript chunk warnings.
- Baseline `/` HTTP: 200. Local MariaDB recovered database has all 37 migrations applied. Automated tests use `bootkode_test`, never the recovered database.
- Baseline test results and final results are recorded in `verification.md` when execution completes.

## Prioritized findings

| Priority | Location | Finding and impact | Resolution |
|---|---|---|---|
| Critical | `Auth/AuthController::getRoleValidationRules` | Guest can submit `super_admin` or other staff roles; the visible select is no security boundary. | Restrict registration to learner accounts; role assignment stays administrative. |
| Critical | `Financial/Admin/*`, financial routes | Several components have no authorization and expose financial information; PaystackSettings serializes the secret key. | Persistent role middleware, request-time component authorization, configuration-only credentials. |
| Critical | `StudentManagement/CourseCatalog::enroll` | Direct Livewire action enrolls in any course without checking publication or price. | Resolve published/approved course on server; route paid courses through checkout; transactional free enrollment. |
| High | `PaystackService::processWalletFunding`, `Wallet` | Replay check and ledger mutations occur without transaction/row lock; verified amount/currency not matched to local intent. | Atomic verified funding and locked, positive-value ledger writes with rollback tests. |
| High | `routes/web.php`, `bootstrap/app.php` | Signed gateway webhook requires a browser login and CSRF session. | Public endpoint with only that path exempted from CSRF; mandatory configured-key HMAC. |
| High | `WalletService` | Early returns leak manually opened transactions; purchase uses wrong enrollment relation metadata. | Transaction closures, correct enrollment records and idempotency. |
| High | CBT routes/components | Management and results URLs are public; management mutations lack role checks. | Require authentication and role enforcement on every management request. |
| High | `ProgressService` | References nonexistent Core UserProgress and unlocks sections globally for all learners. | Use actual Assessment model; learner-scoped access evaluation. |
| High | `public/service-worker.js` | Authenticated course HTML and arbitrary storage requests enter shared browser caches. | Keep explicit offline packs; stop implicit caching of private course responses. |
| Medium | `Pages/Home`, homepage Blade | Database queries in Blade; hardcoded 52%/Module 4 workspace resembles real progress; guest course links lead to signup. | Query in component, factual editorial hero, public discovery of actual published courses. |
| Medium | `app.css`, shared components | Five theme palettes, primitive Breeze buttons, random bright legacy colors, gradient substring overrides with `!important`. | Semantic tokens, compatible primitives, explicit shared classes, remove substring color remapping. |
| Medium | dashboard layout/student view | Duplicate welcome headings, eight metric tiles before learning, decorative animated backgrounds. | Prioritize continue-learning and restrained page headers. |
| Medium | JavaScript entry | Imports separate Alpine alongside Livewire Alpine; eager editors/scanner/chart; unguarded Livewire access on offline events; alert feedback. | Use Livewire-owned Alpine and consistent status feedback; isolate dependencies where contracts permit. |
| High | certificate model, migration and learner search | Existing workflow fields were absent from the schema; ungrouped certificate-number search could escape learner scoping. | Forward compatibility migration, historical token/file preservation and ownership regression tests. |
| High | `ManualPages/Statistics` | Unused public Livewire properties carried private names/revenue and simulated activity despite aggregate-only rendering. | Only compute the factual aggregates actually displayed; scope course data to public records. |
| High | dependencies | Baseline audits identify vulnerable PHP and JavaScript dependency trees. | Compatible npm updates and unused package removal; retain unresolved advisories as release blockers. |
| Medium | `CoursePolicy`, auth provider | Policy methods are mostly scaffold denials; policy registration is incomplete. | Preserve existing feature-level checks; document ownership boundaries before broad policy changes. |
| Medium | `tests`, `database/factories` | Missing namespaced UserFactory; starter tests reference removed profile contracts and old redirects. | Restore real factory and align tests to supported routes without weakening behavioral checks. |

## Feature inventory

See `route-inventory.md` for exact URLs, names, handlers, and middleware. Status here describes implementation evidence, not integration certification.

| Course content acquisition | Role-guarded Course Content Studio, bounded freeCodeCamp Markdown import, staged AI generation and run history | Implemented as a draft workflow; source adapter/licence scope is deliberately narrow. Live Algorithms import/queue acceptance is recorded; broader legal/source review and live AI provider acceptance remain release gates; see `course-content-system.md` and `verification.md`. |

| Journey/domain | Existing implementation | Access and status |
|---|---|---|
| Public discovery | Home, pricing, CMS PageController, blog, marketplace, certificate verification | Implemented; homepage course evaluation forced signup. Public content is database backed. |
| Account | AuthController, PasswordController, SocialAuthController, UserManagement/Profile | Implemented; seven roles use Spatie plus legacy role column. OAuth needs provider credentials. Registration escalation requires immediate repair. |
| Learn | CourseCatalog, AvailableCourses, EnrolledCourses, CourseView, LessonProgress, lesson_user/course_user, CourseEnrollment | Implemented; two enrollment surfaces and historical tables require compatibility. CourseView contains substantial lesson/progress/offline workflows. Paid enrollment bypass identified. |
| Instructor | Course builder, quality controls, reviews, instructor dashboard, earnings | Implemented; preserve course ownership and approval gates; no wholesale replacement. |
| Administration | Seven dashboards, users/roles, course approvals, CMS, support, newsletter, observability | Implemented; menu permissions are not sufficient authorization. Large components need staged action-level review. |
| Money | WalletService, PaystackService, financial components, withdrawals, refunds, commercial documents | Implemented but unsafe funding/purchase boundaries found. Gateway sandbox and concurrency checks required before launch. |
| Credentials | CertificateRequest, StudentCertificates, CertificateManagement, CertificateService, public verification controller | Implemented; completion uses historical lesson_user and course_user. Preserve existing certificate records and public verification codes. |
| Careers | Jobs, applications, portfolio, resume, mock interviews | Implemented; templates/services present; external opportunity accuracy is not verified by code inspection. |
| Support and community | Mentorship sessions/reviews, direct messages, community center, tickets | Implemented; many independent interactive components. Preserve relationships and private data boundaries. |
| AI | LearningAiService, CodingMentor, providers, usage/conversations | Implemented; missing credentials must remain explicit; existing privacy/provider unit tests. |
| Offline/PWA | service worker, offline packs/notes, manifest and standalone offline pages | Implemented; explicit user-owned packs must be retained while removing implicit private HTML caching. |
| Institutions/affiliates/marketplace | InstitutionService, bulk jobs, licenses, AffiliateService, marketplace services/policies | Implemented; distinct commercial workflows retained. Not certified without fixture-backed integration tests. |

## User journeys and recovery

1. Visitor → published catalogue → course summary → account → enrollment/checkout. Empty search offers reset; unpublished courses return 404; paid learning requires successful wallet purchase.
2. New learner → registration → email verification → learner dashboard → first course. Invalid fields retain safe input; privileged roles cannot be self-selected.
3. Returning learner → enrolled courses/continue lesson → completed lesson → progress → eligible certificate request. Existing lesson and certificate records remain authoritative.
4. Account holder → wallet → verified funding → transaction history/receipt. Failed verification leaves ledger unchanged; retry returns consistent success without duplicate credit.
5. Instructor → own course management → quality review → publication; admin → approvals and operations. Unauthorized direct URLs/actions return 403 rather than relying on hidden navigation.

## Inspection limitations

Route/template inspection spans the product; not every one of hundreds of operational screens has been manually exercised. Browser checks, covered workflows, integration limitations and unresolved issues must be named in the final verification report. No customer data or paid provider transactions should be created to manufacture evidence.

## Implementation outcome

The shared design system, public discovery, account flow, learner shell, finance surfaces and critical access/payment/credential/privacy boundaries were implemented. See `verification.md` for current evidence and outstanding release gates. This is not certification of every legacy domain screen or external integration.

## Operational continuation, 21 October 2026

A follow-up against the original scope found feasible implementation gaps beyond the first core-journey delivery:

| Location | Verified defect | Implemented repair |
|---|---|---|
| `CertificateTemplates` and its view | Sample cards; save/update/delete/default only announced success, preview ignored selected settings | Persisted designs, service-side administration checks, validated styles/fonts, actual isolated preview, default uniqueness and issuance snapshots |
| Career migrations | `job_applications.job_id` and `job_saves.job_id` reference the queue `jobs` table | Forward migration preflights unmatched rows before correcting both references to `job_portal`; no records removed |
| `Career/JobManagement` | Any authenticated account could open the route/component and mutate jobs or inspect applicants | Persistent role middleware and request-time component guard; action and sorting validation |
| `Career/JobPortal` | Detail model eagerly carried applications; direct actions accepted unavailable jobs; submission referenced component constants instead of model constants; creation/counter were separate | Published job resolution, restricted poster fields, no applicant relation in discovery, shared atomic application service, retry protection and stale availability checks |
| Job résumés | New applications stored uploaded résumés on the public disk | Private local uploads and authenticated applicant/admin downloads; old paths retain compatibility. Existing public files require a separately backed-up asset migration before assuming historical-file privacy |
| `CommunityCenter` | Moderation methods/data relied on hidden UI; learners could request other feedback, block accounts or remove discussions; submissions invented a score of 100 | Server-side administration guards, protected administrator/self account actions, explicit pending submissions with no grade and preservation of reviewed submissions |
| Community code challenge modal | Opening an existing challenge displayed the creation form | Existing challenges open a submission form; creation remains separate |
| Career/community views | Oversized/colored headers, unbounded tabs, untrapped dialogs, dynamic color classes and duplicate feedback patterns | Shared page headers/feedback, semantic tab states, bounded navigation, labelled forms and focus/Escape handling |

Job alerts and moderator replies still lack backing delivery workflows. Their actions now state that availability truthfully rather than announcing a nonexistent successful operation; they are not new completed integrations. Verification evidence is recorded in `verification.md`.

## Institutional, marketplace and mentorship continuation, 21 October 2026

| Location | Confirmed defect | Resulting behavior |
|---|---|---|
| Institution components/invitations | Cross-institution operations were mount/menu guarded; school administrator creation granted a global academy role; invitation GET authenticated recipients | Request-time platform guards, scoped membership portal, student global role for new members, signed-in recipient review and explicit locked POST acceptance |
| Institution enrollment | Public form selections could bypass canonical course availability and cohort membership scope | Services/jobs recheck available courses; assignments validate active membership in the actual institution |
| Marketplace payments/refunds | Wallet checkout/payout/refund paths duplicated writes or could credit without matching funding; independently rounded splits could create a kobo | Shared locked/atomic payment evidence, replay protection, exact minor-unit split, currency checks, recovered payout reversal and invoice rollback |
| Marketplace discovery/files | Ungrouped order search could escape ownership; public models carried paid file paths and unapproved reviews; download reported success without a file | Grouped ownership predicates, approved reviews only, hidden file payloads, actual paid-owner downloads and explicit missing-file feedback |
| Vendor listing uploads | Image/file controls accepted uploads but save discarded them; JSON categories shadowed the pivot relation | Validated persisted uploads, private paid files, cleanup on failed save, retained files on edit and explicit pivot reads |
| Mentorship | Legacy actions trusted unrelated IDs; non-student hub queries exposed others' data; payout could create money without a payer debit | Requeried participant/mentor authorization, scoped hub reads, paired locked wallet transfers and rollback/replay coverage |
| Mentor profile and existing records | Misnamed appended accessors/UTF-8 star count crashed real profile serialization; missing dates crashed populated pages; rates displayed USD beside NGN settlement | Valid accessors, clamped numeric star counts, explicit unrecorded dates, consistent NGN labels |
| Domain interfaces | Duplicate/missing primary headings, mobile business/settings overflow, untrapped dialogs and dead resource links | Shared root headings/feedback, bounded navigation, focus/Escape handling and explicit unpublished resource state |

No schema migration or working-database mutation is required for this continuation. Operational acceptance is representative, not a claim that all legacy actions, white-label delivery, institution billing or provider integrations are complete. Current checks and precise limits are recorded in `verification.md`.

## Support, authoring and affiliate continuation, 22 October 2026

| Area | Verified problem | Implemented change |
|---|---|---|
| Support and feedback | Unguarded staff components, leaking OR searches, public new attachments and disconnected response controls | Request-time staff/owner guards, grouped predicates, private uploads/authorized downloads and locked real response actions |
| Direct messages | A forged active conversation ID could affect another thread's read state through polling | Participation is rechecked before read markers, incoming notices and last-seen updates |
| Course authoring | Nested editors accepted unrelated lesson/assessment IDs; generic uploads accepted client-supplied validation arguments | Shared fresh course ownership guards, locked IDs/metadata, protected upload helper, scoped mutation queries and preserved array casts |
| Historical learning | Course/account deletion could cascade through real enrollments, progress and issued verification records | Course-row locks and transactional history guards, model-aware bulk deletion, recoverable account refusal before logout/avatar cleanup |
| Affiliates | Incorrect relations and commission writes without matching original purchase allocation | Locked funded debit matching, snapshot-based exact settlement, replay-safe counters and corrected net course analytics |
| Affiliate tools | Nonexistent banner destinations, invented usage copy, simulated clipboard success and nonpersisting global settings | Real escaped SVG banners, factual templates, browser-confirmed clipboard feedback and explicit read-only server configuration |
| Public marketplace routes | Detail/vendor/category closures did not mount the actual full-page component correctly | Named Livewire routes resolve real published items/vendors, with authenticated detail resolution and missing-item 404 |

The browser also exposed a course share dialog outside its Alpine scope, tablet builder overflow and narrow affiliate controls. These received targeted shared-modal/layout fixes. See the verification report for final accepted samples and limits; legacy interior theme coverage is still incomplete. No working-database record or schema was changed.

## Learning rewards, analytics and CBT continuation — 22 October 2026

| Finding | Implemented correction |
|---|---|
| Reward pages rendered raw partials/called nonexistent methods; games manufactured random successful scores | Real Livewire routes, actual ledger-backed rewards and explicit unpublished game states |
| Stale/negative virtual currency operations, replayed daily/quest awards and incomplete store delivery | Positive locked mutations, persisted daily/quest evidence, atomic supported redemption and replay/rollback tests |
| Duplicate analytics implementations accepted another user ID, referenced absent fields or estimated missing study time | One owner-scoped service/component, real enrollment/progress/session/grade sources, no invented duration or forecast |
| Shared leaderboards cached full account models and private users | Explicit opt-in plus public-profile gating; current four-field projections and withdrawal checks |
| Goal controls did not persist targets | Validated owner-only goals saved through the existing table, with a real activity CSV download |
| CBT payloads contained answer keys and trusted client attempt state | Safe question projection, locked properties, persisted server attempts, owner/eligibility/deadline validation and saved answers |
| Replayed or edited-question grading could change recorded outcomes | Atomic answer/result writes, replay-safe completion and private question snapshots; analytics prefer recorded result snapshots |

This removes further feasible defects beyond the previous handoff. No existing data/schema was migrated or deleted in the working database. Games, unsupported reward delivery, achievement broadcasts and reviewed path generation remain explicitly unavailable rather than claiming fabricated success.


## Lesson assessment and manual review continuation — 22 October 2026

The lesson assessment component had a separate, unsafe attempt path: public question models included answer keys, assessment IDs were not tied to the current lesson, written responses could be treated as graded, and a clear action deleted historical answers. CBT instructor management listed other instructors' courses/participants and exposed global-ID mutation paths. Personal result dialogs could load unrelated assessment definitions, recalculated old marks from edited questions, and the named summary route referenced a nonexistent method.

Lesson assessments now reuse `CbtAttemptService` and its private grading snapshots, persisted drafts, server deadlines, locked identifiers, maximum attempts and atomic submission. Written responses stay pending with no published percentage/pass/reward until every written answer is reviewed. Course owners/platform reviewers use the new Assessment Reviews queue; marks are bounded by the original points, carry the real reviewer/time/feedback and publish the final result transactionally. A replay returns the recorded mark; silent corrections are refused. Multiple selection uses exact-set grading. Personal result screens expose owned result summaries, original submitted responses and instructor feedback without grading keys. Missing pass-mark configuration cannot start an attempt or pass legacy zero scores. Attempt history is retained, including standalone CBT deletion guards. Instructor CBT CRUD, ordering, participant views and course choices are owner-scoped.

Parent/nested lesson requests recheck enrollment and actual lesson/course membership. Published lesson access follows the existing section completion threshold using recorded progress. Progress writes, new certificate eligibility and new lesson rewards cannot bypass pending assessments. Existing certificates and historical completion records are not revoked or rewritten. Legacy written answers without a persisted attempt snapshot require a separate backed-up records review; they are not automatically marked or inserted into the new queue.

Database verification also found an implicit MariaDB `ON UPDATE CURRENT_TIMESTAMP` rule on `learning_sessions.started_at`, which reset the server clock on draft/grade updates. Forward migration `2026_10_22_020000_preserve_learning_session_start_time` gives that column an explicit default without automatic updates. It was exercised in dedicated databases, backed up before application, and preserves every existing row. The working table contained zero rows. This prevents future clock changes; it cannot reconstruct historical timestamps that had already changed.

See verification.md for the exact test, browser, migration and preservation evidence. Matching/ordering/drag-drop players, formal mark corrections, legacy manual-record reconciliation, provider/dependency/legal gates and exhaustive accessibility/theme acceptance remain outstanding. This is additional completed implementation, not whole-product production certification.

## Structured questions and assessment authoring — 22 October 2026

The next inspection found matching accepted without usable pairs, multiple-choice writes that double-encoded JSON and silently shifted correct indices when blank options were filtered, attempt-limit controls that did not persist, and assessment duplication/reordering that could reach another lesson. Question statistics recursively read their own accessor. Legacy grading helpers treated ordered answers as unordered sets and could attempt automatic marking of written work.

Matching, ordering and drag-and-drop now have complete authoring and learner controls using the existing question, attempt, answer and result records. Versioned structured definitions are validated before starting; choice permutations remain private, saved answers preserve their target positions, exact grading uses immutable original mappings, and original submitted labels remain available in owned result history. Untouched controls do not invent answered questions. Legacy malformed definitions require instructor setup rather than automatic conversion or invented grading.

Authoring now preserves option positions and the literal option `0`, validates complete marking keys, stores arrays through the existing model casts, persists real attempt limits, and scopes copies/reorders to the actual lesson/assessment. Copying all questions is atomic and never copies learner history. Shared authoring screens and a contextual full workspace replace decorative format cards and nonfunctional switches. Three unreferenced assessment partials were removed after a repository reference search. Question statistics and legacy exact-key/manual-review helpers now match the supported rules.

Native pointer dragging, labelled selection alternatives, sequence buttons and physical Enter-key activation were verified. A discovered focus loss after Livewire row moves is fixed through the existing dashboard entry, including instructor reordering. See verification.md for precise evidence. Formal mark correction, legacy reconciliation, richer project/file/peer-review delivery, remaining legacy editor acceptance and the prior provider/dependency/legal/accessibility gates remain separate work; the three new interaction formats are no longer unimplemented.

## Recorded mark review continuation — 22 October 2026

| Area | Confirmed gap | Implemented behavior |
|---|---|---|
| Review queue | Finalized submissions disappeared; changed marks were refused without a usable correction workflow | Scoped pending/requested/finalized filters; explicit bounded written-mark corrections retaining prior marks and result snapshots |
| Correction integrity | No stale-decision, reason or correction replay boundary existed | Server-issued locked revision/operation context; user/attempt/answer locks; atomic current mark/result/history writes and exact replay handling |
| Learner result review | Learners could read feedback but could not request reconsideration or inspect a correction | Owned requests from both existing result surfaces; one request per recorded mark version; persisted upheld/corrected decisions and safe correction history |
| Mixed review display | Structured automatic responses could appear alongside manually reviewable answers | Automatic question types are consistently excluded from manual marking/correction controls |
| Learning history | Changing a grade must not silently rewrite issued credentials or historical rewards/completions | Snapshot-based future eligibility changes; existing ledger, completion and credential records retained |
| Focus after mutations | Publishing a correction or sending a request removes the submitting form | Dashboard-owned focus restoration to the updated response or correction control; shared dialog behavior retained |

This extends existing attempt/answer records without a migration, historical regrade or working-database record write. It does not implement peer review, project-file delivery, external review notifications or reconciliation of legacy attempts without complete snapshots. Verification evidence and actual limits are recorded in verification.md.


## Private submission continuation — 22 October 2026

| Area | Confirmed gap | Implemented behavior |
|---|---|---|
| Project/assignment delivery | Upload requirements existed only as authoring metadata | Private saved draft attachments, frozen constraints, required-work validation, immutable submitted files and actual manual marking |
| Private grading guidance | Manual-question option metadata could expose sample answers, rubrics and grading notes, including resumed attempts | Explicit safe instructions/limit projection for every manual format and sanitation of retained public snapshots |
| File ownership/integrity | No saved learner-file boundary existed | Active-attempt locks, fresh ownership/deadline checks, real MIME/extension/size checks, private storage and owner/reviewer-only hash-verified attachment downloads |
| Authoring | Legacy forms used inconsistent palettes and stored metadata without complete scoped rules | Shared native forms, locked scoped actions, normalized object casts, validated counts/weights and atomic copy/move |
| Binary response integrity | A leading newline in affiliate configuration prefixed and truncated downloads | Remove only the leading byte; all 24 configuration files must produce no output |

This supersedes the prior project-file backlog for configured lesson projects/assignments. It adds no schema migration, dependency, automatic file execution/grading or working-record mutation. Q&A/peer-review participation, unsupported legacy reconciliation, external review notifications and broader editor/theme/provider/dependency/legal acceptance remain separate work. Evidence is in verification.md.

## Dashboard redesign audit — 23 October 2026

Inventory: 286 total routes; 223 authenticated, including 208 GET routes. Seven role dashboards and learning, authoring, assessment, certificate, finance, rewards, careers, AI, community, mentorship, institutions, marketplace, publishing, support and account workspaces share one shell. Route aliases and nested workspaces are listed explicitly rather than counted as independent implementations.

Addressed: competing hardcoded surface palettes and forced CSS remapping; oversized/decorative headers; inconsistent shapes/shadows; inaccessible wide tables and unnamed filters; duplicated mobile More navigation; learner-only shortcuts for staff; missing current-page semantics; missing dialog focus/Escape handling; a misleading always-live navbar badge; and the exposed user directory found by access testing. No fabricated records or commercial outcomes were added.

The remaining integration limits, dependency advisories, import revision failure and exact browser coverage are recorded in verification.md. The in-progress Course Content Studio and its backend/routes remain the user's uncommitted work; the shared shell integrates without claiming that feature as delivered in this redesign.


## Release continuation — 23 October 2026

Expanded browser acceptance repaired blog/résumé/interview overflow, invalid affiliate support links, system-status tab scope, interview model namespaces and the learner dashboard crash after résumé creation. Random/hardcoded interview metrics were replaced with recorded aggregates and explicit unavailable states. Final working-tree suite: 275 passed / 1,426 assertions; isolated branch: 262 passed / 1,347 assertions. Browser evidence now records 306 checks across 112 routes with no unresolved issues in those states. Composer advisories fell to 5 across 2 packages; 8 npm vulnerabilities remain. Integration/assistive-technology acceptance and authenticated Git delivery remain release work. Details: dashboard-redesign/continuation-report.md.

## Course-content continuation — 26 October 2026

The licensed-source pipeline has live browser/queue/persistence evidence for the reviewed freeCodeCamp Algorithms text subset and duplicate-safe rerun. It remains draft-only, with per-lesson licence notices and owner/subset/revision identity. AI generation has mocked end-to-end structured lesson/quiz/project-criterion, quota, authorization and stage-recovery evidence; no paid/live provider success is claimed. The existing run migration was already applied locally and no working records were seeded or migrated by this continuation. Arbitrary repositories, unreviewed curriculum blocks, media/assets/packages and automatic publication remain unsupported. See course-content-system.md and verification.md.

## Runtime log follow-up — 26 October 2026

Later log inspection confirmed MySQL stopped and local database requests refused, including failed-job inspection. At that checkpoint, the application was blocked on starting the existing service. MySQL has since been restored; see Main course-content acceptance below. The 500 fallback now renders without its database-backed footer; that improvement does not restore course/import/generation availability. See verification.md for current outage evidence and the separate earlier passing feature checks.


## Main course-content acceptance — 26 October 2026

The earlier MySQL outage has cleared (current public HTTP 200). Live configured AI generation now passes both CLI and authenticated Studio → queue → worker → existing builder, using a dedicated acceptance database. Each new draft contains two modules, four lessons, two quizzes and a capstone project. History exposes actual category/validation/quality findings and safe expansion/retry controls.

The older failed working expansion was backed up and recovered in place: three sections, ten preserved lesson IDs/original texts, three quizzes and twelve questions, still unpublished/unapproved. Every lesson retains the full verified source notice. The dedicated worker is enabled and active with user lingering. Current full suite: 332 tests / 1,602 assertions. Strict provider schemas, shared quota, ownership/history/edit preservation and exact verification limits are documented in course-content-system.md and verification.md. This supersedes the earlier live-AI and runtime blockers; human review, additional sources, dependency advisories and authenticated Git delivery remain separate gates.


## Direct course authoring — 26 October 2026

At the user's request, three original courses were created directly in `bootkode_recovered` for the authenticated super-admin: Build Your First Responsive Website (ID 4), Spreadsheet Skills for Better Business Decisions (ID 5), and Digital Marketing: Plan, Create and Measure Your First Campaign (ID 6). Each contains three modules, nine substantive lessons, three four-question quizzes and one 100-point capstone with a real manual-review criterion. Original course covers, a tested reference website ZIP, a fictional CSV and a campaign worksheet exist in public course-material storage. These are working drafts, not acceptance fixtures or published courses.

The two pre-existing courses and learning/wallet/certificate records were backed up/fingerprinted and verified unchanged. Cases and figures are explicitly fictional teaching examples. Mechanical quality labels are disabled on the new drafts pending editorial review. The quality scanner now parses real markup and excludes code examples/plain-text copies; the course outline follows curriculum order rather than creation time. See verification.md for exact evidence.


## Assessment authoring in the lesson — 26 October 2026

Assessment authoring now has one visible context inside the course builder's Assessment tab. Removed the separate-workspace link and standalone authoring mode; existing named lesson-authoring URLs authorize the editor and redirect to the correct course/lesson/tab. Creating/editing assessments and managing questions or project criteria stay in the lesson. Keyed view transitions repair a browser-only stale-list defect when opening forms. Assessment records, grading, learner attempts and the learner assessment route are unchanged.
## Original imported-course editorial revision — 26 October 2026

Courses 1 and 2 were revised directly in the working application after inspecting their real curricula and confirming no learning/financial history. Practical Algorithms with JavaScript now has 3 modules / 11 lessons / 3 five-question quizzes / one marked capstone. JavaScript Data Structures: Arrays and Objects has 3 modules / 13 lessons / 3 five-question quizzes / one marked capstone. Both include original worked explanations, practice feedback and actual downloadable reference/verification kits. Corrected binary-search return format, duplicate-index pairing, quantity/name inventory rows, repeated-letter counting and copying/complexity claims; replaced ambiguous old quiz answers.

Existing course, section, lesson, assessment and question identities were retained; old slugs and source-run revisions/notices were preserved. Two foundation lessons, two data-structure sections, three data-structure quizzes and two capstones were added. Other courses and learning/payment/certificate records are unchanged by fingerprints. These remain unpublished/unapproved drafts with public mechanical endorsements disabled; human editorial acceptance and external-link checks remain release gates. See verification.md for executable and browser evidence.

## Groq integration and log review — 27 October 2026

The existing Groq provider is enabled and passes live plain/structured requests. Added an explicit administrator connection test and operator command, provider-specific safe failure guidance and a current-role guard for mentor Livewire requests. Existing mentor/course-generation/expansion services retain server-side keys, authorisation, quotas and draft review. No working course was generated or replaced by verification.

The 137 extra storage/logs files were historical verification captures and a worker console capture, not daily Laravel rotation. They are SHA-256-verified in private storage/app/diagnostics/legacy-logs-20261027.tar.gz. Only laravel.log remains; active worker console output uses journald. Application logging explicitly selects single. The latest local application failures were queue-worker MySQL connection refusals during startup; a current SQL query, login HTTP response and running worker verify recovery. Earlier testing warnings exercise expected refusal paths. No log history was erased.


## Q&A and peer participation — 27 October 2026

| Confirmed gap | Implemented behavior |
|---|---|
| Q&A options were manually JSON-encoded despite an array cast; nested prompts/criteria and type scope were incomplete | Versioned object metadata, bounded validation and 100% evaluation weights, locked author context, typed owned topic actions and existing atomic authoring operations |
| Topic configuration did not create real learner participation | Persisted distinct original responses, frozen instructions/limits, explicit post-submission sharing, same-topic participation eligibility and private-course peer feedback |
| Approval settings had no connected visibility workflow | Scoped sharing/feedback approval, reasoned rejection/hiding, stale-decision refusal, retained history and exact replay handling |
| New visibility must not expose grading/history or make peer marks official | Explicit learner sharing, safe board projections, private pending feedback and original grading guidance; existing instructor review remains the only mark/reward boundary |
| Enrollment expiry could strand an owner's sharing control | Owner withdrawal through retained personal results without reopening lesson/peer access |
| Navbar displayed an already escaped ampersand | Plain-text title normalization with escaped output and a markup-injection regression check |

This supersedes earlier Q&A/peer-participation backlog entries for newly configured versioned lesson topics. Older text-only attempts retain their original private behavior. No schema migration, new dependency, public forum, automatic file/code grading, working-record mutation or external notification delivery is introduced.


## Notification delivery continuation — 27 October 2026

The existing JobAlert model had no backing migration, while community moderation only reported replies unavailable. Both now persist real owned records: original staff replies with author/time, deterministic native portal notices, saved alert criteria and unique job-match receipts. Reply/source/notice and alert/receipt/clock changes are transactional; replay, rollback, current ownership/role, public visibility, explicit salary currency, hidden salaries, closed deadlines and stale preference checks have regression coverage.

Email is opt-in and distinct from portal delivery. Current source/account/preferences are rechecked by the queued job; quiet hours/weekend settings defer transport. Array/log delivery is unavailable, provider failures are generic and a successful transport call is not called mailbox delivery. Central preference saving now merges locked current keys and the native frequency form validates correctly. Missing legacy test-notification classes have been replaced with an explicit unavailable response. See notification-delivery.md for operator and forward-migration details.

The additive migration was tested in dedicated databases before backed-up local application; existing working-record fingerprints and all original migration rows were preserved. Exact automated/browser evidence is in verification.md. Scheduled job delivery remains disabled. Other review/reminder/achievement stubs, live mail/scheduler acceptance, historical-data/account-lifecycle work, dependency advisories and other release gates remain open.


## Learning delivery and reproducible installation — 27 October 2026

The active CBT workflow uses Assessment and recorded attempts, while the broken reminder stub referenced the separate legacy CbtExam model. Delivery now derives recipients from actual enrollments, published/approved course scope, supported questions, stored deadlines, attempt eligibility and current preferences. Manual result finalization, reconsideration and correction create transactional private notices. Original assessment/credential/reward history stays authoritative. Durable learning receipts make replay safe after notification deletion.

Course review reminders now use the correct model namespace and real completed enrollment/review state. Unsubscribe GETs are read-only confirmations; signed, expiring, record-bound POST confirmation keeps CSRF protection. Native review forms had a nonexistent review_text field and mutable review context; actual comments and scoped locked writes now work. Recorded achievements use real aggregate percentages/completions and appear only in owned history. See verification.md for automated/native-browser evidence and its limits.

Real CI exposed 5,908 tracked vendor files and committed generated bootstrap manifests. That partial installation hid missing framework classes locally and failed package discovery in clean environments. Generated dependency/manifests were untracked with local files preserved, and normal locked installation now passes the application CI job. A compatible 6.x parser backport resolves the npm advisories. Six Composer advisories remain an unsuppressed release blocker.

The read-only local historical inventory found zero references/files in the known public résumé/feedback/support attachment locations, zero submitted assessment sessions requiring snapshot review, zero unmatched submitted written answers and zero duplicate keyed lesson/quiz point-reward groups. Two active working accounts were preserved. This is current-snapshot inventory, not universal historical reconciliation or account archival. Real mail/scheduler/worker/provider/backup acceptance, other legacy families/themes/editors/assistive technology, unsupported product promises and editorial/legal decisions remain.

## Nontechnical and soft-skills courses — 28 October 2026

Created five actual working drafts, IDs 7–11: Workplace Communication; Time Management; Teamwork and Collaboration; Customer Service Essentials; Critical Thinking and Practical Problem Solving. The batch contains 15 modules, 30 original lessons (approximately 10,330 words), 15 four-question quizzes (60 MCQs with explanations), and five 100-point capstone criteria. Each course has an original cover, a four-page printable PDF workbook and an editable plain-text version. All lessons include a goal, explanation, worked scenario, practice and model feedback. Examples are explicitly fictional; no real customer contact, paid software, coding, fabricated learner achievement or promised employment is involved.

Soft Skills and Customer Service categories were resolved through the existing service. Courses are free drafts, unpublished and unapproved, with public mechanical endorsements disabled pending human review. Existing courses, categories, source runs, learning history, wallets and certificates were preserved and compared against private backups. This changes actual course records/materials, not application software or the public availability rules.


## Course editorial audit — 28 October 2026

All 10 saved courses (81 lessons) have an editorial audit and prepared corrections. Repeated imported legal/challenge appendices are moved out of lesson reading; genuine source notices remain attached materials. Live application is blocked by MariaDB system-tablespace corruption. See [the course audit](course-content-audit-20261028.md) for exact scope, evidence and pending checks.

Database follow-up: all 6,143 regular files were preserved in a separate physical copy. Recovery modes 1–6 on an isolated copy failed at system-space page 0. Course edits remain prepared and unapplied; see the linked audit for preservation paths and recovery limits.

## Personalised learning ecosystem — 2 November 2026

The [implementation ledger](learning-ecosystem/implementation.md) maps the transformation brief to the existing architecture. Reuse the current AI provider, learning profiles, staged course-generation runs, assessment snapshots, certificate eligibility, wallets, notification receipts and institution systems. Technology-specific heuristic diagnoses and broad fallback recommendations are existing limitations, not verified competence or cross-discipline matching.

The first implementation slice adds a private structured learning-profile journey at `learning.profile`. It extends `ai_learning_profiles` with optional category/custom interests, self-reported skills/courses/experience, a starting level and learning preferences, plus explicit completed/skipped timestamps. Registration leads to verified setup; existing learners can skip, return and edit from the dashboard, coach or Learning Hub. Only the goal is required. There is no provider call, competence award, enrollment, payment or certificate mutation in this journey.

Still outstanding: real optional diagnostics, evidence-correct coach projections, catalogue-backed matching/prerequisites, persistent roadmaps, demand grouping/admin digests and learner-safe generation/enrollment orchestration. The overall ecosystem is not complete. Working-database connectivity/restoration and current dependency advisories remain release gates; see verification.md.

## Career intelligence audit and implementation — 2 November 2026

The [career extension ledger](learning-ecosystem/career-intelligence.md) maps the new brief onto the existing job, private-application, resume, portfolio, interview and mentorship domains. New work supplies reviewed requirement contracts, a private evidence review ledger, current eligibility checks, an integrated Career Centre and provider-backed AI drafts/guidance. Self-reported knowledge, named certificates, assessment results, verified assertions and employer decisions are deliberately distinct. Legacy unreviewed listings are labelled unknown and retain their prior application flow; reviewed mandatory requirements are enforced in the real submission service.

External vacancy search previously used random percentages, invented popularity counts, credential-bearing failure logs and cross-user cached saved/open flags. These are corrected with bounded server-side Adzuna search, safe projections/logging, original provider destinations, per-advert source attribution and truthful external-opening state. Provider descriptions can be snippets; they are not silently promoted into complete, authoritative eligibility contracts.

Persistent job-to-skill roadmaps, automatic missing-course demand/generation, richer project/assessment recommendations, employer verification/consented candidate discovery, designated career counselling and employment-outcome analytics remain unfinished. Existing CVs are not newly represented as verified professional histories. No employment, accreditation, income or employer-acceptance guarantee is introduced. Working-database migration, live-provider/licence checks and the existing dependency security gate remain separate release requirements.

## First deployment and premium app audit — 2 November 2026

Current deployment assessment: **71/100, blocked**. Verified code/runtime is Laravel 12.70.2 and the compatible Socialite/JWT set; locked Composer and npm audits report zero advisories. Host cron/runtime, current remote CI, private off-host backup/file/key restoration and provider staging acceptance remain required. The readiness score is a checklist assessment, not a capacity/security guarantee. See [the full assessment](deployment/production-readiness.md).

Implemented: safe production debug/diagnostics, reproducible environment/runbooks/preflight, bounded queue alternatives without mandatory Redis or persistent workers, stage/row recovery and duplicate controls, safer newsletter/API/media IO, conditional editor assets, owned summary pagination, and reliable explicit offline storage/acknowledgements/access checks. Original payments, enrollments, issued certificates and course records are retained. The current database recovered 138 tables / 605 rows and 237 foreign-key checks; two independent restores of the migrated snapshot matched 139 tables / 607 rows. No production deployment or live-provider success is claimed.

The [app experience milestone](app-experience-milestone.md) identifies concrete UI/performance/offline defects and delivered fixes. The existing responsive shell is retained. Remaining work includes larger real-data query profiling, route-specific chart loading, broader account/admin/accessibility/theme acceptance and real slow-network/device/PWA acceptance. The entire nine-phase transformation and earlier career C2–C4 roadmap are not marked complete.

## Premium app continuation — 3 November 2026

[Milestone 2](app-experience-milestone-2.md) closes the identified route-specific chart-delivery gap and the visible learner-progress N+1 path. The always-loaded authenticated dashboard entry is 5,312 bytes instead of 213,564 bytes; Chart.js is a 210,009-byte route asset used by 19 chart views. The six visible course cards use a fixed six-query lesson/progress graph in a dedicated test fixture, upcoming lessons reuse it, study streak uses one bounded query and dashboard reads no longer create gamification state.

Analytics/tasks/achievements/announcements/career/mentorship/reviews/wishlist/system status now fail as individual visible panels while reported exceptions remain available operationally. No working learner fixture was added: the restored snapshot currently has zero course enrollments and zero lesson-completion pivots. The later completion milestone closes the synthetic learner journey, course assessment graph, layout-shift, theme/contrast and supported dependency work; physical-device PWA, field Core Web Vitals, assistive-technology and live-provider acceptance remain open. The release assessment stays blocked.

## Premium app completion — 3 November 2026

[Premium app completion](app-experience-completion.md) closes the repository-controlled continuation items without modifying working learner records. It applies theme/sidebar state before first paint, scopes MathJax and consented analytics, adds one install/update PWA lifecycle, bounds the dense assessment result graph, provides private independent lesson notes/bookmarks, and makes enrollment completion/certificate issuance atomic and replay-safe. A dedicated `_test` browser fixture proves note/bookmark persistence, assessment resume and passing submission, next-lesson progression, course completion and certificate visibility.

The final loopback browser run passes 32 authenticated responsive states at 360–1920px. Maximum observed CLS is 0.0544; 390px and 1440px checks find no duplicate IDs, unnamed buttons, unlabeled fields or undersized tested targets, and all five theme text/accent samples exceed 4.5:1. These controlled measurements are not field RUM, physical-device or full screen-reader certification. Live mail, Paystack, OAuth, AI, external media, hosting, encrypted off-host restoration and remote CI remain release gates; no production deployment is claimed.

## Learner project portfolio and showcase — 4 November 2026

The existing authenticated portfolio builder and `portfolios` records are retained. Verified student accounts can create, edit, reorder, duplicate privately, export and delete their own projects. New projects default to `visibility=private`; publishing is an explicit field choice and legacy `is_public` values alone do not make a project public. Demo and source links accept only HTTP(S), while project and profile text remains escaped.

There was no existing public account-profile route: the current profile surface explicitly reports that no public link is available. The smallest consistent public surface is therefore `portfolio.public` at `/showcase/{slug}`. A valid published project slug opens that learner's showcase only when the owner is active and has Public profile visibility; the response includes only that owner's explicitly published projects. There is no portfolio directory, numeric profile lookup, private-project fallback, or new download route. Working records were not migrated or rewritten during implementation.

## Dashboard shell refresh — 4 November 2026

Phase one of the requested dashboard redesign updates only the shared authenticated sidebar, header and mobile navigation treatment. It adds clearer role/workspace context, stronger active navigation, consistent action controls, repaired navigation-search empty-state logic and mobile drawer focus return. Existing destinations, role visibility, page interiors, records, enrollment, wallet and payment behavior are unchanged. Interior dashboard pages remain a later step and are not represented as redesigned by this phase.

## Role dashboard homepage redesign — 4 November 2026

Phase two applies one professional information hierarchy to the learner, instructor, mentor, content editor, affiliate ambassador, academy admin and super-admin homepages. Each role receives a clear priority, useful primary/secondary CTA, three recorded highlights, reporting controls, detailed operational sections and at least one role-relevant chart or graph. Existing named destinations and domain records are reused; no sample learner, result, traffic or revenue data is added.

The factual audit removed random mentor sessions/ratings/goals and unrelated-learner exposure, hardcoded editor traffic/sentiment/timing suggestions, estimated affiliate clicks/conversions, and default claims of healthy status/storage/queue/backups. Missing signals now say unknown, unavailable or not connected. Mentor names and outcomes are restricted to real mentorship relationships. The broader dashboard interior system, theme/screen-reader acceptance and live production analytics remain iterative work rather than a completed whole-application redesign.

Continuation on 5 November adds an always-present role workspace guide to all seven homepages. Each guide exposes four to six existing, authorised work areas and a three-step operating rhythm, so a new or low-activity account still has useful information and clear next actions before its metrics populate. The links reuse existing named routes and the copy describes capabilities only; no activity, result, health, revenue or learner outcome is fabricated.

The content-depth follow-up adds four role-specific data-explanation cards, a four-item practical checklist and three supporting resources per dashboard. The explanations distinguish enrollments, lessons, submissions, course states, reviews, sessions, publishing records, referrals, commissions, credentials, tickets, activity logs and stored financial records from forecasts or inferred outcomes. Click analytics remains explicitly unavailable, portfolio privacy remains explicit and mentor information remains relationship-scoped.

The visual-depth follow-up replaces the flat homepage treatment across all seven roles with a theme-aware hero, live Lagos-time/browser-status strip, high-contrast priority block, semantic colour rails, multi-tone metric/work-area/briefing cards and restrained hover/focus feedback. The status strip describes only client-observable state and the account privacy boundary; it does not claim provider or platform availability. Static decoration and interaction feedback use the existing token system, with no gradient, ambient animation, fabricated signal, new dependency or authorization change.

## Dashboard profile account centre — 9 November 2026

The legacy profile interior mixed nine local tabs, inline animation, Vue-only directives, password controls outside forms and certificate actions that were not implemented by its Livewire component. It also exposed a cache action that could clear the application cache while describing it as account-local, displayed a hard-coded session count, and presented two-factor authentication as a working toggle without changing any state. Those controls and claims are removed.

The rebuilt profile keeps real personal, professional, learning, saved-resource, wishlist, appearance, privacy, session and account actions. Password and session mutations require the current password through labelled forms. Deactivation now also requires the current password; the existing guarded deletion service behavior remains intact. Every Livewire request rebinds the account from the authenticated session, enum and boolean settings are validated, wishlist deletion starts from the authenticated relationship, and exports derive only the current account. The edit route now honors its existing `?mode=edit` contract. No enrollment, payment, certificate, portfolio-publication or working-database behavior changed.

## Enterprise hardening — 17 November 2026

Blog, page, content and newsletter administration now share an explicit `PublishingAccess` role matrix. Route middleware is the first boundary and persistent Livewire boot authorization is the action boundary, so a hidden menu or an old component snapshot cannot authorize a mutation. Blog image upload requires a verified super admin, academy admin or content editor, is throttled, and no longer returns exception details. Categories, settings, SEO, analytics and other privileged surfaces retain their narrower advertised roles.

Page analytics no longer estimates visitors, sessions, traffic sources, conversions, revenue, device share or Core Web Vitals. `PageAnalyticsProjection` exposes stored lifetime counters and recorded publishing activity; unavailable event-level signals are labelled explicitly. Mock interviews record only responses, completion rate and available response timing. Technical, communication, confidence and overall scores remain null until a reviewed assessment supplies them.

Laravel's active scheduler is now declared only in `routes/console.php`; the unused legacy console kernel was removed. Newsletter, gamification, review analytics, withdrawals, job alerts, CBT reminders and review reminders appear in the active schedule. Withdrawal processing remains disabled by default. Laravel is locked at 12.73.0 and affected Symfony components remain on their compatible patched lines; the unsuppressed Composer audit reports no advisories at this checkpoint.

## Context-aware AI form assistance — 25 November 2026

Authorized course, lesson, section, blog and announcement authoring now has one reusable server-side AI drafting workflow. It uses actual form context, strict structured responses, bounded output, a separate usage quota and explicit preview/apply controls. It preserves existing values unless replacement is confirmed and does not save, publish, approve, assign ownership or alter protected commercial fields. Blog category suggestions can resolve only existing active categories. Provider failures and disabled configuration leave the underlying forms usable.

No student records, results, testimonials, usage statistics, payment outcomes or operational facts were added. No working-database migration or business-record mutation is required. Newsletter templates and fields absent from the current course/blog models remain out of scope instead of being represented by invented storage or unsafe raw-HTML generation.

## Course learning experience redesign — 26 November 2026

The enrolled course page now behaves as a learning workspace rather than a general dashboard. A focused top bar, course-progress context, expandable module map, readable lesson article, explicit completion/navigation controls and account-owned learning tools use the existing BootKode design tokens and Livewire stack. Desktop curriculum collapse is a presentation preference only; mobile navigation remains a focus-trapped drawer. The lesson title is the sole primary content heading.

All displayed completion, unlock, duration, assessment, resource and resume states continue to come from the existing course graph and owned records. The redesign adds no sample lessons, inferred results, decorative discussions or fake AI actions. Existing AI coach access is linked only because that authenticated capability already exists. A published lesson with no content or media shows an honest unavailable message.

No schema migration or operational-database mutation is required. Enrollment and lesson authorization, assessment pass gates, explicit offline downloads, historical enrollment compatibility, certificate issuance and named route contracts remain unchanged. Final test/browser evidence is tracked separately in `verification.md`; no production deployment is implied by the local implementation.

Selection follow-up on 27 November replaces the nested sidebar event with the existing canonical course URL plus `lesson` query. An unlocked lesson therefore remains selectable through ordinary navigation at mobile and desktop widths. A published course with no published learner-visible lessons now says that lessons are unavailable instead of presenting “No lesson selected” and a map action that cannot succeed. Draft lessons remain unpublished; the fix does not silently publish course content or weaken section locks.

The operational **Critical Thinking and Practical Problem Solving** course was separately corrected after its six complete lessons were confirmed to have null publication timestamps. Their original rows were backed up privately before lesson IDs `79`–`84` were published in one guarded transaction. This was a targeted content-state correction for that already published and approved course, not a change to the learner access rule or a bulk publication of draft lessons.

Lesson documents and course resources now invoke the existing authenticated file viewer as a bounded in-page popup, matching lesson images, audio and video. The lesson remains visible behind the modal at mobile and desktop widths; opening a PDF no longer replaces the learning workspace or creates a separate browser tab. The original download remains a separate explicit action, and the viewer repeats the existing file authorization checks.

The lesson article's **Previous Lesson** and **Next Lesson** actions now bubble their navigation requests directly to the owning course workspace. Previous still records elapsed lesson time before moving; Next still passes through the existing assessment, completion, section-unlock and progress rules before selecting the following lesson. Successful navigation updates the canonical `lesson` query and focused lesson heading without reloading the dashboard shell.

## Universal in-browser document viewer — 27 November 2026

The previous resource experience mixed direct downloads, browser-native media URLs and page-specific preview behavior. The new viewer centralizes real stored lesson/course files, learning materials, assessment submissions and support/feedback attachments behind source-specific authorization. It does not expose storage paths, infer access from menu visibility or make a public URL from a private attachment. View and Download both repeat the same current-user domain check.

Reliable browser previews now cover PDF, DOCX, PPTX, XLSX, CSV, Markdown, plain text, supported images, audio and video. Legacy DOC/RTF/PPT/XLS remain downloadable with an honest conversion-needed explanation. There is no claimed browser renderer for EPUB or an invented blog-attachment domain where no such persisted relation exists. Existing external links remain external links.

No schema migration or working-database rewrite is required. Rendering dependencies are format-scoped through dynamic imports. The largest optional PPTX, PDF worker and XLSX payloads remain material performance costs, so production field timing and representative large-file acceptance remain release checks rather than being inferred from local fixtures.
