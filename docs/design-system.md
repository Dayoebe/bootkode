# BootKode design system

Learn. Build. Grow. Education comes first; use factual course content, clear next actions and restrained editorial hierarchy.

## Identity and tokens

Keep the established navy/teal identity and existing Sora headings / Manrope body fonts (system fallbacks, Google Fonts `display=swap`). Navy `#0f172a` anchors navigation and primary emphasis; teal `#0f766e` is the light-theme action color; mint `#8fe388` is reserved for emphasis on navy. White/slate surfaces separate content. Success, warning and danger convey meaning with accompanying text/icons. The logo remains unchanged. Its older violet/blue monogram is not a usable full-interface palette; the restrained navy/teal already established in the product provides accessible action and surface pairs without recoloring the asset.

`resources/css/tokens.css` is the authoritative shared token file. `app.css` retains existing theme RGB variables for light, dark, sepia, ocean and forest compatibility. Tailwind 3 config exposes semantic RGB colors; do not migrate to Tailwind 4 syntax. Semantic action foregrounds must be paired with their backgrounds, particularly in dark mode.

Use 4px-based spacing, 44px standard control height, 8px control/panel radius, restrained panel shadow, 1240px public content width and responsive 16/24/32px gutters. Body is 16px with 1.6 line-height; compact metadata remains readable at 12–14px. Page titles use 24–36px; only public display headings reach 48–64px. Tables use tabular numerals where amounts matter.

## Components and contracts

- Existing `primary-button`, `secondary-button`, `danger-button`, `text-input`, `input-label`, `input-error`: stable Blade APIs, semantic styles, overridable attributes. Primary/danger retain default submit type; secondary defaults to button. Label inputs explicitly; connect error/help IDs using `aria-describedby` and expose `aria-invalid` for invalid fields.
- `ui.page-header`: title, optional description/eyebrow and action slot, one primary page heading.
- `ui.panel`: reusable content surface, optional heading/action slots.
- `ui.empty-state`: title, explanatory copy and optional recovery action.
- `ui.flash`: escaped session feedback with live status announcements.
- `course-card`: public published course summary using actual price/category/lesson counts, no fabricated ratings or outcomes.
- Existing modal: dialog semantics, labelled title, Escape, focus trap and focus return; do not add another modal library.

Prefer props for variants and slots for content. Keep static UI in Blade and server interactions in Livewire. Never infer authorization from disabled/hidden controls. Add `wire:loading` and `wire:target` to expensive actions; destructive actions require explicit confirmation. Named routes are mandatory for internal destinations.

### AI Assist

Use the shared `ai-assist.button` beside, never inside, a field label. The shared AI Assist review dialog owns the generated preview, loading/unavailable/error states, selection controls and replacement confirmation. Appendable non-empty fields show explicit **Add after existing content** and **Replace existing content** choices; append is the default and the preview states that existing content will be kept. Rich-text previews render only server-purified semantic headings, paragraphs, lists and basic emphasis. The dialog uses the existing semantic action/surface tokens, Livewire-owned Alpine focus trap, Escape dismissal, focus return and live status announcements. On small screens it is a bounded bottom sheet; from `sm` it is a centered modal. Generated content must stay visibly provisional until the editor selects Apply, and applying must never imply that the form was saved or published.

## Accessibility and responsive behavior

Provide skip links, visible focus, semantic landmarks, labelled icon controls and text alongside statuses. Respect reduced motion globally; remove ambient decorative animation. Mobile drawers must close on Escape and return focus. Tables scroll within an explicitly bounded container rather than causing page overflow. Grids collapse at Tailwind's established 640/768/1024/1280 breakpoints; verify 390/768/1024/1440 widths. Do not hide overflow merely to conceal a broken layout.

Focused authenticated workspaces such as a course lesson may simplify the top bar, but must not remove the role-filtered dashboard navigation. Keep the standard desktop sidebar and mobile bottom navigation; the course map is a learning control, not a replacement for account-wide menus.

Avoid gradients/glass/oversized cards as the default pattern. Do not override Tailwind color names by substring selectors. Migrate repeated patterns through shared classes/components rather than adding another layer of `!important` rules. Context-specific exam/certificate print layouts remain deliberate exceptions.

## Operational forms and previews

Career/community/template management use the shared page heading and escaped `ui.flash` feedback (including the existing `message` session key). Tabs use explicit semantic accent utilities and bounded horizontal scrolling. The shared modal accepts an optional `model` property to entangle a Livewire boolean; focus trapping, Escape and return remain shared behavior. Existing community/job dialogs use the same Livewire-owned Alpine focus behavior. Community form labels connect to inputs and error descriptions.

Certificate print styling is an intentional document-specific exception to interface tokens. Saved designs accept literal hex colors and the renderer's DejaVu font families, never custom CSS, HTML or remote font URLs. Previews use an isolated sandboxed document and visibly state that no credential has been issued.

## Institutional, marketplace and mentorship surfaces

Root marketplace/institution/mentorship pages use the shared page header, factual definition-list metrics and escaped live feedback. Nested marketplace panels own secondary headings; standalone mentor profile/code-review pages provide their own primary heading. Business and management navigation scroll within their container on small screens. Existing institution and mentorship dialogs use the Livewire-owned Alpine focus plugin, modal semantics, Escape dismissal and focus return. No additional Alpine runtime or modal dependency is introduced. Rate labels use the actual NGN wallet currency. A resource without published content displays its unavailable state instead of a placeholder link.

Legacy interior cards and forms still contain older utilities; root consistency and representative keyboard/layout acceptance do not constitute complete visual or screen-reader acceptance of every legacy interior state.

## Course learning workspace

The enrolled lesson route uses a focused shell rather than dashboard chrome. Its compact top bar provides a named return to My learning, while the curriculum, lesson and contextual tools use the existing semantic surfaces, 8px radius, restrained shadow and navy/teal action tokens. The lesson title is the page's primary heading; the course title remains supporting context. Desktop curriculum can collapse to a factual progress rail and persists that presentation preference locally. Mobile uses a trapped course-map drawer with Escape and focus return.

Long-form lesson copy is capped at a readable 46rem measure with 1.8 line height. Semantic headings, lists, links, quotes, figures, responsive media, scroll-bounded tables, inline code and dark code blocks share one `.bk-lesson-prose` contract. Code-copy controls are progressive enhancement and never obscure the underlying code. Authored `.callout` elements support neutral, warning/important and tip treatments without substring colour overrides. Existing media, assessments and attachments retain their current domain components.

Private notes and bookmarks sit in a separate contextual Livewire panel on wide screens and follow the lesson on narrower screens. Every control is labelled, touch sized and exposes request/status feedback. When a published lesson has neither readable content, media nor assessments, the reader shows an honest unavailable state rather than placeholder teaching material.

Mentoring primary controls use the shared `bk-button` / `bk-button-primary` foreground/background pair. Undefined legacy accent utilities were replaced with semantic utilities, and mentoring overview/analytics metric cards use bounded surfaces rather than bright gradients. Shopping/session feedback can pass persistent locked component messages into `ui.flash`; session-backed calls retain the existing component API.

## Support and authoring continuation

Help/support and staff response screens use the existing page header, panel, labels/errors, flash feedback and shared modal. Ticket history renders actual status and responses; no invented response-time promise appears. New attachment copy explains the real owner/support access boundary. Course sharing uses the shared modal instead of an out-of-scope Alpine variable, and its navigation is horizontally bounded. The course builder owns a primary heading, wraps tablet actions and reuses shared primary controls. Affiliate tool navigation and narrow input/action groups stay inside their containers; analytics filters wrap with explicit accessible names. These are targeted improvements, not complete visual acceptance of all legacy interiors/themes.

## Learning analytics and rewards

The rewards and analytics surfaces use shared headers, panels, form primitives, bounded navigation and factual definition-list metrics. The reward balance copy distinguishes virtual coins/gems from the NGN wallet. Analytics displays recorded data and missing-result states, with labelled filters, persistent goal feedback, accessible chart descriptions and a bounded data-table alternative. Charts use existing theme variables and disable animation. The CBT submission dialog reuses the shared modal; answer radios remain keyboard-accessible with visible peer focus rings, and hidden warning content no longer owns a primary heading. Exam layouts remain a deliberate focused-workflow exception to the standard dashboard surface.

## Course Content Studio

The authoring studio uses the dashboard layout, shared page heading/panels, labelled forms, associated inline errors, visible asynchronous status, bounded history table and the existing course editor link. Import preview explicitly shows the selected path, source revision, attribution/licence and content limitations before import. Generation/unavailable/progress states use text and do not imply review or publication. Queued work is presented as real status, not a simulated completion animation.


## Lesson assessment and review surfaces

Lesson assessment workspaces and personal results use shared page headers, panels, buttons and status regions. The embedded component owns an h2; its full workspace owns the page h1. Choice labels are touch-accessible, multiple selection has explicit exact-set guidance, written responses have labelled limits and autosave feedback, and pending/final results use text status instead of an invented percentage. Only server-accepted results publish a pass. Instructor score fields expose original bounds and associated errors; feedback is plain text. Submission, instructor review and personal results reuse the shared trapped dialog with Escape/focus-return behavior. Legacy CBT authoring interiors retain their existing styling; these changes do not certify every editor/theme.

## Structured question authoring and interaction

The lesson assessment authoring workspace reuses the existing tokens, page header, panels, controls, feedback and labelled errors. Its embedded form owns a secondary heading; the full workspace owns the page heading. Format selection is a labelled native control; complete pairs and ordered items replace decorative unsupported-format cards. Author actions wrap at small widths and do not depend on a third-party sorting library.

Matching uses labelled selection lists. Drag-and-drop adds bounded draggable choices to the same lists, with explicit keyboard alternatives. Ordering uses touch-sized Move up/Move down buttons plus explicit save. Learner, question and assessment moves preserve focus on the moved item; when a direction becomes unavailable, focus moves to its other enabled control. Existing navy/teal and Sora/Manrope conventions remain unchanged. This is targeted acceptance of these states, not certification of every legacy criteria editor/theme or assistive technology.

## Recorded mark review and correction

The review queue uses a labelled native status filter, existing page header/panel, wrapped controls and the shared trapped dialog. A correction is an explicit form with original score bounds, separate learner feedback and required reason; the publication control explains its immediate result/eligibility effect. Validation errors stay associated with the corresponding fields. Learner review requests and correction history use native disclosure elements inside the existing submitted-response surface. Plain-text reasons and decisions are escaped. A dashboard event restores focus to the updated response section after a request/decision, to the score input when opening a correction, and to its original control after cancellation/publication. No additional palette, component framework or Alpine runtime is introduced. Actual responsive/keyboard acceptance and limits belong in verification.md.

Dialog-opening controls retain focus during their loading state. The review trigger uses loading opacity rather than temporary disabling, allowing the shared focus trap to capture its original control and return there on Escape. Mutation submits still disable while saving and explicitly restore focus after their forms are replaced.


## Project and assignment file workflows

Project/assignment criteria forms use native submit forms and existing page headers, panels, labels/errors and buttons. Original file/word limits are visible to learners and reviewers. File controls explain private draft/submitted access, actual extensions, counts and the effective server size cap. Temporary upload progress has a status announcement; choosing a file and attaching it to the saved draft are separate explicit actions. Saved-file links show the original filename, readable size and unavailable state; drafts expose a touch-sized remove control. Small files show exact bytes. No palette, component system, animation or Alpine runtime was added.

Author copy/move actions retain the existing dashboard focus behavior. Completing an initial review returns focus to the queue filter when the pending row disappears. This extends the recorded-mark dialog contracts; targeted browser acceptance and its limits are recorded in verification.md.

## Authenticated workspace consolidation — 23 October 2026

The shared shell now uses a flat theme-aware surface, a 256px sidebar and an 80px persistent desktop rail from 1024px upward. Tablet/mobile use one trapped full-navigation drawer and five bottom destinations, including Menu; four destinations follow actual user roles. The page owns its primary heading. Existing navy/teal, Sora/Manrope, semantic tokens and public identity are retained.

`resources/css/dashboard.css` contains scoped layout/component rules and extends the same tokens through the `app.css` entry. `--bk-workspace-width` caps content at 1440px. `ui.table` gives tables a labelled keyboard-scrollable region; semantic column headers retain all data. Legacy forced color-remapping rules were removed after migrating their callers. Action backgrounds pair with `action.foreground`; no new UI framework or Alpine runtime is installed. Existing Font Awesome 6.5.2 is locally hosted with its licence for authenticated layouts. The unused global Flatpickr request was removed.

The feature migration standardizes panel radius/shadow, headings, filter names, icon-control names and focus/Escape behavior on existing dialogs. Admin quick actions reuse the shared modal. Public pages, printed credentials/resumes, focused CBT exams and unrouted game prototypes retain their deliberate layouts. Refer to `dashboard-redesign/page-checklist.md` and `verification.md` for state-specific acceptance and limits.


## Release continuation — 23 October 2026

Blog and résumé forms now bound narrow columns, wrap actions and share semantic Trix surfaces/toolbar rules. Interview navigation scrolls within its labelled region; analytics controls wrap. System-status panels share their Alpine scope, and mentorship dialogs reference their visible headings. Résumé export closes on Escape and returns focus. Uncollected satisfaction and unscored results use explicit text; reporting never generates random outcomes. Chart animation is disabled and trend data has a keyboard-accessible table alternative. See dashboard-redesign/continuation-report.md for checked states and limits.

## Course Content Studio acceptance — 26 October 2026

The Studio uses the actual `x-text-input`, `x-input-label`, `x-primary-button` and `x-secondary-button` primitives, plus `bk-input` for native selects/textareas and `bk-field-error` for associated errors. Workflow panels align at their tops. A component-owned locked notice announces queued actions without duplicating the dashboard's flash banner. History has a labelled keyboard-scrollable region, real content counts/status, review flags and the existing editor route. Responsive/browser evidence covers 390/768/1024/1440px; wider theme/assistive-technology acceptance remains separate.

## Server-error fallback — 26 October 2026

The standalone 500 page uses existing semantic surfaces/text, `ui.panel`, the shared button class, a skip link and one primary heading. It has no database-dependent shell, ambient animation, invented contact details or new palette. A recovery link uses the existing named home route.


## Course-content review controls — 26 October 2026

History retains the shared bounded table and existing semantic buttons. Rows show the real category, draft counts, safe validation messages and quality issues in native keyboard-operable details. Editor, quality scan and failed-stage retry remain available together; imported-draft expansion uses a clear native confirmation before queueing. These controls reuse the existing Blade/Livewire shell with no new palette, Alpine runtime or dependency. Authenticated layout and workflow checks cover 390/768/1024/1440px; live quality findings and generated-editor navigation are recorded in verification.md.


## Original course materials — 26 October 2026

The three new working drafts use original vector covers in BootKode's existing navy/teal/mint identity and the existing builder/assessment interface. Downloadable reference code, the fictional order CSV and the plain-text campaign worksheet are real files linked from the lessons. No interface palette, component system, animation or frontend dependency was added. The outline respects stored curriculum order.

Long course titles now remain bounded in the existing toolbar at tablet widths, with status controls allowed to wrap. Twelve authenticated builder/width checks for the three new drafts pass at 390/768/1024/1440px.


## In-context assessment controls — 26 October 2026

The Assessment tab uses a labelled region and secondary “Lesson assessments” heading inside the existing lesson editor. There is no extra workspace link or nested page header. Create/edit forms and question/project controls reuse the same panels and buttons in place, with keyed view transitions. All four lesson tab buttons retain accessible names when their visual text hides on phones. The builder retains its single primary heading.
## Revised original course materials — 26 October 2026

The two revised imported courses reuse the existing builder and inline Assessment tab. New original SVG covers use the established navy/teal/mint identity. Teaching text uses headings, runnable code blocks, traces and practice/feedback; source excerpts and full notices have clearly labelled disclosures in the stored lesson HTML. Download links point to real course-specific ZIPs. No component system, stylesheet, script runtime or frontend dependency was added. Trix presents the text through its existing rich-text editing surface.

## Visible AI connection state — 27 October 2026

Course Content Studio uses the shared ui.panel and secondary button for provider configuration, the mentor link and the administrator-only connection test. The button has an associated description and loading/disabled state; safe results use an atomic polite status announcement with the actual check timestamp. Configured and connection verified are separate statements. No credential field or new palette/runtime/component system is introduced. The mentor uses a configured label instead of claiming network readiness.


## Q&A authoring and participation — 27 October 2026

Q&A authoring uses native labelled forms, shared panels/buttons/feedback, bounded topic types, associated validation errors and explicit original-response/sharing guidance. Original response fields expose minimum counts/lengths and maximum per-response/total limits; saves and retained results use the established attempt interface. Private evaluation weights must total 100%. Topic type describes the exercise; explicit sharing controls govern visibility.

The participation page owns its h1, explains optional private-course sharing and separates peer feedback from official marks. Original topic titles replace internal question identifiers. Explicit share/withdraw controls use confirmation; feedback and moderation reasons use labelled native controls, associated errors and live status. Existing dashboard focus handling restores moved topic controls or the updated discussion/retained-response section; no new runtime, dependency or palette is added. The shared navbar normalizes escaped component-title input to plain text and escapes output once, fixing visible ampersand entities without allowing markup execution. Browser evidence and exact limits are in verification.md.


## Private replies and saved alerts — 27 October 2026

Community reply and saved-job-alert forms reuse semantic tokens, existing labels/errors/buttons and the shared trapped dialog. Reply text has a visible border/focus ring, character bounds and associated errors. Saved alert cards wrap controls, distinguish active/paused status in text and retain focus after a frequency change. Search sort controls use explicit ascending/descending values and accessible names; view controls expose their pressed state. Private text is escaped and generic portal notices exclude its body.

The existing preference page exposes the same two opt-ins and truthful unavailable email/test-delivery copy. Header action groups wrap on small screens, quiet-hour inputs have associated validation errors and the real native form retains current choices. This targeted extension retains older preference-page interior styles; it does not certify legacy push/SMS delivery or every theme. Actual responsive and keyboard evidence is in verification.md.


## Learning notices and confirmed preferences — 27 October 2026

Recorded milestones use the existing rewards panel/grid, bounded pagination, escaped names/descriptions and the owning account's data. New email/course-review preferences reuse native labelled controls, existing buttons/errors and the current semantic tokens. Written-review, correction and reconsideration textareas now have visible borders, padding and focus rings. The rewards page renders its local feedback block only when present, preventing a duplicate shell welcome message.

Unsubscribe confirmation reuses the public app layout, page header, panel and native POST form, with no CDN Tailwind runtime or extra component system. The existing course-review accordion has a named expanded-state control and pauses polling while the form is open; submitted comments use the actual saved field. Browser evidence covers native forms, actual results/history and four required widths. Legacy public assets/interiors, other themes and screen readers retain their documented acceptance limits.

## Soft-skills course materials — 28 October 2026

Five new original SVG covers retain BootKode navy/teal/mint and the existing card/authoring presentation. Lessons use descriptive headings and a consistent goal → concept → worked example → practice → feedback structure. Each course links to a printable PDF and an editable text workbook; the print document uses readable DejaVu Sans, clear headings and the established restrained colours. No stylesheet, frontend runtime, page layout or component framework was added. The existing inline assessment editor continues to contain quizzes and capstones.


## Course editorial audit — 28 October 2026

Teaching content belongs in the main reading flow; source/distribution notices belong in clearly named Course Materials. Practice workbooks are printable PDF plus editable text using existing material links. No dashboard palette, component framework or editor layout is changed. Current responsive acceptance is pending database recovery; see [the course audit](course-content-audit-20261028.md).

Database follow-up: all 6,143 regular files were preserved in a separate physical copy. Recovery modes 1–6 on an isolated copy failed at system-space page 0. Course edits remain prepared and unapplied; see the linked audit for preservation paths and recovery limits.

## Guided learning profile — 2 November 2026

The learning profile reuses `ui.page-header`, `ui.panel`, existing labels/errors/inputs/buttons and semantic navy/teal/theme tokens. Its three stages use a numbered native progress list with `aria-current`, searchable real category checkboxes and labelled optional fields. Errors are associated with their controls; array errors flatten to safe text, and asynchronous work/success uses live status. Headings receive focus after stage changes and save. Native fieldsets group category/format choices; touch-sized choices and wrapped actions support narrow screens. No dependency, palette, animation, dialog system or Alpine runtime is added. Self-reported knowledge and variable course language/format availability are explained honestly. Actual checked widths and remaining accessibility limits belong in verification.md.

## Career Centre and evidence review — 2 November 2026

The new learner and administrator workspaces reuse the shared page header, panels, semantic theme tokens, native labels/inputs/selects, buttons and status regions. Requirements use text labels for mandatory/preferred and supported/evidence-needed states; there is no invented employability percentage. Source excerpts use native disclosure elements. Claim/review/advisor forms use bounded text, associated validation feedback and explicit request/loading states. Existing dashboard focus handling targets the selected opportunity or review panel. The original application dialog retains its existing focus trap/Escape behavior, with a named close button and associated cover-letter/resume/eligibility errors.

The provider view removes fabricated match/popularity badges, adds literal per-advert Adzuna attribution at its published minimum dimensions, retains safe provider links and does not mark a provider visit as an application. No second Alpine runtime, palette, UI framework or application dependency was added. Responsive and interaction evidence, including the exact external-provider stubs and remaining accessibility limits, belongs in verification.md.

## Offline and authoring reliability — 2 November 2026

Existing shared tokens/components/sidebar/bottom navigation remain authoritative. Trix styles load only with authoring views. Course outline fields now shrink inside their panel, section controls stack within the narrow outline, new lesson input/errors have explicit associations, and the active lesson uses semantic action foreground/background. Lesson save feedback is scoped to that editor so the shell's login welcome does not repeat.

The dashboard's network status uses existing feedback styles and distinguishes downloaded reading from actions requiring the server. Enrolled course pages place the selected lesson workspace before secondary course information; explicit offline-pack controls remain available in a collapsed, keyboard-accessible disclosure. On mobile, the lesson reader uses a compact sticky course-map bar, hides the global bottom navigation, keeps lesson text ahead of secondary status and private-note tools, and places completion controls after the content. The standalone offline reader retains its deliberate static-document styling: one primary lesson heading, course chooser, a skip link, visible focus, labelled/touch-sized native lesson disclosure/navigation, safe-area spacing and explicit local/pending/confirmed states. These reuse the established navy/teal/neutral identity; no UI library, second Alpine runtime, ambient animation or replacement palette is introduced. Responsive screenshots and exact browser/keyboard/theme limits are in the app milestone and verification report.

## Partial dashboard failure — 3 November 2026

Secondary dashboard panels use `ui.widget-unavailable` when their loader fails. The component is a normal semantic panel with a secondary heading, polite status semantics, factual preservation copy and a touch-sized retry control. It neither substitutes zero values as successful data nor exposes exception details. The primary learning workspace stays present. This extends the existing panel/button/focus system; it adds no palette, animation, dialog pattern or frontend runtime.

Chart views request the chart entry through Livewire assets. Non-chart routes do not render an empty chart shell or download Chart.js. Existing empty-chart states remain text-labelled, keyboard-neutral content and now construct their label without interpolated HTML.

## Premium shell stability and install prompts — 3 November 2026

Theme and desktop-sidebar state are applied from saved preference in the document head before the dashboard shell paints. Conditional Alpine content that starts hidden uses the shared `[x-cloak]` rule; it must not flash conflict, save-state, submenu or editor panes before hydration. New colors continue to use semantic RGB variables. Ocean and forest accent values are chosen so the tested text/accent pairs remain above 4.5:1 in light, dark, sepia, ocean and forest themes.

The shared PWA prompt is a factual install/update status surface, not a promotional modal. It uses existing panel/button tokens, a polite live region and explicit dismiss/install/update actions. The browser-native install event remains authoritative; unsupported browsers receive no false install claim. Service-worker updates wait for the user's update action rather than forcibly interrupting active learning. See [premium app completion](app-experience-completion.md) for controlled responsive/contrast evidence and the physical-device limit.

## Project portfolio and showcase — 4 November 2026

The learner manager and public showcase reuse `ui.page-header`, `ui.panel`, `ui.empty-state`, `bk-button`, `bk-input` and semantic content/surface/line tokens. No project-specific palette, JavaScript runtime or component library is introduced. Form fields have persistent labels, associated validation messages, explicit private/publish choices, polite status feedback and touch-sized keyboard-operable controls. Project order uses named buttons instead of pointer-only drag interaction. Public cards render descriptions with preserved whitespace as escaped text and label external demo/source actions directly.

## Dashboard shell refresh — 4 November 2026

The authenticated shell uses the active dashboard theme across the entire workspace. Sidebar background, nested surfaces, borders, text, muted copy and accents alias the same semantic variables used by the header and content area; light mode therefore stays light, while dark, sepia, ocean and forest apply consistently without a separate navigation palette. The shared header groups page context, workspace search, notifications, chat, quick actions, theme selection and the account menu. Page views continue to own the single primary heading; the header title is supporting context.

Desktop navigation remains collapsible from 1024px, while smaller screens use the existing five-destination bottom bar and a trapped drawer. Drawer open moves focus to its close control; Escape, the backdrop and the close control dismiss it and return focus to the opener. All shell controls retain the 44px minimum target, visible focus and semantic token system. Menu routes, role filtering and authorization rules are unchanged, and no new palette, dependency, component library or Alpine runtime was introduced.

## Role dashboard homepages — 4 November 2026

All seven authenticated role homepages use the shared `dashboard.home-hero` and `dashboard.hero-stat` primitives for one page-owned heading, role context, a factual priority, primary/secondary actions, three summary signals and a responsive reporting toolbar. The hero inherits the active theme's normal surface, text, border and accent tokens, exactly like the sidebar and content area, without gradients or a role-specific palette. Controls wrap at narrow widths, keep visible focus and remain keyboard/touch operable.

Charts remain role-specific and load through the existing route-level chart entry: learner study activity; instructor enrollment and earnings; mentor sessions; editor content trends; affiliate earnings/referrals; academy growth/completion; and platform user/revenue trends. The shared chart helper replaces all-zero datasets with labelled empty states. Dashboard copy must distinguish recorded values from unavailable signals; it must not infer ratings, traffic, placement, sentiment, goals or performance.

The shared `dashboard.workspace-guide` keeps each homepage useful even when the account has little recorded activity. It presents four to six role-specific work areas backed by existing named routes, plus a short three-step workflow. These cards explain available tools and next actions; they are not metrics, recommendations from inferred performance or evidence that an activity has occurred. The guide uses the same semantic surfaces, borders, text and accent tokens as the rest of the active theme and shifts from one to two to three columns without changing information order.

Each guide also contains an explanatory dashboard briefing, four-item operating checklist and three route-backed resources. Briefing cards name the stored source or explicit unavailable state behind a signal; they must not turn product guidance into a claim that the user completed an action or achieved an outcome. Resource controls retain the shared 44px target and visible focus treatment. On smaller screens briefing, checklist and resource content keeps one reading order; wider screens use two-column groupings without hiding information.

## Dashboard visual depth — 5 November 2026

The seven role homepages share one more expressive visual layer without introducing another palette or component system. The hero uses the active theme's normal surfaces with a solid semantic accent rail, static accent geometry, a high-contrast priority panel and three differently toned recorded-summary cells. Workspace, briefing and metric cards cycle only through the existing primary, secondary, warm and success tokens, so light, dark, sepia, ocean and forest themes remain authoritative.

The live strip reports Lagos time and the browser's local online/offline state; it is not a server-health claim. Its private-account label makes the surface boundary explicit. Motion is limited to hover/focus lift and directional feedback on controls. There is no looping or ambient animation, and the existing reduced-motion rule removes these transitions when requested. Content order, named routes, authorization and factual empty states are unchanged.

## Profile account centre — 9 November 2026

The dashboard profile is a focused account centre rather than a second dashboard navigation system. Its view workspace has four local sections—Overview, Learning, Saved and Account—and its edit workspace has three—Identity, Background and Links & photo. The local controls use tab and tabpanel semantics, keep one visible panel, and retain keyboard focus treatment. The global sidebar remains the only application navigation surface.

The profile hero, factual account snapshot, section navigation, forms, action rows and dialogs use the existing semantic theme variables and shared buttons, inputs and modal primitive. Light, dark, sepia, ocean and forest therefore remain authoritative. Static accent geometry adds depth without keyframe or ambient animation; reduced-motion preferences remove transitions. Labels, associated validation feedback, 44px controls, explicit empty states and escaped output remain required. Account readiness is derived only from saved profile fields, and learning counts come from owned records rather than promotional estimates.

## Honest unavailable analytics and assessments — 17 November 2026

Missing analytics are content states, not zero-valued metrics. Use a labelled semantic panel that names the signals not collected and explains that no estimates are shown. Only persisted counters may appear in metric cards or exports. Unreviewed interview dimensions use “Not assessed” or “Assessment unavailable”; never render a missing score as `0%`. These states use existing surface, line, content, amber and focus tokens, with no new palette, chart shell or ambient motion.

## Universal file viewer — 27 November 2026

Authenticated file links use the shared `file-preview-link` primitive: View is the primary action and Download remains a separate, explicit action. A dedicated viewer and the optional overlay share one navy header, semantic neutral stage, touch-sized controls, visible focus, skip link, labelled search/page inputs, live loading/error/search status and restrained reduced-motion behavior. The overlay uses a native dialog, closes with Escape or its labelled control, and returns focus to the invoking link.

The toolbar scrolls within its own bounded row at narrow widths rather than forcing page overflow. PDF, document, slide, sheet and media surfaces stay inside the viewer stage; wide sheets retain local scrolling and sticky row/column context. Renderer content cannot introduce another application palette. Unsupported, empty, mismatched and oversized files show a factual reason plus Download original. Full screen, fit, zoom and search appear only where the active renderer supports them.
