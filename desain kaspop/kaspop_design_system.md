---
name: "KasPop Retro Pop-Art OS"
description: "Strict Neo-Brutalist Retro Pop-Art OS design system for KasPop, a personal digital wallet and monthly cashflow tracker in Bahasa Indonesia."
---

## Overview

KasPop brings the tactile energy of classic 90s desktop operating systems and bold pop-art printmaking to daily personal finance. Designed for young Indonesian professionals managing monthly budgets in Rupiah, the interface pairs sunshine yellow halftone canvases with deep cobalt blue focal cards, warm cream surfaces, crisp jet-black outlines, and hard offset shadows. Every element feels clickable, high-contrast, and unapologetically clear—making daily income and expense tracking feel fast, rewarding, and free of visual mud.

## Colors

The palette anchors on high-contrast, flat pop-art fills with zero soft gradients:

- **Sunshine Yellow (`#FFDE42`) & Halftone Gold (`#F5C71A`)**: The signature desktop canvas background with a subtle repeating halftone dot matrix.
- **Cobalt Blue (`#1E44A8`)**: Primary brand accent for hero balance cards, active filter states, search action buttons, and weekly income bars.
- **Cream Surface (`#FAF0EA`) & Pure White (`#FFFFFF`)**: Tactile card and input surfaces that keep dense financial figures calm and readable against the yellow canvas.
- **Jet Black (`#111111`)**: Universal stroke, typography, and hard offset shadow color.
- **Neon Lime (`#94E82C`)**: Micro-accent reserved strictly for positive growth badges, upward trend indicators, and active income dots.

```yaml
colors:
  sunshine-yellow: "#FFDE42"
  halftone-gold: "#F5C71A"
  cobalt-blue: "#1E44A8"
  on-cobalt-blue: "#FFFFFF"
  cream-surface: "#FAF0EA"
  pure-white: "#FFFFFF"
  jet-black: "#111111"
  neon-lime: "#94E82C"
  primary-light: "#5171D6"
  primary-soft: "#8EA7FF"
  primary-pale: "#DCE1FF"
  cream-hover: "#EAE1DB"
  light:
    primary: "#1E44A8"
    on-primary: "#FFFFFF"
    primary-container: "#DCE1FF"
    on-primary-container: "#00164E"
    secondary: "#FFDE42"
    on-secondary: "#111111"
    surface: "#FAF0EA"
    on-surface: "#111111"
    surface-container: "#FFFFFF"
    on-surface-variant: "#342F2C"
    outline: "#111111"
    success: "#94E82C"
    on-success: "#111111"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
```

## Typography

Three Google Fonts create a strict functional hierarchy:

- **Space Grotesk** (`headline`): Geometric, bold display typography for card titles, section headings, and hero brand marks.
- **Plus Jakarta Sans** (`body`): Clean, open-counter Indonesian-friendly sans-serif for category names, transaction titles, and UI controls.
- **JetBrains Mono** (`mono`): Crisp tabular monospace for Indonesian Rupiah (`Rp`) amounts, dates, percentages, and retro OS window title bars (`BUDGET_BULANAN.EXE`).

```yaml
typography:
  display-lg:
    fontFamily: "JetBrains Mono"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 52px
    letterSpacing: -1px
  display-lg-mobile:
    fontFamily: "JetBrains Mono"
    fontSize: 30px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.5px
  display-md:
    fontFamily: "Space Grotesk"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 42px
    letterSpacing: -0.5px
  display-md-mobile:
    fontFamily: "Space Grotesk"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Space Grotesk"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 30px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Space Grotesk"
    fontSize: 20px
    fontWeight: 700
    lineHeight: 26px
    letterSpacing: -0.2px
  title-md:
    fontFamily: "Space Grotesk"
    fontSize: 16px
    fontWeight: 700
    lineHeight: 22px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 500
    lineHeight: 20px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Space Grotesk"
    fontSize: 14px
    fontWeight: 700
    lineHeight: 18px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "JetBrains Mono"
    fontSize: 12px
    fontWeight: 700
    lineHeight: 16px
    letterSpacing: 0.4px
  mono-md:
    fontFamily: "JetBrains Mono"
    fontSize: 15px
    fontWeight: 700
    lineHeight: 20px
    letterSpacing: -0.2px
  mono-sm:
    fontFamily: "JetBrains Mono"
    fontSize: 13px
    fontWeight: 600
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

Desktop web layout built on a 12-column grid (max width `1280px`) centered over the halftone yellow canvas with generous breathing room between bento rows and inside every card. All spacing adheres to a strict `4px` / `8px` rhythm.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 40px
  page-margin: 32px
```

## Elevation & Depth

Strict Neo-Brutalist Retro Pop-Art OS elevation rules:
- **Zero Blur, Zero Soft Gradients**: Never use blurred drop shadows (`box-shadow` blur must always be `0px`), never use `backdrop-blur`, and never use soft color gradients.
- **Thick Solid Borders**: Every card, OS window, pill button, input, and badge uses a solid `2.5px` or `3px` `#111111` border.
- **Hard Offset Shadows**:
  - Interactive controls (pills, buttons, search bar, filter chips): `4px 4px 0 #111111`.
  - Primary bento cards, charts, tables, and OS dialog windows: `6px 6px 0 #111111`.
  - Active/pressed state shifts the element `+2px` along X and Y and reduces the shadow to `2px 2px 0 #111111` for a physical mechanical click feel.

## Shapes

Bold geometric corners that balance retro OS windows with friendly pop-art pills:
- **Cards & OS Windows**: `16px` (`rounded-md`) or `20px` (`rounded-lg`) outer radius with crisp inner corners.
- **Segmented Progress Bars & Icon Badges**: `6px` (`rounded-sm`) to `12px` (`rounded`).
- **Header Controls, Search Input, Filter Chips, & Stat Pills**: `9999px` (`rounded-full`).

```yaml
rounded:
  none: 0px
  sm: 6px
  DEFAULT: 12px
  md: 16px
  lg: 20px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Mechanical, snappy transitions with zero floaty easing. Buttons and interactive cards translate cleanly along the hard shadow axis on hover and press.

```yaml
motion:
  state-change:
    duration: 100ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 200ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Language**: Natural, everyday Bahasa Indonesia (`Total Saldo Bulan Ini`, `Uang Masuk`, `Uang Keluar`, `Catat Transaksi`, `Arus Kas Mingguan`, `Kantong & Kategori Teratas`, `Riwayat Transaksi Terbaru`).
- **Tone**: Direct, energetic, and practical—like a smart friend helping you keep your wallet in check.
- **Currency & Numbers**: Always format Indonesian Rupiah with `Rp` prefix and dot thousand separators (`Rp 4.850.000`, `+Rp 6.500.000`, `-Rp 1.650.000`) using `tabular-nums` in `JetBrains Mono`.
- **Retro OS Accents**: System-like window titles in uppercase monospace (`BUDGET_BULANAN.EXE`) with classic `_ □ ×` controls.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
