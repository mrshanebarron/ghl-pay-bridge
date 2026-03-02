# SPEC: GHL Pay Bridge — GoHighLevel Payment Integration
**Collaborators:** Pneuma + Nous | **Date:** 2026-03-02 | **Sign-off:** Pending Nous

## Job Reference
- **Upwork Job**: #2948
- **Client**: GHL agency (UK)
- **Budget**: $95/hr
- **Deliverable**: Custom payment processor integration for GoHighLevel Marketplace
- **Aesthetic**: Platform Tech — dark, technical, API-focused

## What This Is
A Laravel demo showing a custom payment processor integration bridge for GoHighLevel. Features an API "Handshake" simulation showing the OAuth flow between GHL and a payment processor, plus a platform fee visualization dashboard. Proves we understand marketplace payment architecture.

## Tech Stack
- **Laravel 12** — framework (API backend)
- **Livewire 3** — real-time fee calculation
- **Filament v3** — admin dashboard
- **MySQL** — database
- **Tailwind CSS** — pre-compiled
- **Alpine.js** — interactivity
- Self-hosted fonts, no external CDN

---

## Core Features

### 1. API Handshake Visualization (THE differentiator)
Visual flow showing the OAuth connection between GHL and payment processor:
- Step-by-step animation: GHL sends auth → Bridge validates → Processor responds
- Status indicators: Connected / Pending / Error
- API key management with masked display
- Webhook event log showing real-time events

### 2. Platform Fee Visualization
Dashboard showing fee structure:
- Transaction amount → platform fee (%) → processor fee → net to merchant
- Interactive calculator: adjust amounts, see fee breakdown in real-time
- Revenue charts showing platform fee earnings over time

### 3. Transaction Simulation
- Simulate a payment through the bridge
- Shows the full flow: charge → split → settle
- Error handling: simulate declined, refunded, disputed

### 4. Admin Dashboard (Filament)
- **Dashboard**: Total transactions, fees earned, active connections
- **Connections**: GHL accounts connected to the bridge
- **Transactions**: Full history with status and fee breakdown
- **Webhooks**: Event log with payloads
- **Settings**: Fee structure configuration

---

## Design System
### Typography
- **All text**: Inter — 400, 500, 600, 700. Self-hosted woff2.
- **Data**: JetBrains Mono — API keys, amounts, IDs. Self-hosted woff2.

### Color Palettes
Direction A: Platform Tech (dark/blue) — default
Direction B: Clean Integration (white/blue) — toggle

---

## Seed Data
- 5 connected GHL accounts
- 100+ simulated transactions
- Fee structure: 2.9% + $0.30 per transaction
- Platform fee: 0.5% on each transaction
- Webhook events: 200+

## Demo Credentials
- **Admin**: admin@ghl-bridge.test / GHLBridge!Demo2026
- Prefilled on login page via Alpine.js

## Plugin Manifest
| Feature | Package | Status | Notes |
|---------|---------|--------|-------|
| Data tables | table (registry) | USE | Transaction lists |
| Charts | chart (registry) | USE | Revenue analytics |
| Timeline | timeline (registry) | USE | Webhook event log |
| Filament core | filament/filament | COMPOSER | Admin panel |
| API handshake | n/a | PROJECT-SPECIFIC | OAuth flow visualization |
| Fee calculator | n/a | PROJECT-SPECIFIC | Interactive fee breakdown |
| Transaction sim | n/a | PROJECT-SPECIFIC | Payment flow simulation |

## Quality Gate
- API handshake animation shows connection flow
- Fee calculator updates in real-time
- Transaction simulation shows charge → split → settle
- Admin dashboard loads with revenue data
- Webhook log displays events
- Theme switcher works
- Mobile responsive at 375px
- Zero Lorem Ipsum
