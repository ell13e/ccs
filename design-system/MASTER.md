# CCS Design System — Master

The design values the site uses now, checked against `assets/css/design-system.css` on 23 December 2026. If this file and the CSS disagree, the CSS is right: correct this file.

How to use them (when to add a card, how much accent colour, one main button) is in `CLAUDE.md`. Components are in `docs/BUILD-STANDARD.md`.

**The look:** plum and mint on white and a pale lilac tint. Cream was retired in November 2026 because it clashed with the lilac. `reference/design-tokens.md` and `reference/design-language.md` describe an earlier proposal that was not built.

---

## 1. Colour

### 1.1 Brand

| Token | Hex | Use |
|---|---|---|
| `--color-primary` | `#564298` | Main button, links, focus ring, the one accented word in a heading |
| `--color-primary-light` | `#7B63B8` | Borders and hover details |
| `--color-primary-dark` | `#3F2F70` | Pressed states, quiet button text, deep band |
| `--color-secondary` | `#a8ddd4` | Mint accent: the main button on a deep plum band |
| `--color-secondary-light` | `#C5EAE4` | Soft mint highlight |
| `--color-secondary-dark` | `#85C4B8` | Mint on light backgrounds |
| `--color-accent` | `#6f6291` | Small labels. 5.48:1 on white |

### 1.2 Backgrounds

| Token | Value | Use |
|---|---|---|
| `--color-background` | `#FFFFFF` | Sections of text or one image; cards |
| `--color-band-tint` | `#F1EFF7` | Alternate sections, behind white cards |
| `--color-tile-tint` | `#E3DFF0` | Placeholder tiles |
| `--color-badge` | `#E9E4F5` | Icon badges |
| `--color-band-deep` | `#3F2F70` | Deep band |
| `--color-band-deepest` | `#332659` | Closing band |

White and the tint alternate, with one deep plum band a page. `--color-band-cream` is an old name that now gives the tint. `--color-background-warm` (`#f6f5ef`) is a leftover, still used by the editor styles and the download window: don't use it for anything new.

### 1.3 Text and lines

| Token | Value | Use |
|---|---|---|
| `--color-ink` | `#2B2347` | Headings. 14.6:1 on white |
| `--color-ink-soft` | `#57536B` | Supporting text. 6.5:1 on the tint |
| `--color-text`, `--color-text-light` | `#2e2e2e`, `#666666` | Older greys, still in some components. Use the inks for new work |
| `--color-hairline`, `--color-hairline-strong` | Plum at 16% and 24% | Decorative edges only |
| `--color-hairline-on-dark` | White at 16% | Lines on plum |

### 1.4 States

Success `#85C4B8`, warning `#D4A843`, urgent `#C64B4B`, info `#2563eb`. `CLAUDE.md` rule 7 gives the error red for forms. Use these for states only.

---

## 2. Typography

**Fonts:** Lora for headings, Open Sans for body text, both self-hosted in `assets/fonts/`. Sketchbook Doodle (`--font-family-hand`) is for the small handwritten notes only.

Sizes grow with the screen, from the first figure to the second.

| Token | Size | Use |
|---|---|---|
| `--text-xs`, `--text-sm` | 13 to 14px | Labels, notes. Nothing goes smaller |
| `--text-base` | 15 to 16px | Body |
| `--text-md` | 16 to 18px | Larger body |
| `--text-lg` | 18 to 22px | Card titles |
| `--text-xl` | 20 to 28px | Smaller headings |
| `--text-2xl` | 28 to 40px | Headings |
| `--text-3xl` | 32 to 52px | Large headings |
| `--text-4xl` | 36 to 60px | Hero headline |
| `--title-size` | 32 to 52px | Section titles (`.ccs-title`) |
| `--lede-size` | 17 to 19px | Section introductions (`.ccs-lede`) |

Line heights: tight 1.2, snug 1.35, normal 1.5, relaxed 1.6. Weights: 400, 500, 600 and 700.

---

## 3. Spacing

| Token | Size |
|---|---|
| `--space-2xs` | 4px |
| `--space-xs` | 8px |
| `--space-sm` | 14 to 16px |
| `--space-md` | 20 to 24px |
| `--space-lg` | 28 to 32px |
| `--space-xl` | 36 to 48px |
| `--space-2xl` | 48 to 64px |
| `--space-3xl` | 64 to 96px |
| `--section-pad` | 72 to 144px, for main sections |
| `--section-pad-sm` | 56 to 96px, for supporting sections |
| `--section-head-gap` | 40 to 64px, heading to content |
| `--card-pad` | 24 to 48px, inside a card |
| `--card-pad-sm` | 20 to 28px, inside a small card |

Controls are at least 44px high. The content column is at most 1280px.

---

## 4. Shadows

Plum-tinted, soft, and falling below the object.

| Token | Use |
|---|---|
| `--shadow-card`, `--shadow-card-hover` | Standard cards |
| `--shadow-float`, `--shadow-float-hover` | Large white cards in the section system |
| `--shadow-subtle`, `--shadow-elevated`, `--shadow-prominent` | Older neutral greys. Use the plum ones for new work |

---

## 5. Corners

`--radius-sm` 6px, `--radius-md` 10px, `--radius-lg` 14px, `--radius-xl` 20px, `--radius-2xl` 24px, `--radius-3xl` 32px. Buttons are pills (`--btn-radius`). Inner corners are smaller than their container's.

---

## 6. Buttons

| Class | Look | Use |
|---|---|---|
| `.btn-primary` | Filled plum | The one main action |
| `.btn-quiet` | Lilac fill, dark plum text | Secondary actions |
| `.btn-ghost-on-dark` | Soft white fill | Second action on a plum band |

Never two filled buttons side by side. Every button shows the focus ring.

---

## 7. WCAG 2.1 AA compliance

### 7.1 Contrast

- **Normal text:** ≥4.5:1 on background. **Checked:** ink on white 14.6:1, soft ink on the tint 6.5:1, accent on white 5.48:1 and on the tint 4.81:1.
- **Large text (18px+ or 14px bold+):** ≥3:1.
- **UI components:** ≥3:1 against adjacent background.
- **Avoid:** Body-sized text in `#a8ddd4` (mint) on white or the tint: it is a background and accent colour, not a text colour.

### 7.2 Focus

- All interactive elements must have a **visible focus indicator**. Use `:focus-visible` with `--focus-ring` (2px solid `--color-primary`, 2px offset). Do not remove outline without replacing with a ring.

### 7.3 Motion

- Respect `prefers-reduced-motion: reduce`: no essential information only by animation; set durations to 0 when the preference is set.

### 7.4 Text

- Body text is 15px on small phones, rising to 16px; line-height ≥1.5 (prefer 1.6). Support zoom to 200% without loss of content or functionality.

---

## 7a. Breakpoints, transitions and z-index

| Token | Value | Use |
|-------|--------|-----|
| `--bp-sm` | 375px | Small phones |
| `--bp-md` | 768px | Tablet |
| `--bp-lg` | 1024px | Small desktop / large tablet |
| `--bp-xl` | 1440px | Desktop |

| Token | Value | Use |
|-------|--------|-----|
| `--duration-fast` | 150ms | Micro-interactions (hover colour) |
| `--duration-normal` | 250ms | Default transitions |
| `--duration-slow` | 350ms | Larger movements (menus, modals) |
| `--ease-out` | `cubic-bezier(0.25, 0.46, 0.45, 0.94)` | Entrances |
| `--ease-in-out` | `cubic-bezier(0.65, 0, 0.35, 1)` | Symmetric transitions |

All durations collapse to `0ms` under `prefers-reduced-motion: reduce`.

| Token | Value | Use |
|-------|--------|-----|
| `--z-dropdown` | 10 | Menus, dropdowns |
| `--z-sticky` | 20 | Sticky header |
| `--z-overlay` | 30 | Overlays behind modals |
| `--z-modal` | 50 | Modal dialogs |
| `--z-tooltip` | 60 | Tooltips (topmost) |

---

## 8. File and token reference

- **Design tokens and utilities:** `assets/css/design-system.css`
- **This document:** `design-system/MASTER.md`

---

## 9. WordPress theme integration

- **theme.json** and **assets/css/editor-style.css** give the editor its colours, type and spacing. They still use the older fixed sizes and warm background, so the editor is close to the site but not identical.
- **Block patterns** (CCS Patterns category in the block inserter) are defined in `inc/block-patterns.php` and use theme.json presets for colours and spacing.
