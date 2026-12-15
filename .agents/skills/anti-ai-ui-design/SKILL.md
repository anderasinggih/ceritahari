---
name: anti-ai-ui-design
description: Guidelines and design system patterns to eliminate the generic 'AI-generated' look (purple/cyan glows, excessive glassmorphism, floating cards) in favor of authentic, human-crafted, production-grade UI/UX.
---

# Anti-AI UI/UX Design System (Human-Crafted Interfaces)

This skill enforces high-standard product design that eliminates typical **"AI Slop" / Generic AI aesthetics** (e.g. purple/cyan gradients everywhere, overuse of blur-glassmorphism, rainbow borders, and repetitive centered card layouts).

---

## 1. What Makes an Interface Look "Like AI" (DO NOT DO THESE)

| Generic AI Pattern (Banned) | Why it Looks Like AI | Human-Crafted Alternative |
| :--- | :--- | :--- |
| **Purple/Indigo to Cyan Neon Gradient** | Default template used by 99% of LLMs for tech apps. | Curated industry-grade palettes (Slate, Charcoal, Zinc, warm off-whites, corporate navy, or tailored brand hues). |
| **Overdone Radial Glows & Blurry Glass** | Looks like a concept Dribbble mockup, bad for readability. | Subtle border contrast (`1px solid #e5e7eb` or `border-zinc-800`), crisp elevation shadows (`shadow-sm`, `shadow-md`), and solid background hierarchy. |
| **Rainbow / Gradient Action Buttons** | Distracting and hard to read. | Solid, deliberate primary buttons with clear micro-interactions (`hover:brightness-95 active:scale-[0.99]`). |
| **All-Cards Floating Grid Layout** | Every section is wrapped in an identical rounded box. | Asymmetric editorial layouts, structured data tables with proper zebra/border lines, divider lines, and clean whitespace. |
| **Generic Dummy Placeholders** | "Lorem ipsum", "John Doe", "Feature 1". | Context-rich, real-world data domain (real metrics, real names, realistic statuses). |

---

## 2. Core Pillars of Professional Human Design

### A. Typography & Information Hierarchy
- **Font Selection**: Avoid default browser serif/sans. Use professional font stacks:
  - Enterprise/Dashboard: `Inter`, `Geist`, `Plus Jakarta Sans`, `IBM Plex Sans`.
  - Editorial/High-end: `Instrument Serif`, `Newsreader`, `Cabinet Grotesk`.
  - Code/Numbers: `JetBrains Mono`, `Geist Mono`, `SF Mono` with tabular figures (`font-variant-numeric: tabular-nums`).
- **Contrast & Hierarchy**: Strict font size and weight scales (`text-xs font-medium text-zinc-400` vs `text-sm font-semibold text-zinc-900`).

### B. Color & Surface Tokens
- **Base Surfaces**:
  - Dark Mode: Surface 0 (`#09090b` / Zinc 950), Surface 1 (`#18181b` / Zinc 900), Surface 2 (`#27272a` / Zinc 800).
  - Light Mode: Neutral crisp whites (`#ffffff`) on warm gray backdrop (`#f8fafc` or `#f4f4f5`).
- **Accents**: 1 primary accent color (e.g., `#2563eb` Enterprise Blue or `#059669` Emerald Green) + semantic colors (Success, Warning, Destructive) used with high discipline.

### C. Data Density & Enterprise Polish
- Compact, legible table rows with sticky headers.
- Badges with subdued backgrounds and strong text contrast (`bg-emerald-500/10 text-emerald-600 border border-emerald-500/20`).
- Keyboard shortcuts (`kbd` tags), empty states with actionable illustrations, loading skeletons instead of giant spinning spinners.
