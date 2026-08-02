---
name: StaySuite Core
colors:
  surface: '#f8f9ff'
  surface-dim: '#cbdbf5'
  surface-bright: '#f8f9ff'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#eff4ff'
  surface-container: '#e5eeff'
  surface-container-high: '#dce9ff'
  surface-container-highest: '#d3e4fe'
  on-surface: '#0b1c30'
  on-surface-variant: '#434655'
  inverse-surface: '#213145'
  inverse-on-surface: '#eaf1ff'
  outline: '#737686'
  outline-variant: '#c3c6d7'
  surface-tint: '#0053db'
  primary: '#004ac6'
  on-primary: '#ffffff'
  primary-container: '#2563eb'
  on-primary-container: '#eeefff'
  inverse-primary: '#b4c5ff'
  secondary: '#006591'
  on-secondary: '#ffffff'
  secondary-container: '#39b8fd'
  on-secondary-container: '#004666'
  tertiary: '#943700'
  on-tertiary: '#ffffff'
  tertiary-container: '#bc4800'
  on-tertiary-container: '#ffede6'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#dbe1ff'
  primary-fixed-dim: '#b4c5ff'
  on-primary-fixed: '#00174b'
  on-primary-fixed-variant: '#003ea8'
  secondary-fixed: '#c9e6ff'
  secondary-fixed-dim: '#89ceff'
  on-secondary-fixed: '#001e2f'
  on-secondary-fixed-variant: '#004c6e'
  tertiary-fixed: '#ffdbcd'
  tertiary-fixed-dim: '#ffb596'
  on-tertiary-fixed: '#360f00'
  on-tertiary-fixed-variant: '#7d2d00'
  background: '#f8f9ff'
  on-background: '#0b1c30'
  surface-variant: '#d3e4fe'
  success: '#10B981'
  warning: '#F59E0B'
  danger: '#EF4444'
  surface-base: '#FFFFFF'
  surface-subtle: '#F8FAFC'
  border-low: '#E2E8F0'
  navy-dark: '#0A2540'
typography:
  display-lg:
    fontFamily: Geist
    fontSize: 48px
    fontWeight: '700'
    lineHeight: 56px
    letterSpacing: -0.04em
  display-lg-mobile:
    fontFamily: Geist
    fontSize: 32px
    fontWeight: '700'
    lineHeight: 40px
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Geist
    fontSize: 30px
    fontWeight: '600'
    lineHeight: 38px
    letterSpacing: -0.02em
  headline-md:
    fontFamily: Geist
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
    letterSpacing: -0.01em
  body-lg:
    fontFamily: Inter
    fontSize: 18px
    fontWeight: '400'
    lineHeight: 28px
  body-md:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  body-sm:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  label-md:
    fontFamily: Geist
    fontSize: 14px
    fontWeight: '500'
    lineHeight: 20px
    letterSpacing: 0.01em
  label-sm:
    fontFamily: Geist
    fontSize: 12px
    fontWeight: '600'
    lineHeight: 16px
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  unit: 4px
  container-max: 1440px
  gutter: 24px
  margin-desktop: 40px
  margin-mobile: 16px
  stack-sm: 8px
  stack-md: 16px
  stack-lg: 32px
---

# StaySuite PMS Enterprise Dashboard - Design System

## Brand & Style

This design system is engineered for a high-performance Property Management System (PMS), prioritizing clarity, efficiency, and a premium "executive" aesthetic. The brand personality is **authoritative yet approachable**, evoking the feeling of a high-end concierge service.

The design style is **Corporate / Modern** with a heavy influence from **Minimalism** and subtle **Glassmorphism**. It utilizes expansive white space to reduce cognitive load during complex property management tasks. Elements feature soft, layered depth and a refined "utility-first" interface inspired by modern developer tools and financial platforms. The goal is to transform dense data—reservations, occupancy rates, and financial reports—into a legible and visually satisfying experience that feels both reliable and cutting-edge.

## Colors & Color Palette

The palette is anchored by **Royal Blue**, chosen for its association with trust and professional stability. We use a "High-Value Neutral" approach where the background is primarily pure white (`#FFFFFF`) or very light slate (`#F8FAFC`) to allow the chromatic brand colors to serve as functional signals.

### Color Tokens

#### Brand & Primary Colors
| Token | Hex Value | Usage / Role |
| :--- | :--- | :--- |
| `primary` | `#004ac6` | Primary action & brand emphasis |
| `primary-container` | `#2563eb` | Primary container fill |
| `on-primary` | `#ffffff` | Text on primary |
| `on-primary-container` | `#eeefff` | Text on primary container |
| `inverse-primary` | `#b4c5ff` | Inverted primary highlight |

#### Secondary & Tertiary Colors
| Token | Hex Value | Usage / Role |
| :--- | :--- | :--- |
| `secondary` | `#006591` | Secondary actions & data vis |
| `secondary-container` | `#39b8fd` | Secondary container fill |
| `on-secondary` | `#ffffff` | Text on secondary |
| `on-secondary-container` | `#004666` | Text on secondary container |
| `tertiary` | `#943700` | Tertiary accents |
| `tertiary-container` | `#bc4800` | Tertiary container fill |
| `on-tertiary` | `#ffffff` | Text on tertiary |
| `on-tertiary-container` | `#ffede6` | Text on tertiary container |

#### Semantic & Feedback Colors
| Token | Hex Value | Usage / Role |
| :--- | :--- | :--- |
| `success` | `#10B981` | Success indicators (Room Ready, Confirmed) |
| `warning` | `#F59E0B` | Warning alerts |
| `danger` / `error` | `#EF4444` / `#ba1a1a` | Error / Cancelled states |
| `error-container` | `#ffdad6` | Error container fill |
| `on-error` | `#ffffff` | Text on error |
| `on-error-container` | `#93000a` | Text on error container |

#### Neutral & Surface Colors
| Token | Hex Value | Usage / Role |
| :--- | :--- | :--- |
| `background` / `surface` | `#f8f9ff` | Page canvas background |
| `surface-base` | `#FFFFFF` | Base card & component background |
| `surface-subtle` | `#F8FAFC` | Subtle elevated surface |
| `surface-dim` | `#cbdbf5` | Dimmed surface state |
| `surface-bright` | `#f8f9ff` | Bright surface state |
| `surface-container-lowest` | `#ffffff` | Lowest container level |
| `surface-container-low` | `#eff4ff` | Low container level |
| `surface-container` | `#e5eeff` | Default surface container |
| `surface-container-high` | `#dce9ff` | High container level |
| `surface-container-highest` | `#d3e4fe` | Highest container level |
| `on-surface` | `#0b1c30` | Text on surface |
| `on-surface-variant` | `#434655` | Secondary text on surface |
| `inverse-surface` | `#213145` | Dark surface container |
| `inverse-on-surface` | `#eaf1ff` | Text on inverse surface |
| `outline` | `#737686` | Standard structural outline / border |
| `outline-variant` | `#c3c6d7` | Muted outline / divider |
| `border-low` | `#E2E8F0` | Low contrast card borders |
| `navy-dark` | `#0A2540` | Deep navy for primary headings & sidebars |

## Typography

This design system utilizes a dual-font strategy to balance technical precision with readability:
- **Geist**: Used for headlines, statistics, and labels. Its technical, monospaced-influenced geometry provides a sense of "engineered" reliability.
- **Inter**: Used for all body text and long-form data, providing exceptional legibility at small sizes within dense tables and calendars.

### Typography Scale

| Token Name | Font Family | Size | Weight | Line Height | Letter Spacing | Purpose / Usage |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `display-lg` | Geist | 48px | 700 (Bold) | 56px | -0.04em | Main hero displays |
| `display-lg-mobile` | Geist | 32px | 700 (Bold) | 40px | -0.02em | Hero displays on mobile |
| `headline-lg` | Geist | 30px | 600 (SemiBold) | 38px | -0.02em | Section page headers |
| `headline-md` | Geist | 24px | 600 (SemiBold) | 32px | -0.01em | Card & sub-section headers |
| `body-lg` | Inter | 18px | 400 (Regular) | 28px | Normal | Lead body text |
| `body-md` | Inter | 16px | 400 (Regular) | 24px | Normal | Standard body copy |
| `body-sm` | Inter | 14px | 400 (Regular) | 20px | Normal | Compact table & card body text |
| `label-md` | Geist | 14px | 500 (Medium) | 20px | 0.01em | Form labels & interactive UI elements |
| `label-sm` | Geist | 12px | 600 (SemiBold) | 16px | Normal | Badges, tags & metadata labels |

## Layout & Spacing

The system follows a **4px baseline grid** to ensure mathematical harmony across all components.

### Grid Logic
- **Desktop (1440px+):** A 12-column fixed-fluid hybrid. The main content area has a max-width of 1440px, centered, with 40px outer margins and 24px gutters.
- **Sidebars:** Navigation sidebars are fixed at 260px or 80px (collapsed).
- **Tablet:** An 8-column fluid grid with 24px margins.
- **Mobile:** A 4-column fluid grid with 16px margins.

### Spacing Rhythm
Vertical rhythm is maintained through standardized "stack" tokens:
- `stack-sm`: 8px
- `stack-md`: 16px (most component spacing)
- `stack-lg`: 32px (separating distinct sections)

## Border Radius (Shapes)

The shape language is **Rounded**, utilizing an 8px (`0.5rem`) corner radius as the standard.

- `sm`: 0.25rem (4px)
- `DEFAULT`: 0.5rem (8px) – Buttons, Text Inputs, Cards
- `md`: 0.75rem (12px)
- `lg`: 1.0rem (16px) – Main dashboard containers, Modals
- `xl`: 1.5rem (24px)
- `full`: 9999px – Status badges ("Confirmed", "Checked In")

## Elevation & Depth

To achieve the "Premium SaaS" look, this design system avoids heavy shadows in favor of **Tonal Layers** and **Subtle Ambient Shadows**.

1. **Level 0 (Background):** `#F8FAFC`. The canvas on which the application sits.
2. **Level 1 (Cards/Surface):** Pure `#FFFFFF` with a 1px border of `#E2E8F0`. No shadow. Used for standard data sections.
3. **Level 2 (Interactive/Floating):** Pure `#FFFFFF` with a 1px border and a soft shadow (`0px 4px 12px rgba(0, 0, 0, 0.05)`). Used for hover states on cards and dropdown menus.
4. **Glassmorphism (Overlays):** Background blur (`backdrop-filter: blur(8px)`) with semi-transparent white fill (`rgba(255, 255, 255, 0.8)`).

## Components

### Buttons
Primary buttons use `#004ac6` / `#2563eb` with white text and a subtle inner-glow (1px top-border white at 10% opacity). Secondary buttons use a ghost style with a slate border.

### Tables & Calendars
Tables have zero outer borders, using horizontal separators only (`#E2E8F0`). Rows feature subtle hover highlights (`surface-subtle`). Reservation calendar uses rounded bars with high-contrast text.

### Statistics Cards
Feature Geist font for primary metrics, accompanied by small sparkline charts with linear gradients.

### Input Fields
Inputs feature white background, 8px radius, 1px border, transitioning to `#2563eb` with a soft 3px blue glow (`rgba(37, 99, 235, 0.1)`) on focus.

### Timeline & Badges
Timeline indicators are 2px thin with neutral grays and colored nodes. Badges use soft backgrounds (e.g. Success green at 10% opacity with solid green text).
