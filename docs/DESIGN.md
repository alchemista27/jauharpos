# Design System — Heritage

> **Version**: Alpha  
> **Last Updated**: 2026-08-31  
> **Theme Name**: Heritage  
> **Tagline**: Architectural minimalism meets journalistic gravitas.

---

## 1. Overview

The Heritage design system evokes a premium matte finish — a high-end broadsheet or contemporary gallery. The UI conveys depth through **tonal layering and subtle borders** rather than drop shadows. Every surface, color, and typographic choice is intentional: warm neutrals ground the layout, gold accents draw the eye to primary actions, and restrained typography enforces hierarchy without visual noise.

### 1.1. Design Principles

| Principle | Description |
|---|---|
| **Restraint** | Less is more. Every element must earn its place on screen. |
| **Hierarchy** | Information architecture is enforced through type scale, color weight, and spatial rhythm — never decoration. |
| **Warmth** | The palette avoids sterile blue-whites; warm neutrals and muted golds create an inviting, trustworthy atmosphere. |
| **Consistency** | Use design tokens (named scales) exclusively. Never hard-code hex values, pixel sizes, or arbitrary spacing. |
| **Accessibility** | All text/background combinations must meet WCAG 2.1 AA contrast ratios (4.5:1 for body text, 3:1 for large text). |

---

## 2. Colors

The palette is rooted in **semantic tokens**. Always use the role name (e.g. `colors.primary`) — **never the hex literal** — when authoring components or writing CSS/Tailwind classes.

### 2.1. Token Definitions

| Token | Hex | Swatch | Role |
|---|---|---|---|
| `colors.primary` | `#1A2634` | ![#1A2634](https://via.placeholder.com/20/1A2634/1A2634.png) | Primary text, headings, and high-emphasis foreground |
| `colors.secondary` | `#203E5F` | ![#203E5F](https://via.placeholder.com/20/203E5F/203E5F.png) | Secondary text, subheadings, and supporting foreground |
| `colors.tertiary` | `#EEC550` | ![#EEC550](https://via.placeholder.com/20/EEC550/EEC550.png) | Accent / CTA — used sparingly for highest-emphasis actions |
| `colors.neutral` | `#F1F1F1` | ![#F1F1F1](https://via.placeholder.com/20/F1F1F1/F1F1F1.png) | Page background, low-emphasis surfaces |
| `colors.surface` | `#FAFCD6` | ![#FAFCD6](https://via.placeholder.com/20/FAFCD6/FAFCD6.png) | Card/input backgrounds — lifts content from neutral base |
| `colors.on-tertiary` | `#F9E3A3` | ![#F9E3A3](https://via.placeholder.com/20/F9E3A3/F9E3A3.png) | Text/icon color on tertiary backgrounds |
| `colors.border` | `#FFEBBC` | ![#FFEBBC](https://via.placeholder.com/20/FFEBBC/FFEBBC.png) | Hairline borders, dividers, and subtle separators |

### 2.2. Semantic Usage Guide

```
┌─────────────────────────────────────────────────────────┐
│  Page Background ─── colors.neutral (#F1F1F1)          │
│                                                         │
│  ┌───────────────────────────────────────────────────┐  │
│  │  Card ─── colors.surface (#FAFCD6)                │  │
│  │  Border ─── colors.border (#FFEBBC) ── 1px solid  │  │
│  │                                                   │  │
│  │  Heading ─── colors.primary (#1A2634)             │  │
│  │  Body Text ─── colors.secondary (#203E5F)         │  │
│  │                                                   │  │
│  │  ┌──────────────────┐                             │  │
│  │  │  Button (CTA)    │ ── colors.tertiary (#EEC550)│  │
│  │  │  Label Text      │ ── colors.on-tertiary       │  │
│  │  └──────────────────┘                             │  │
│  └───────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────┘
```

### 2.3. Tailwind CSS Configuration

```javascript
// tailwind.config.js — colors section
module.exports = {
  theme: {
    extend: {
      colors: {
        primary:      '#1A2634',
        secondary:    '#203E5F',
        tertiary:     '#EEC550',
        neutral:      '#F1F1F1',
        surface:      '#FAFCD6',
        'on-tertiary': '#F9E3A3',
        border:       '#FFEBBC',
      },
    },
  },
}
```

**Usage in templates:**
```html
<div class="bg-neutral text-primary">
  <div class="bg-surface border border-border rounded-md p-5">
    <h1 class="text-primary">Heading</h1>
    <p class="text-secondary">Body text</p>
    <button class="bg-tertiary text-on-tertiary rounded-sm px-5 py-3">
      Action
    </button>
  </div>
</div>
```

---

## 3. Typography

Heritage uses three font families, each serving a distinct role in the typographic hierarchy. Fonts are loaded from Google Fonts.

### 3.1. Font Families

| Role | Font Family | Google Fonts URL |
|---|---|---|
| Display / Headings | **Roboto** | `https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap` |
| Body / Paragraphs | **Inter** | `https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap` |
| Labels / Captions | **Poppins** | `https://fonts.googleapis.com/css2?family=Poppins:wght@500;600&display=swap` |

### 3.2. Type Scale

| Token | Font Family | Size | Weight | Line Height | Letter Spacing | Usage |
|---|---|---|---|---|---|---|
| `h1` | Roboto | 3rem (48px) | 700 (Bold) | 1.2 | -0.02em | Page titles, hero headings |
| `h2` | Roboto | 2.25rem (36px) | 700 (Bold) | 1.25 | -0.01em | Section headings |
| `h3` | Roboto | 1.5rem (24px) | 700 (Bold) | 1.3 | 0 | Card titles, subsections |
| `h4` | Roboto | 1.25rem (20px) | 600 (Semi) | 1.4 | 0 | Widget titles |
| `body-lg` | Inter | 1.125rem (18px) | 400 (Regular) | 1.6 | 0 | Lead paragraphs |
| `body-md` | Inter | 1rem (16px) | 400 (Regular) | 1.6 | 0 | Default body text |
| `body-sm` | Inter | 0.875rem (14px) | 400 (Regular) | 1.5 | 0 | Secondary/supporting text |
| `label-caps` | Poppins | 0.75rem (12px) | 600 (Semi) | 1.4 | 0.08em | Badges, tags, column headers — always UPPERCASE |
| `label-md` | Poppins | 0.875rem (14px) | 500 (Medium) | 1.4 | 0.02em | Button labels, form labels |

### 3.3. Tailwind CSS Configuration

```javascript
// tailwind.config.js — fontFamily section
module.exports = {
  theme: {
    extend: {
      fontFamily: {
        display: ['Roboto', 'sans-serif'],
        body:    ['Inter', 'sans-serif'],
        label:   ['Poppins', 'sans-serif'],
      },
      fontSize: {
        'h1':         ['3rem',    { lineHeight: '1.2',  letterSpacing: '-0.02em', fontWeight: '700' }],
        'h2':         ['2.25rem', { lineHeight: '1.25', letterSpacing: '-0.01em', fontWeight: '700' }],
        'h3':         ['1.5rem',  { lineHeight: '1.3',  fontWeight: '700' }],
        'h4':         ['1.25rem', { lineHeight: '1.4',  fontWeight: '600' }],
        'body-lg':    ['1.125rem',{ lineHeight: '1.6',  fontWeight: '400' }],
        'body-md':    ['1rem',    { lineHeight: '1.6',  fontWeight: '400' }],
        'body-sm':    ['0.875rem',{ lineHeight: '1.5',  fontWeight: '400' }],
        'label-caps': ['0.75rem', { lineHeight: '1.4',  letterSpacing: '0.08em', fontWeight: '600' }],
        'label-md':   ['0.875rem',{ lineHeight: '1.4',  letterSpacing: '0.02em', fontWeight: '500' }],
      },
    },
  },
}
```

**Usage in templates:**
```html
<h1 class="font-display text-h1 text-primary">Dashboard</h1>
<p class="font-body text-body-md text-secondary">Welcome back, Admin.</p>
<span class="font-label text-label-caps text-secondary uppercase">Total Revenue</span>
```

---

## 4. Spacing

Use the named spacing scale exclusively. **Avoid arbitrary values** (`mt-[13px]`, `p-[22px]`).

### 4.1. Scale

| Token | Value | Tailwind Class | Usage |
|---|---|---|---|
| `spacing.xs` | 4px | `p-1`, `m-1`, `gap-1` | Tight inner padding (icon gaps, badge padding) |
| `spacing.sm` | 8px | `p-2`, `m-2`, `gap-2` | Compact spacing (between related elements) |
| `spacing.md` | 16px | `p-4`, `m-4`, `gap-4` | Default spacing (form fields, card inner sections) |
| `spacing.lg` | 24px | `p-6`, `m-6`, `gap-6` | Section spacing (between cards, content blocks) |
| `spacing.xl` | 32px | `p-8`, `m-8`, `gap-8` | Page-level margins and large separations |
| `spacing.2xl` | 48px | `p-12`, `m-12`, `gap-12` | Hero sections, major vertical rhythm |

### 4.2. Spatial Rhythm Guidelines

- **Card internal padding**: `spacing.md` (16px) for compact cards, `20px` for standard cards.
- **Between cards/sections**: `spacing.lg` (24px).
- **Page padding (horizontal)**: `spacing.xl` (32px) on desktop, `spacing.md` (16px) on mobile.
- **Form field gap**: `spacing.md` (16px) vertical between fields.
- **Button content padding**: See component definitions below.

---

## 5. Shapes & Corners

Corner radius follows a strict scale. **Do not use arbitrary border-radius values.**

### 5.1. Scale

| Token | Value | Tailwind Class | Usage |
|---|---|---|---|
| `rounded.none` | 0px | `rounded-none` | Tables, full-bleed elements |
| `rounded.sm` | 4px | `rounded-sm` | Buttons, inputs, badges, tags |
| `rounded.md` | 8px | `rounded-md` | Cards, modals, dropdowns |
| `rounded.lg` | 12px | `rounded-lg` | Large panels, image containers |
| `rounded.full` | 9999px | `rounded-full` | Avatars, circular icon buttons |

### 5.2. Tailwind CSS Configuration

```javascript
// tailwind.config.js — borderRadius section
module.exports = {
  theme: {
    extend: {
      borderRadius: {
        'sm': '4px',
        'md': '8px',
        'lg': '12px',
      },
    },
  },
}
```

---

## 6. Elevation & Depth

Heritage conveys depth through **tonal layering and subtle borders** — not drop shadows.

### 6.1. Layering Model

```
Layer 0 (Base):     colors.neutral  (#F1F1F1)  ── Page background
Layer 1 (Surface):  colors.surface  (#FAFCD6)  ── Cards, inputs, panels
Layer 2 (Elevated): #FFFFFF (white)            ── Modals, popovers, dropdowns
```

### 6.2. Rules

- **No box-shadow for cards.** Cards lift from the background through the color contrast between `colors.neutral` (page) and `colors.surface` (card).
- **Hairline border**: Cards use a single `1px solid colors.border` to define edges.
- **Modals and popovers** are the only exceptions — they may use a subtle shadow: `shadow-sm` (`0 1px 2px rgba(0,0,0,0.05)`) to float above the page.
- **Active/focus states** use a 2px ring in `colors.tertiary` instead of shadow.

### 6.3. Example

```html
<!-- Card — no shadow, border-based depth -->
<div class="bg-surface border border-border rounded-md p-5">
  Content
</div>

<!-- Modal — subtle shadow exception -->
<div class="bg-white border border-border rounded-md p-6 shadow-sm">
  Modal content
</div>

<!-- Focus ring -->
<input class="bg-surface border border-border rounded-sm px-3.5 py-2.5
             focus:outline-none focus:ring-2 focus:ring-tertiary" />
```

---

## 7. Iconography

> **IMPORTANT**: Do **NOT** use emoji anywhere in the UI. All icons must use **Material Icons** (Google).

### 7.1. Icon Library

- **Library**: [Material Icons](https://fonts.google.com/icons) by Google
- **Style**: `Outlined` (default) — aligns with the minimalist Heritage aesthetic
- **Alternative styles**: `Rounded` may be used for navigation icons where softer edges are appropriate

### 7.2. Setup

Include Material Icons via Google Fonts CDN:

```html
<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
```

Or install via npm for Vue.js:
```bash
npm install @material-design-icons/font
```

```javascript
// main.js
import '@material-design-icons/font/outlined.css'
```

### 7.3. Usage

```html
<!-- Standard usage -->
<span class="material-icons-outlined text-primary">dashboard</span>
<span class="material-icons-outlined text-secondary">inventory_2</span>
<span class="material-icons-outlined text-tertiary">point_of_sale</span>

<!-- With sizing -->
<span class="material-icons-outlined text-[20px]">search</span>   <!-- Small -->
<span class="material-icons-outlined text-[24px]">receipt</span>   <!-- Default -->
<span class="material-icons-outlined text-[32px]">analytics</span> <!-- Large -->
```

### 7.4. Icon Size Scale

| Size | Pixels | Usage |
|---|---|---|
| Small | 16–18px | Inline with body text, badges |
| Default | 24px | Buttons, navigation items, form fields |
| Large | 32px | Dashboard widgets, empty states |
| XL | 48px | Hero/splash illustrations, onboarding |

### 7.5. Commonly Used Icons

| Context | Icon Name | Preview Code |
|---|---|---|
| Dashboard | `dashboard` | `<span class="material-icons-outlined">dashboard</span>` |
| POS / Kasir | `point_of_sale` | `<span class="material-icons-outlined">point_of_sale</span>` |
| Products | `inventory_2` | `<span class="material-icons-outlined">inventory_2</span>` |
| Categories | `category` | `<span class="material-icons-outlined">category</span>` |
| Inventory | `warehouse` | `<span class="material-icons-outlined">warehouse</span>` |
| Reports | `analytics` | `<span class="material-icons-outlined">analytics</span>` |
| Financial | `account_balance` | `<span class="material-icons-outlined">account_balance</span>` |
| Users | `people` | `<span class="material-icons-outlined">people</span>` |
| Search | `search` | `<span class="material-icons-outlined">search</span>` |
| Add / Create | `add` | `<span class="material-icons-outlined">add</span>` |
| Edit | `edit` | `<span class="material-icons-outlined">edit</span>` |
| Delete | `delete` | `<span class="material-icons-outlined">delete</span>` |
| Print | `print` | `<span class="material-icons-outlined">print</span>` |
| Receipt | `receipt_long` | `<span class="material-icons-outlined">receipt_long</span>` |
| Cart | `shopping_cart` | `<span class="material-icons-outlined">shopping_cart</span>` |
| Payment | `payments` | `<span class="material-icons-outlined">payments</span>` |
| Settings | `settings` | `<span class="material-icons-outlined">settings</span>` |
| Logout | `logout` | `<span class="material-icons-outlined">logout</span>` |
| Warning | `warning` | `<span class="material-icons-outlined">warning</span>` |
| Success | `check_circle` | `<span class="material-icons-outlined">check_circle</span>` |
| Error | `error` | `<span class="material-icons-outlined">error</span>` |
| Info | `info` | `<span class="material-icons-outlined">info</span>` |
| Low Stock | `trending_down` | `<span class="material-icons-outlined">trending_down</span>` |
| Barcode | `qr_code_scanner` | `<span class="material-icons-outlined">qr_code_scanner</span>` |

---

## 8. Components

### 8.1. button-primary

The primary action button. Used for the highest-emphasis CTA on screen (e.g., "Bayar", "Simpan", "Tambah Produk").

| Property | Token / Value |
|---|---|
| Background | `colors.tertiary` (#EEC550) |
| Text Color | `colors.on-tertiary` (#F9E3A3) |
| Border Radius | `rounded.sm` (4px) |
| Padding | `12px 20px` |
| Font | `label-md` (Poppins, 14px, 500) |
| Text Transform | None |

**States:**

| State | Style |
|---|---|
| Default | `bg-tertiary text-on-tertiary` |
| Hover | Darken background 10% (`brightness-90`) |
| Active / Pressed | Darken background 20% (`brightness-80`) |
| Focus | `ring-2 ring-primary ring-offset-2` |
| Disabled | `opacity-50 cursor-not-allowed` |

```html
<button class="bg-tertiary text-on-tertiary font-label text-label-md
               rounded-sm px-5 py-3
               hover:brightness-90 active:brightness-80
               focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2
               disabled:opacity-50 disabled:cursor-not-allowed
               transition-all duration-150">
  <span class="material-icons-outlined text-[18px] mr-2 align-middle">add</span>
  Tambah Produk
</button>
```

---

### 8.2. button-secondary

A ghost/outline button for secondary actions (e.g., "Batal", "Lihat Detail", "Export").

| Property | Token / Value |
|---|---|
| Background | `transparent` |
| Text Color | `colors.tertiary` (#EEC550) |
| Border | `1px solid colors.tertiary` |
| Border Radius | `rounded.sm` (4px) |
| Padding | `12px 20px` |
| Font | `label-md` (Poppins, 14px, 500) |

**States:**

| State | Style |
|---|---|
| Default | `bg-transparent text-tertiary border border-tertiary` |
| Hover | `bg-tertiary/10` (tertiary at 10% opacity) |
| Active / Pressed | `bg-tertiary/20` |
| Focus | `ring-2 ring-tertiary ring-offset-2` |
| Disabled | `opacity-50 cursor-not-allowed` |

```html
<button class="bg-transparent text-tertiary border border-tertiary
               font-label text-label-md rounded-sm px-5 py-3
               hover:bg-tertiary/10 active:bg-tertiary/20
               focus:outline-none focus:ring-2 focus:ring-tertiary focus:ring-offset-2
               disabled:opacity-50 disabled:cursor-not-allowed
               transition-all duration-150">
  <span class="material-icons-outlined text-[18px] mr-2 align-middle">file_download</span>
  Export CSV
</button>
```

---

### 8.3. button-danger

For destructive actions (e.g., "Hapus", "Void Transaksi").

| Property | Token / Value |
|---|---|
| Background | `transparent` |
| Text Color | `#DC2626` (red-600) |
| Border | `1px solid #DC2626` |
| Border Radius | `rounded.sm` (4px) |
| Padding | `12px 20px` |

```html
<button class="bg-transparent text-red-600 border border-red-600
               font-label text-label-md rounded-sm px-5 py-3
               hover:bg-red-600/10 active:bg-red-600/20
               transition-all duration-150">
  <span class="material-icons-outlined text-[18px] mr-2 align-middle">delete</span>
  Hapus
</button>
```

---

### 8.4. card

The primary content container. Lifts from the page background through tonal contrast and a hairline border.

| Property | Token / Value |
|---|---|
| Background | `colors.surface` (#FAFCD6) |
| Text Color | `colors.primary` (#1A2634) |
| Border | `1px solid colors.border` (#FFEBBC) |
| Border Radius | `rounded.md` (8px) |
| Padding | `20px` |
| Shadow | None (depth via tonal layering) |

```html
<div class="bg-surface text-primary border border-border rounded-md p-5">
  <h3 class="font-display text-h3 mb-4">Card Title</h3>
  <p class="font-body text-body-md text-secondary">Card content goes here.</p>
</div>
```

#### Card Variants

| Variant | Modification |
|---|---|
| **card-compact** | `padding: 12px` (`p-3`) — for list items, table rows |
| **card-highlighted** | `border-left: 3px solid colors.tertiary` — for alerts, important info |
| **card-interactive** | Add `hover:brightness-[0.98] cursor-pointer transition-all` |

---

### 8.5. input

Text input fields for forms.

| Property | Token / Value |
|---|---|
| Background | `colors.surface` (#FAFCD6) |
| Text Color | `colors.primary` (#1A2634) |
| Placeholder Color | `colors.secondary` at 60% opacity |
| Border | `1px solid colors.border` (#FFEBBC) |
| Border Radius | `rounded.sm` (4px) |
| Padding | `10px 14px` |
| Font | `body-md` (Inter, 16px, 400) |

**States:**

| State | Style |
|---|---|
| Default | `bg-surface text-primary border border-border` |
| Focus | `border-tertiary ring-2 ring-tertiary/30` |
| Error | `border-red-500 ring-2 ring-red-500/30` |
| Disabled | `bg-neutral/50 text-secondary/50 cursor-not-allowed` |

```html
<!-- Default input -->
<div class="space-y-1">
  <label class="font-label text-label-md text-secondary block">
    Nama Produk
  </label>
  <input
    type="text"
    placeholder="Masukkan nama produk"
    class="w-full bg-surface text-primary border border-border rounded-sm
           px-3.5 py-2.5 font-body text-body-md
           placeholder:text-secondary/60
           focus:outline-none focus:border-tertiary focus:ring-2 focus:ring-tertiary/30
           transition-all duration-150"
  />
</div>

<!-- Input with error -->
<div class="space-y-1">
  <label class="font-label text-label-md text-secondary block">SKU</label>
  <input
    type="text"
    value="PRD-001"
    class="w-full bg-surface text-primary border border-red-500 rounded-sm
           px-3.5 py-2.5 font-body text-body-md
           focus:outline-none focus:ring-2 focus:ring-red-500/30"
  />
  <p class="font-body text-body-sm text-red-500">SKU sudah digunakan</p>
</div>
```

---

### 8.6. select (Dropdown)

Follows the same styling as `input`, with a trailing chevron icon.

```html
<div class="relative">
  <select class="w-full bg-surface text-primary border border-border rounded-sm
                 px-3.5 py-2.5 font-body text-body-md appearance-none
                 focus:outline-none focus:border-tertiary focus:ring-2 focus:ring-tertiary/30">
    <option value="">Pilih kategori</option>
    <option value="1">Makanan</option>
    <option value="2">Minuman</option>
  </select>
  <span class="material-icons-outlined absolute right-3 top-1/2 -translate-y-1/2
               text-secondary pointer-events-none">expand_more</span>
</div>
```

---

### 8.7. table

Data tables for product lists, transaction history, and reports.

```html
<div class="bg-surface border border-border rounded-md overflow-hidden">
  <table class="w-full">
    <thead>
      <tr class="border-b border-border">
        <th class="text-left font-label text-label-caps text-secondary uppercase
                   px-4 py-3">SKU</th>
        <th class="text-left font-label text-label-caps text-secondary uppercase
                   px-4 py-3">Produk</th>
        <th class="text-right font-label text-label-caps text-secondary uppercase
                   px-4 py-3">Harga</th>
        <th class="text-right font-label text-label-caps text-secondary uppercase
                   px-4 py-3">Stok</th>
      </tr>
    </thead>
    <tbody class="font-body text-body-md text-primary">
      <tr class="border-b border-border/50 hover:bg-neutral/50 transition-colors">
        <td class="px-4 py-3 font-mono text-body-sm">PRD-001</td>
        <td class="px-4 py-3">Indomie Goreng</td>
        <td class="px-4 py-3 text-right">Rp 3.500</td>
        <td class="px-4 py-3 text-right">150</td>
      </tr>
    </tbody>
  </table>
</div>
```

---

### 8.8. badge / tag

Small status indicators.

| Variant | Background | Text | Usage |
|---|---|---|---|
| **success** | `bg-green-100` | `text-green-800` | Completed, Active, Paid |
| **warning** | `bg-yellow-100` | `text-yellow-800` | Pending, Low Stock |
| **danger** | `bg-red-100` | `text-red-800` | Voided, Failed, Out of Stock |
| **info** | `bg-blue-100` | `text-blue-800` | Info, Processing |
| **neutral** | `bg-neutral` | `text-secondary` | Default, Inactive |

```html
<span class="inline-flex items-center px-2.5 py-0.5
             bg-green-100 text-green-800
             font-label text-label-caps uppercase rounded-sm">
  Completed
</span>
```

---

### 8.9. toast / notification

Non-blocking notification messages.

```html
<!-- Success toast -->
<div class="flex items-center gap-3 bg-white border border-border rounded-md
            px-4 py-3 shadow-sm max-w-sm">
  <span class="material-icons-outlined text-green-600">check_circle</span>
  <div>
    <p class="font-body text-body-md text-primary">Transaksi berhasil</p>
    <p class="font-body text-body-sm text-secondary">Invoice INV-20260831-0042</p>
  </div>
  <button class="ml-auto text-secondary hover:text-primary">
    <span class="material-icons-outlined text-[18px]">close</span>
  </button>
</div>
```

---

### 8.10. modal

Overlay dialog for confirmations and focused forms.

```html
<!-- Backdrop -->
<div class="fixed inset-0 bg-primary/50 flex items-center justify-center z-50">
  <!-- Modal -->
  <div class="bg-white border border-border rounded-md shadow-sm
              w-full max-w-md mx-4 p-6">
    <div class="flex items-center justify-between mb-4">
      <h3 class="font-display text-h4 text-primary">Konfirmasi Pembayaran</h3>
      <button class="text-secondary hover:text-primary">
        <span class="material-icons-outlined">close</span>
      </button>
    </div>
    <div class="font-body text-body-md text-secondary mb-6">
      Modal body content
    </div>
    <div class="flex justify-end gap-3">
      <!-- Secondary button -->
      <button class="bg-transparent text-tertiary border border-tertiary
                     font-label text-label-md rounded-sm px-5 py-3">
        Batal
      </button>
      <!-- Primary button -->
      <button class="bg-tertiary text-on-tertiary
                     font-label text-label-md rounded-sm px-5 py-3">
        Konfirmasi
      </button>
    </div>
  </div>
</div>
```

---

## 9. Layout Patterns

### 9.1. App Shell

The application uses a **sidebar + main content** layout.

```
┌──────┬────────────────────────────────────────────┐
│      │  Header (64px)                             │
│  S   │  bg-surface · border-b border-border       │
│  I   ├────────────────────────────────────────────┤
│  D   │                                            │
│  E   │  Main Content Area                         │
│  B   │  bg-neutral                                │
│  A   │  padding: spacing.lg (24px)                │
│  R   │                                            │
│      │  ┌─────────┐  ┌─────────┐                  │
│ 240px│  │  Card    │  │  Card   │                  │
│      │  └─────────┘  └─────────┘                  │
│ bg-  │                                            │
│primary                                            │
└──────┴────────────────────────────────────────────┘
```

### 9.2. Sidebar

```html
<aside class="w-60 bg-primary text-neutral min-h-screen flex flex-col">
  <!-- Logo -->
  <div class="px-6 py-5 border-b border-secondary">
    <h2 class="font-display text-h4 text-neutral">JauharPOS</h2>
  </div>

  <!-- Navigation -->
  <nav class="flex-1 py-4">
    <a href="#" class="flex items-center gap-3 px-6 py-3
                       text-neutral/70 hover:text-neutral hover:bg-secondary/50
                       transition-colors">
      <span class="material-icons-outlined text-[20px]">dashboard</span>
      <span class="font-label text-label-md">Dashboard</span>
    </a>
    <!-- Active state -->
    <a href="#" class="flex items-center gap-3 px-6 py-3
                       text-neutral bg-secondary
                       border-r-3 border-tertiary">
      <span class="material-icons-outlined text-[20px]">point_of_sale</span>
      <span class="font-label text-label-md">Kasir</span>
    </a>
  </nav>
</aside>
```

---

## 10. Full Tailwind Configuration

The complete, consolidated Tailwind config for the Heritage theme:

```javascript
// tailwind.config.js
/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './index.html',
    './src/**/*.{vue,js,ts,jsx,tsx}',
  ],
  theme: {
    extend: {
      colors: {
        primary:       '#1A2634',
        secondary:     '#203E5F',
        tertiary:      '#EEC550',
        neutral:       '#F1F1F1',
        surface:       '#FAFCD6',
        'on-tertiary': '#F9E3A3',
        border:        '#FFEBBC',
      },
      fontFamily: {
        display: ['Roboto', 'sans-serif'],
        body:    ['Inter', 'sans-serif'],
        label:   ['Poppins', 'sans-serif'],
      },
      fontSize: {
        'h1':         ['3rem',     { lineHeight: '1.2',  letterSpacing: '-0.02em', fontWeight: '700' }],
        'h2':         ['2.25rem',  { lineHeight: '1.25', letterSpacing: '-0.01em', fontWeight: '700' }],
        'h3':         ['1.5rem',   { lineHeight: '1.3',  fontWeight: '700' }],
        'h4':         ['1.25rem',  { lineHeight: '1.4',  fontWeight: '600' }],
        'body-lg':    ['1.125rem', { lineHeight: '1.6',  fontWeight: '400' }],
        'body-md':    ['1rem',     { lineHeight: '1.6',  fontWeight: '400' }],
        'body-sm':    ['0.875rem', { lineHeight: '1.5',  fontWeight: '400' }],
        'label-caps': ['0.75rem',  { lineHeight: '1.4',  letterSpacing: '0.08em', fontWeight: '600' }],
        'label-md':   ['0.875rem', { lineHeight: '1.4',  letterSpacing: '0.02em', fontWeight: '500' }],
      },
      borderRadius: {
        'sm': '4px',
        'md': '8px',
        'lg': '12px',
      },
      borderWidth: {
        '3': '3px',
      },
      width: {
        'sidebar': '240px',
      },
    },
  },
  plugins: [],
}
```

---

## 11. Do's and Don'ts

### Do's
- Use the **tertiary color sparingly** — only for the highest-emphasis action on screen.
- Default to the **warm neutral background** (`colors.neutral`); reserve `colors.surface` for cards and inputs.
- Use **Material Icons Outlined** for all icons — never emoji.
- Maintain **consistent spacing** using the named scale (`spacing.sm`, `spacing.md`, `spacing.lg`).
- Use **semantic color tokens** (`text-primary`, `bg-surface`) — never hex literals in templates.
- Use **font role classes** (`font-display`, `font-body`, `font-label`) — never raw font-family names in templates.
- Keep the **type family count to two max** per screen (display + body, or body + label).
- Add **generous bottom margin** below full-width images.

### Don'ts
- Don't use **emoji** anywhere in the UI. Use Material Icons instead.
- Don't use **more than two type families** on a single screen.
- Don't use **full-width images** without a generous bottom margin (`mb-6` minimum).
- Don't use **drop shadows on cards** — use tonal layering + hairline border instead.
- Don't use **arbitrary Tailwind values** (`mt-[13px]`) — stick to the spacing scale.
- Don't use **raw hex codes** in component templates — always reference design tokens.
- Don't override the **border-radius scale** with custom values.
- Don't use **font-weight as the sole differentiator** — combine with size or color changes for hierarchy.
