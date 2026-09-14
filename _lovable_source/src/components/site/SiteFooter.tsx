import { Link } from "@tanstack/react-router";
import { Facebook, Instagram, Linkedin, Youtube, Mail, MapPin, Phone } from "lucide-react";
import { Container } from "./ui";
import logoAsset from "@/assets/me2-logo.png.asset.json";

const explore = [
  { to: "/who-we-are", label: "Who We Are" },
  { to: "/pillars", label: "Our Pillars" },
  { to: "/volunteer", label: "Volunteer" },
  { to: "/partner", label: "Partner With Us" },
  { to: "/give", label: "Give" },
];

const programs = [
  { to: "/pillars/education", label: "Education" },
  { to: "/sponsorship", label: "— Child Sponsorship Programme" },
  { to: "/pillars/entrepreneurship", label: "Entrepreneurship & Economic Empowerment" },
  { to: "/pillars/church-communication", label: "Church Communication & Digital Transformation" },
  { to: "/news", label: "News & Media" },
];


const portals = [
  { to: "/portal", label: "Portals Overview" },
  { to: "/portal/sponsor", label: "Sponsor Dashboard" },
  { to: "/portal/admin", label: "Administrative Dashboard" },
];

const socials = [
  { Icon: Facebook, label: "Facebook" },
  { Icon: Instagram, label: "Instagram" },
  { Icon: Linkedin, label: "LinkedIn" },
  { Icon: Youtube, label: "YouTube" },
];

export function SiteFooter() {
  return (
    <footer className="bg-ink text-ink-foreground">
      <Container className="py-16 sm:py-20">
        <div className="grid gap-12 lg:grid-cols-12 lg:gap-8">
          <div className="lg:col-span-4">
            <div className="flex items-center gap-3">
              <img
                src={logoAsset.url}
                alt="ME2 Foundation logo"
                className="h-28 w-auto max-w-[420px] shrink-0 rounded-xl bg-white object-contain px-4 py-2"
              />
            </div>
            <p className="mt-5 font-display text-2xl leading-tight text-accent">
              Transforming Communities. Empowering Futures.
            </p>
            <form className="mt-8 max-w-sm" onSubmit={(e) => e.preventDefault()}>
              <label htmlFor="newsletter-email" className="eyebrow block text-ink-foreground/70">
                Newsletter
              </label>
              <div className="mt-3 flex flex-col gap-3 sm:flex-row">
                <input
                  id="newsletter-email"
                  name="email"
                  type="email"
                  required
                  autoComplete="email"
                  maxLength={255}
                  placeholder="Your email address"
                  className="min-h-11 min-w-0 flex-1 rounded-full border border-ink-foreground/25 bg-ink-foreground/5 px-5 text-sm text-ink-foreground placeholder:text-ink-foreground/50 focus:border-accent focus:outline-none"
                />
                <button
                  type="submit"
                  className="min-h-11 shrink-0 rounded-full bg-accent px-6 text-sm font-medium text-accent-foreground transition-transform hover:-translate-y-0.5"
                >
                  Subscribe
                </button>
              </div>
            </form>
          </div>

          <nav className="lg:col-span-2" aria-label="Explore">
            <h2 className="eyebrow text-accent">Explore</h2>
            <ul className="mt-5 space-y-3">
              {explore.map((l) => (
                <li key={l.to}>
                  <Link
                    to={l.to}
                    className="text-sm text-ink-foreground/75 transition-colors hover:text-accent"
                  >
                    {l.label}
                  </Link>
                </li>
              ))}
            </ul>
          </nav>

          <nav className="lg:col-span-3" aria-label="Programs">
            <h2 className="eyebrow text-accent">Programs</h2>
            <ul className="mt-5 space-y-3">
              {programs.map((l) => (
                <li key={l.label}>
                  <Link
                    to={l.to}
                    className="text-sm leading-snug text-ink-foreground/75 transition-colors hover:text-accent"
                  >
                    {l.label}
                  </Link>
                </li>
              ))}
            </ul>
            <h2 className="eyebrow mt-8 text-accent">Portals</h2>
            <ul className="mt-5 space-y-3">
              {portals.map((l) => (
                <li key={l.to}>
                  <Link
                    to={l.to}
                    className="text-sm text-ink-foreground/75 transition-colors hover:text-accent"
                  >
                    {l.label}
                  </Link>
                </li>
              ))}
            </ul>
          </nav>

          <div className="lg:col-span-3">
            <h2 className="eyebrow text-accent">Contact</h2>
            <ul className="mt-5 space-y-3 text-sm text-ink-foreground/75">
              <li className="flex gap-3">
                <MapPin className="mt-0.5 size-4 shrink-0 text-accent" aria-hidden="true" />
                Nairobi, Kenya
              </li>
              <li className="flex gap-3">
                <Mail className="mt-0.5 size-4 shrink-0 text-accent" aria-hidden="true" />
                <a href="mailto:info@me2foundation.org" className="hover:text-accent">
                  info@me2foundation.org
                </a>
              </li>
              <li className="flex gap-3">
                <Phone className="mt-0.5 size-4 shrink-0 text-accent" aria-hidden="true" />
                +254 000 000 000
              </li>
            </ul>
            <div className="mt-7 flex flex-wrap gap-3">
              {socials.map(({ Icon, label }) => (
                <a
                  key={label}
                  href="/#"
                  aria-label={label}
                  className="grid size-11 place-items-center rounded-xl border border-ink-foreground/25 text-ink-foreground/80 transition-colors hover:border-accent hover:text-accent"
                >
                  <Icon className="size-5" aria-hidden="true" />
                </a>
              ))}
            </div>
          </div>
        </div>

        <div className="mt-14 flex flex-col gap-3 border-t border-ink-foreground/15 pt-6 sm:flex-row sm:items-center sm:justify-between">
          <p className="text-xs text-ink-foreground/60">
            © {new Date().getFullYear()} ME2 Foundation. All rights reserved.
          </p>
          
        </div>
      </Container>
    </footer>
  );
}
