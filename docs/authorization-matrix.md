# Authorization and ownership matrix

BootKode treats navigation as presentation only. A sensitive request is accepted only when its route, current account role and record-level boundary all agree. Livewire components must repeat the role decision during hydration; trusting the initial page request or a public component property is not sufficient.

## Cross-domain administration abilities

`App\Services\Authorization\EnterpriseAccessMatrix` is the source of truth for administration abilities that span routes and Livewire components. Inactive accounts are denied even when a matching Spatie role is still attached.

| Ability | Permitted global roles | Current surfaces |
|---|---|---|
| `platform-administration` | super administrator, academy administrator | announcements and shared platform operations |
| `user-administration` | super administrator, academy administrator | user directory, verification and user management |
| `role-administration` | super administrator | role/permission and user-activity administration |
| `course-authoring` | super administrator, academy administrator, instructor | course lists, studio, forms, builder, reviews and preview |
| `course-quality` | super administrator, academy administrator, content editor | course categories and quality control |
| `course-approval` | super administrator, academy administrator | final course approval |
| `interview-administration` | super administrator, academy administrator, instructor, content editor | interview question, set and session administration |

`RequireEnterpriseAbility` protects the initial route and is registered as persistent Livewire middleware. Domain components also use a boot concern or direct boot guard so direct component tests and every subsequent Livewire request re-evaluate the current account. Mixed-privilege actions, such as final course approval from quality control, authorize the narrower ability again at the action boundary.

Publishing administration retains its more granular `PublishingAccess` matrix for blog, page, content and newsletter abilities. Its Livewire boot concern and controller checks provide the same request-time behavior. Do not duplicate those abilities in UI conditionals.

## Record ownership boundaries

Role access is only the outer boundary. The following services, policies or component guards remain authoritative for records:

| Domain | Record-level authority |
|---|---|
| Course authoring | `CourseAuthoringAccess` re-resolves courses, sections, lessons and assessments and limits instructors to their own courses. |
| Learning workspace | Enrollment and published-course checks precede lesson selection; lesson, note, bookmark, assessment and file identifiers are re-resolved inside the enrolled course and current account. |
| Publishing | Publishing components re-resolve the requested record and concrete ability before mutation; upload access is checked in `BlogController`, not inferred from the route alone. |
| Interviews and careers | Learner interview results remain owner-scoped; staff administration uses the interview ability and completion scoring is based only on recorded evidence. |
| Institutions | Institution membership and capacity are checked in the institution services; global roles do not substitute for membership scope. |
| Marketplace | Item/order policies and marketplace services own vendor, purchaser, payment and download scope. |
| Money | `WalletService` and gateway services own locked balance, reference, amount, currency and replay checks. A staff role never authorizes a ledger shortcut. |
| Private files | `FilePreviewService` re-resolves the owning record, authenticated relationship, storage prefix and detected type; clients never supply trusted paths. |

## Regression contract

- `EnterpriseAuthorizationMatrixTest` enumerates every cross-domain administration ability, expected roles, inactive-account denial, sensitive named-route middleware and role revocation between Livewire requests.
- `PublishingAuthorizationTest` covers the granular publishing matrix and action-level revocation.
- `CourseAuthoringIntegrityTest`, `AccessBoundariesTest`, `CommunityAuthorizationTest` and domain-specific tests exercise ownership forgery and cross-account identifiers.
- `CourseWorkspaceServicesTest` characterizes the extracted lesson-order, unlock/progress and dual-enrollment update boundaries.

When adding a sensitive surface, first choose an existing ability or explicitly extend the matrix. Add route middleware, a repeated Livewire/controller check, the relevant ownership service or policy call, and allow/deny/revocation/foreign-record tests in the same change. Hidden controls, role-named URLs and client-supplied identifiers are never evidence of authorization.
