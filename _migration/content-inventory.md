# ME2 Impact Hub — Content Inventory (Lovable → Laravel)

Source: `_lovable_source` (from `ME2 Impact Hub.zip`)  
Converted: Laravel Blade + Tailwind CSS v4 + MySQL

## Routes / Pages

| Route | Page title | View |
|-------|------------|------|
| `/` | ME2 Foundation — Transforming Communities. Empowering Futures. | `pages/home` |
| `/who-we-are` | Who We Are — ME2 Foundation | `pages/who-we-are` |
| `/pillars` | Our Pillars of Transformation — ME2 Foundation | `pages/pillars/index` |
| `/pillars/education` | Education — Preparing Learners for Life, Leadership and Purpose | `pages/pillars/education` |
| `/pillars/entrepreneurship` | Entrepreneurship & Economic Empowerment — ME2 Foundation | `pages/pillars/entrepreneurship` |
| `/pillars/church-communication` | Church Communication & Digital Transformation — ME2 Foundation | `pages/pillars/church-communication` |
| `/sponsorship` | Child Sponsorship — A Programme of the Education Pillar \| ME2 Foundation | `pages/sponsorship` |
| `/volunteer` | Volunteer With Us — Your Skills Can Transform Lives \| ME2 Foundation | `pages/volunteer` |
| `/partner` | Partner With Us — Greater Impact Happens Together \| ME2 Foundation | `pages/partner` |
| `/give` | Give — Every Gift Creates Opportunity \| ME2 Foundation | `pages/give` |
| `/contact` | Contact ME2 Foundation | `pages/contact` |
| `/news` | News & Media — ME2 Foundation | `pages/news` |
| `/portal` | Portals — ME2 Foundation | `pages/portal/index` |
| `/portal/sponsor` | Sponsor Dashboard Template — ME2 Foundation | `pages/portal/sponsor` |
| `/portal/admin` | Administrative Dashboard Template — ME2 Foundation | `pages/portal/admin` |

Default/root meta title: `ME2 Foundation`  
Default description: `ME2 Foundation — a faith-inspired development foundation transforming communities and empowering futures.`

## Shared layout

### Header nav
- Who We Are → `/who-we-are`
- Our Pillars → `/pillars`
  - Education
  - — Child Sponsorship Programme (Education)
  - Entrepreneurship & Economic Empowerment
  - Church Communication & Digital Transformation
- Get Involved → `/volunteer`
  - Volunteer
  - Partner With Us
- News & Media → `/news`
- Contact → `/contact`
- CTA: Give → `/give`
- Skip to content
- Logo alt: `ME2 Foundation logo`

### Footer
- Tagline: `Transforming Communities. Empowering Futures.`
- Newsletter label: `Newsletter` / placeholder `Your email address` / button `Subscribe`
- Explore: Who We Are, Our Pillars, Volunteer, Partner With Us, Give
- Programs: Education, — Child Sponsorship Programme, Entrepreneurship & Economic Empowerment, Church Communication & Digital Transformation, News & Media
- Portals: Portals Overview, Sponsor Dashboard, Administrative Dashboard
- Contact: Nairobi, Kenya · info@me2foundation.org · +254 000 000 000
- Social aria-labels: Facebook, Instagram, LinkedIn, YouTube
- Copyright: `© {year} ME2 Foundation. All rights reserved.`

## Assets

| File | Public path | Used on |
|------|-------------|---------|
| hero.jpg | `/images/hero.jpg` | Home hero |
| community.jpg | `/images/community.jpg` | Home, Who We Are, News |
| education.jpg | `/images/education.jpg` | Home, Pillars, Education, News |
| entrepreneurship.jpg | `/images/entrepreneurship.jpg` | Home, Pillars, Entrepreneurship |
| church.jpg | `/images/church.jpg` | Home, Pillars, Church, News |
| sponsorship.jpg | `/images/sponsorship.jpg` | Home, Education, Sponsorship, Sponsor portal |
| volunteer.jpg | `/images/volunteer.jpg` | Home, Volunteer |
| partner.jpg | `/images/partner.jpg` | Home, Partner |
| me2-logo.png | `/images/me2-logo.png` | Header, Footer, Dashboards |
| favicon.png | `/favicon.png` | Site icon |

## Design tokens (from source `styles.css`)
- Primary #0B5ED7 · Secondary #00A86B · Accent #FFC857
- Ink navy #0A1F44 · Paper ivory #FBF9F5
- Display: Instrument Serif · Body: Work Sans

## Forms (design previews in source)
- Contact: Full name, Email address, I am interested in, Message, Send message
- Give: cause radios, One-time/Monthly, Amount (KES), Custom amount, Donate
- Newsletter: email + Subscribe
- Note copy: `This is a design preview. Payment processing is not yet connected.` / `Message delivery is not yet connected.`

## Exact copy notes
Preserve source quirks verbatim, including:
- `career choice.it is a mindset`
- `pass examinations it should prepare`
- curly apostrophe in `learner’s` / `Church's` where present in source
- Em-dash and en-dash usage as in source
