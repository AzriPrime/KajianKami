# KajianKami UI component and token inventory

**18 Desember 2026 WITA.** All paths below are relative to repository root. Source is the current interim Blade/Tailwind implementation, not a final visual specification.

| Component | File | Current API/role | Reuse in final redesign |
|---|---|---|---|
| Public layout | `resources/views/components/layouts/public.blade.php` | `title`, header/nav, `#konten` skip link, footer, Vite CSS | One public/auth/error shell; keep route links and skip target |
| Dashboard layout | `resources/views/components/layouts/dashboard.blade.php` | `title`, `area`, `sections`; role-specific nav map, logout | One organizer/Super Admin shell; preserve role navigation and logout POST |
| Alert | `resources/views/components/ui/alert.blade.php` | `tone=info/success/warning/danger`, slot, `role=status` | Form feedback and verification/state notices; add final visual variants without changing messages |
| Badge | `resources/views/components/ui/badge.blade.php` | `tone=neutral/success/warning/danger`, slot | Status and interim preview specimens |
| Button | `resources/views/components/ui/button.blade.php` | `variant=primary/secondary/quiet`, `href`, `type`; disabled styling | Shared action/link visual; preserve submit semantics and actual disabled state |
| Card | `resources/views/components/ui/card.blade.php` | Slot and merged classes | Directory, form, dashboard and admin surface |
| Empty state | `resources/views/components/ui/empty-state.blade.php` | `title`, slot | Directory, queue and event-list no-data cases |
| Field | `resources/views/components/ui/field.blade.php` | `name`, `label`, `type`, `value`, `required`, `hint`; `old()`, error/ARIA | Preserve field names, label associations, errors, file/password non-repopulation |
| GEO filter | `resources/views/components/ui/geo-filter.blade.php` | `filters`; paired `near_lat`/`near_lon`, `radius`, data hooks, `aria-live` | Shared mosque/event filter; keep data hooks and four radii |

## Design tokens and interaction source

`resources/css/app.css` imports Tailwind 4, scans views and defines `--color-brand-50 #f0f7f3`, `--color-brand-100 #d8eadf`, `--color-brand-600 #217551`, `--color-brand-700 #155d40`, `--color-brand-900 #123d2e`, `--color-ink #172d25`, and `--color-sand #f7f5ee`. Root `body` uses sand/ink, system sans font and a 3 px brand focus-visible outline. Existing templates also use Tailwind slate/rose/amber/emerald utilities and several direct class strings; map those to final tokens after visual direction is approved, while keeping form names and controller logic intact.

`resources/js/geo.js` is the only dedicated frontend interaction module. It binds `[data-geo-filter]`, `[data-geo-current]`, `[data-geo-lat]`, `[data-geo-lon]` and `[data-geo-status]`, requests browser geolocation only after a click, writes six-decimal coordinates, and announces success/unavailable/denied text. Other interactions use native HTML GET/POST forms, links, CSS responsive utilities and server-rendered state.

## Reuse candidates and component gaps

Use the existing two layouts, seven UI components, and native form patterns as the starting library. Repeated inline patterns worth extracting **during the approved redesign** include select/textarea/checkbox field wrappers, pagination, filter action row, dashboard metrics, event/organizer cards, status/action bar, upload preview, and confirmation/reason form. Extraction must preserve `name`, `method`, route, authorization condition, CSRF and server validation. No extraction or visual redesign was performed during this preparation.

Current components provide disabled styling, but most forms do not render a loading spinner or disable button on submit. GEO has a text-only requesting state. These are design-state gaps to specify, not evidence of broken business behavior.
