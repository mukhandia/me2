import { createFileRoute, Link } from "@tanstack/react-router";
import { ArrowRight, LayoutDashboard, ShieldCheck, Users } from "lucide-react";
import { SiteLayout } from "@/components/site/SiteLayout";
import { PageHero } from "@/components/site/PageHero";
import { Heading, Panel, Section } from "@/components/site/ui";

const title = "Portals — ME2 Foundation";
const description =
  "Design templates for the ME2 Foundation sponsor portal and administrative dashboard, including KPIs, reports, and user management.";

export const Route = createFileRoute("/portal/")({
  head: () => ({
    meta: [
      { title },
      { name: "description", content: description },
      { property: "og:title", content: title },
      { property: "og:description", content: description },
      { property: "og:type", content: "website" },
      { name: "twitter:card", content: "summary_large_image" },
      { name: "robots", content: "noindex" },
    ],
  }),
  component: PortalIndex,
});

const roles = [
  "Administrator",
  "Sponsor",
  "Donor",
  "Beneficiary / Child",
  "Youth Participant",
  "Church",
  "Partner Organization",
];

const templates = [
  {
    to: "/portal/sponsor",
    icon: Users,
    label: "Sponsor Dashboard",
    body: "Welcome banner, sponsored child, academic performance, attendance, health reports, photos, messages, donation history, documents, notifications, and settings.",
  },
  {
    to: "/portal/admin",
    icon: LayoutDashboard,
    label: "Administrative Dashboard",
    body: "Analytics, sponsors, children, sponsorship matching, donations, volunteers, programmes, monitoring & evaluation, reports, user management, and audit logs.",
  },
];

function PortalIndex() {
  return (
    <SiteLayout>
      <PageHero
        eyebrow="Portals"
        title="Dashboard design templates"
        intro={
          <p>
            These screens are interface templates only — layout, hierarchy, and states — with
            placeholder data and no backend connected yet.
          </p>
        }
      />

      <Section>
        <div className="grid gap-10 lg:grid-cols-2">
          {templates.map(({ to, icon: Icon, label, body }) => (
            <Panel key={to} interactive>
              <span className="grid size-12 place-items-center rounded-xl bg-primary/8 text-primary">
                <Icon className="size-6" aria-hidden="true" />
              </span>
              <Heading as="h2" size="sm" className="mt-6">
                {label}
              </Heading>
              <p className="mt-4 flex-1 text-[0.95rem] leading-[1.8] text-muted-foreground">
                {body}
              </p>
              <Link
                to={to}
                className="group mt-7 inline-flex min-h-11 items-center gap-2 text-[0.95rem] font-medium text-primary"
              >
                Open template
                <ArrowRight
                  className="size-4 transition-transform group-hover:translate-x-1"
                  aria-hidden="true"
                />
              </Link>
            </Panel>
          ))}
        </div>
      </Section>

      <Section tone="surface">
        <div className="grid gap-10 lg:grid-cols-12 lg:gap-16">
          <div className="lg:col-span-5">
            <Heading as="h2" size="md">
              User Roles
            </Heading>
            <p className="measure mt-6 text-[1.0625rem] leading-[1.85] text-muted-foreground">
              Each role is designed to receive a tailored dashboard and user experience.
            </p>
            <p className="mt-6 inline-flex items-center gap-2 text-sm text-secondary">
              <ShieldCheck className="size-5" aria-hidden="true" />
              Permissions applied per role
            </p>
          </div>
          <div className="lg:col-span-7">
            <ul className="grid gap-3 sm:grid-cols-2" role="list">
              {roles.map((r) => (
                <li
                  key={r}
                  className="flex min-h-12 items-center rounded-xl border border-border bg-card px-5 text-[0.95rem] text-muted-foreground shadow-soft"
                >
                  {r}
                </li>
              ))}
            </ul>
          </div>
        </div>
      </Section>
    </SiteLayout>
  );
}
