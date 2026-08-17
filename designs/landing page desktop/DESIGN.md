---
name: Octavia
colors:
  surface: '#031427'
  surface-dim: '#031427'
  surface-bright: '#2a3a4f'
  surface-container-lowest: '#000f21'
  surface-container-low: '#0b1c30'
  surface-container: '#102034'
  surface-container-high: '#1b2b3f'
  surface-container-highest: '#26364a'
  on-surface: '#d3e4fe'
  on-surface-variant: '#ccc3d8'
  inverse-surface: '#d3e4fe'
  inverse-on-surface: '#213145'
  outline: '#958da1'
  outline-variant: '#4a4455'
  surface-tint: '#d2bbff'
  primary: '#d2bbff'
  on-primary: '#3f008e'
  primary-container: '#7c3aed'
  on-primary-container: '#ede0ff'
  inverse-primary: '#732ee4'
  secondary: '#bec6e0'
  on-secondary: '#283044'
  secondary-container: '#3f465c'
  on-secondary-container: '#adb4ce'
  tertiary: '#c4c7c9'
  on-tertiary: '#2d3133'
  tertiary-container: '#646769'
  on-tertiary-container: '#e4e6e8'
  error: '#ffb4ab'
  on-error: '#690005'
  error-container: '#93000a'
  on-error-container: '#ffdad6'
  primary-fixed: '#eaddff'
  primary-fixed-dim: '#d2bbff'
  on-primary-fixed: '#25005a'
  on-primary-fixed-variant: '#5a00c6'
  secondary-fixed: '#dae2fd'
  secondary-fixed-dim: '#bec6e0'
  on-secondary-fixed: '#131b2e'
  on-secondary-fixed-variant: '#3f465c'
  tertiary-fixed: '#e0e3e5'
  tertiary-fixed-dim: '#c4c7c9'
  on-tertiary-fixed: '#191c1e'
  on-tertiary-fixed-variant: '#444749'
  background: '#031427'
  on-background: '#d3e4fe'
  surface-variant: '#26364a'
typography:
  headline-xl:
    fontFamily: Geist
    fontSize: 48px
    fontWeight: '700'
    lineHeight: 56px
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Geist
    fontSize: 32px
    fontWeight: '600'
    lineHeight: 40px
    letterSpacing: -0.01em
  headline-lg-mobile:
    fontFamily: Geist
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  body-md:
    fontFamily: Geist
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  body-sm:
    fontFamily: Geist
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  code-md:
    fontFamily: JetBrains Mono
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 22px
  label-caps:
    fontFamily: JetBrains Mono
    fontSize: 12px
    fontWeight: '600'
    lineHeight: 16px
    letterSpacing: 0.05em
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  unit: 4px
  gutter: 24px
  margin-desktop: 48px
  margin-mobile: 16px
  container-max: 1280px
---

## Brand & Style
The design system is engineered for a high-performance developer mentorship platform. The brand personality is **Professional, Technical, and Growth-Oriented**, aiming to evoke a sense of mastery and focused collaboration. 

The aesthetic follows a **Modern Corporate/Technical** style with a hint of **Minimalism**. It prioritizes clarity and density over decorative flair. The interface should feel like a high-end IDE or a professional workspace—functional, precise, and devoid of unnecessary distractions. Visual interest is generated through precise grid alignment, crisp typography, and purposeful use of the accent color rather than illustrative elements.

## Colors
The palette is rooted in a "Deep Slate" ecosystem to provide a comfortable, low-strain environment for developers.

- **Primary (Electric Violet):** Used exclusively for primary actions, progress indicators, and active mentorship states. It represents the "spark" of learning and technical innovation.
- **Secondary (Deep Slate):** The foundation of the Dark Mode UI. Used for backgrounds and deep structural elements to ensure depth.
- **Tertiary (Off-White/Ghost):** Primarily used for high-contrast text and surface highlights in light mode or as subtle borders in dark mode.
- **Neutrals:** A scale of cool grays used to define hierarchy, secondary text, and inactive states.

The design defaults to **Dark Mode**, but maintains a high-contrast Light Mode variant where the Slate becomes the primary text color and the Off-White becomes the background.

## Typography
This design system utilizes **Geist** for its systematic, developer-centric clarity in the UI and **JetBrains Mono** for code snippets and technical metadata.

- **Headlines:** Use Geist with tight tracking to create a modern, "engineered" look.
- **Body:** Geist is used at 16px for optimal legibility during long-form mentorship feedback.
- **Code & Labels:** JetBrains Mono is utilized for any data-heavy or code-adjacent information, signaling to the user that the content is technical in nature.
- **Hierarchy:** Use font weight rather than size increases to denote hierarchy within technical dashboards to keep information density high.

## Layout & Spacing
The layout follows a **Fixed Grid** philosophy for desktop dashboards to ensure that complex data visualizations and code editors remain stable. 

- **Grid:** A 12-column grid with 24px gutters. 
- **Rhythm:** An 8px linear scale (based on a 4px base unit) governs all padding and margins. 
- **Desktop:** Sidebars are fixed at 280px, with the main content area expanding to fill the remainder up to the max-width.
- **Mobile:** Content reflows to a single column. Horizontal padding reduces to 16px. Cards stack vertically, and the fixed sidebar transitions into a bottom-docked navigation bar or a slide-out drawer.

## Elevation & Depth
Elevation is conveyed through **Tonal Layers** and **Low-Contrast Outlines** rather than heavy shadows.

- **Surface Levels:** The background is the lowest level (`#0F172A`). Cards and containers sit on top using a slightly lighter slate (`#1E293B`).
- **Borders:** All interactive elements use a 1px solid border. For inactive elements, the border color is `slate-800`; for active or hovered elements, the border transitions to the Primary Electric Violet or a lighter `slate-600`.
- **Shadows:** When used (only for floating menus/modals), use a "Long Soft" shadow: `0px 10px 30px rgba(0, 0, 0, 0.5)` with a subtle 1px inner border to maintain the technical edge.

## Shapes
The shape language is "Soft-Technical." By using a **Medium Roundedness (Level 2)**, we balance the rigidity of the grid with the approachable nature of a mentorship platform.

- **Standard Elements:** Buttons and input fields use a `0.5rem` (8px) radius.
- **Large Elements:** Dashboards cards and containers use `1rem` (16px) to clearly define content groupings.
- **Interactive States:** On hover, roundedness remains constant, but border weight or color should shift to indicate focus.

## Components
- **Buttons:** Primary buttons are solid Electric Violet with white text. Secondary buttons are ghost-style with a slate border. Always use `label-caps` for button text to maintain a professional tone.
- **Cards:** Cards are the primary container. They should feature a 1px border and no shadow unless hovered. Header areas within cards should be separated by a subtle horizontal rule.
- **Input Fields:** Use a dark background (`#020617`) for inputs to create a "inset" look. Focus states must use a 2px Electric Violet ring.
- **Chips/Badges:** Used for programming languages (e.g., "Python", "React"). These should use the Mono font and a subtle background tint of the primary color at 10% opacity.
- **Code Blocks:** Syntax highlighting should favor a "One Dark" or similar professional scheme. The container should have a "Copy" action visible only on hover.
- **Status Indicators:** Use small, glowing dots for "Live Mentorship" or "Online" status to give the UI a living, reactive feel.