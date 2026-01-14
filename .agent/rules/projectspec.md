---
trigger: always_on
---

# BaseCommerce - Project Core Spec
Goal: Production-ready e-commerce demo.

## Functional Scope
- **Catalog:** Landing page, product cards, category filters, product details.
- **Cart & Checkout:** Guest & Auth checkout flow, integrated validation.
- **Orders:** History, status tracking (Pending/Paid/Shipped/Cancelled), user-initiated cancellations.
- **Admin:** CRUD for products, inventory management, order fulfillment dashboard.

## Technical Architecture
- **Inertia Bridge:** Use Persistent Layouts to prevent re-renders.
- **State:** Use Ziggy for routing, Laravel's `HandleInertiaRequests` for shared flash/auth data.
- **Logic:** Move business rules to `App\Services` or `App\Actions`. Controllers must only handle request/response.
- **UI:** Clean, accessible Tailwind components. Mobile-first.

## Data Schema Priorities
- Products (slugs, pricing, stock).
- Orders (json-based snapshots of product prices at purchase time).
- Users (standard auth + role: admin/customer).

## Commit & Docs Rule
- Auto-update `README.md` [Progress] section after each feature.
- Commit format: `type(scope): message`.