import { useEffect, useState } from "react";
import { Link, useRouterState } from "@tanstack/react-router";
import { ChevronDown, Menu, X } from "lucide-react";
import { Container } from "./ui";
import logoAsset from "@/assets/me2-logo.png.asset.json";

type NavItem = { to: string; label: string; children?: { to: string; label: string }[] };

const nav: NavItem[] = [
  { to: "/who-we-are", label: "Who We Are" },
  {
    to: "/pillars",
    label: "Our Pillars",
    children: [
      { to: "/pillars/education", label: "Education" },
      { to: "/sponsorship", label: "— Child Sponsorship Programme (Education)" },
      { to: "/pillars/entrepreneurship", label: "Entrepreneurship & Economic Empowerment" },
      {
        to: "/pillars/church-communication",
        label: "Church Communication & Digital Transformation",
      },
    ],
  },

  {
    to: "/volunteer",
    label: "Get Involved",
    children: [
      { to: "/volunteer", label: "Volunteer" },
      { to: "/partner", label: "Partner With Us" },
    ],
  },
  { to: "/news", label: "News & Media" },
  { to: "/contact", label: "Contact" },
];

export function SiteHeader() {
  const [open, setOpen] = useState(false);
  const [scrolled, setScrolled] = useState(false);
  const pathname = useRouterState({ select: (s) => s.location.pathname });

  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 8);
    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
    return () => window.removeEventListener("scroll", onScroll);
  }, []);

  useEffect(() => {
    setOpen(false);
  }, [pathname]);

  return (
    <header
      className={`sticky top-0 z-50 transition-colors duration-300 ${
        scrolled ? "border-b border-border bg-background/92 backdrop-blur-xl" : "bg-background"
      }`}
    >
      <a
        href="#main"
        className="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-3 focus:z-50 focus:rounded-full focus:bg-primary focus:px-5 focus:py-2 focus:text-sm focus:text-primary-foreground"
      >
        Skip to content
      </a>

      <Container className="grid grid-cols-[minmax(0,1fr)_auto] items-center gap-6 py-4">
        <Link to="/" className="flex min-w-0 items-center gap-4">
          <img
            src={logoAsset.url}
            alt="ME2 Foundation logo"
            className="h-20 w-auto max-w-[340px] shrink-0 object-contain sm:h-28 sm:max-w-[440px]"
          />
        </Link>

        <div className="flex items-center gap-2">
          <nav className="hidden items-center gap-1 xl:flex" aria-label="Primary">
            {nav.map((item) =>
              item.children ? (
                <div key={item.label} className="group relative">
                  <Link
                    to={item.to}
                    className="inline-flex min-h-11 items-center gap-1.5 rounded-full px-4 text-sm text-muted-foreground transition-colors hover:text-primary aria-[current=page]:text-primary"
                  >
                    {item.label}
                    <ChevronDown className="size-3.5" aria-hidden="true" />
                  </Link>
                  <div className="invisible absolute left-0 top-full z-50 w-80 translate-y-1 pt-2 opacity-0 transition-all duration-200 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100">
                    <ul className="overflow-hidden rounded-2xl border border-border bg-card p-2 shadow-lift">
                      {item.children.map((child) => (
                        <li key={child.to + child.label}>
                          <Link
                            to={child.to}
                            className="block rounded-xl px-4 py-3 text-sm leading-snug text-muted-foreground transition-colors hover:bg-surface hover:text-primary"
                          >
                            {child.label}
                          </Link>
                        </li>
                      ))}
                    </ul>
                  </div>
                </div>
              ) : (
                <Link
                  key={item.to}
                  to={item.to}
                  activeProps={{ className: "text-primary" }}
                  className="inline-flex min-h-11 items-center rounded-full px-4 text-sm text-muted-foreground transition-colors hover:text-primary"
                >
                  {item.label}
                </Link>
              ),
            )}
          </nav>

          <Link
            to="/give"
            className="hidden min-h-11 items-center rounded-full bg-accent px-6 text-sm font-medium text-accent-foreground shadow-soft transition-transform hover:-translate-y-0.5 sm:inline-flex"
          >
            Give
          </Link>

          <button
            type="button"
            onClick={() => setOpen((v) => !v)}
            aria-label={open ? "Close menu" : "Open menu"}
            aria-expanded={open}
            className="grid size-11 place-items-center rounded-xl border border-border text-foreground xl:hidden"
          >
            {open ? <X className="size-5" /> : <Menu className="size-5" />}
          </button>
        </div>
      </Container>

      {open ? (
        <nav
          className="max-h-[75vh] overflow-y-auto border-t border-border bg-card xl:hidden"
          aria-label="Mobile"
        >
          <Container className="py-4">
            <ul className="divide-y divide-border">
              {nav.map((item) => (
                <li key={item.label} className="py-1">
                  <Link
                    to={item.to}
                    className="flex min-h-12 items-center text-base font-medium text-foreground"
                  >
                    {item.label}
                  </Link>
                  {item.children ? (
                    <ul className="mb-2 space-y-1 pl-4">
                      {item.children.map((child) => (
                        <li key={child.to + child.label}>
                          <Link
                            to={child.to}
                            className="flex min-h-11 items-center text-sm leading-snug text-muted-foreground"
                          >
                            {child.label}
                          </Link>
                        </li>
                      ))}
                    </ul>
                  ) : null}
                </li>
              ))}
            </ul>
            <Link
              to="/give"
              className="mt-5 flex min-h-12 items-center justify-center rounded-full bg-accent px-6 text-base font-medium text-accent-foreground"
            >
              Give
            </Link>
          </Container>
        </nav>
      ) : null}
    </header>
  );
}
