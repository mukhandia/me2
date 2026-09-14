import { createFileRoute, Link } from "@tanstack/react-router";
import { HeartHandshake } from "lucide-react";
import { SiteLayout } from "@/components/site/SiteLayout";
import { PageHero } from "@/components/site/PageHero";
import { CtaBand } from "@/components/site/CtaBand";
import { Container, Figure, Heading, Panel, Prose, Section, StatCard } from "@/components/site/ui";
import { ActionLink } from "@/components/site/Actions";
import sponsorshipImg from "@/assets/sponsorship.jpg";

const title = "Child Sponsorship — A Programme of the Education Pillar | ME2 Foundation";
const description =
  "Our Child Sponsorship Program connects compassionate sponsors with children who need educational support, mentorship, and holistic care.";


export const Route = createFileRoute("/sponsorship")({
  head: () => ({
    meta: [
      { title },
      { name: "description", content: description },
      { property: "og:title", content: title },
      { property: "og:description", content: description },
      { property: "og:type", content: "website" },
      { name: "twitter:card", content: "summary_large_image" },
    ],
  }),
  component: SponsorshipPage,
});

const ways = [
  "Sponsor a Child",
  "Support School Fees",
  "Support Health & Wellbeing",
  "Become a Mentor",
  "Refer a Child",
];

const stats = [
  { value: "—", label: "Children Supported" },
  { value: "—", label: "Active Sponsors" },
  { value: "—", label: "Partner Schools" },
  { value: "—", label: "Communities Reached" },
];

function Breadcrumb() {
  return (
    <div className="border-b border-border bg-background">
      <Container className="py-4">
        <nav aria-label="Breadcrumb">
          <ol className="flex flex-wrap items-center gap-2 text-[0.8rem] text-muted-foreground">
            <li>
              <Link to="/" className="hover:text-primary">
                ME2 Foundation
              </Link>
            </li>
            <li aria-hidden="true">/</li>
            <li>
              <Link to="/pillars" className="hover:text-primary">
                Our Pillars
              </Link>
            </li>
            <li aria-hidden="true">/</li>
            <li>
              <Link to="/pillars/education" className="hover:text-primary">
                Education
              </Link>
            </li>
            <li aria-hidden="true">/</li>
            <li aria-current="page" className="font-medium text-foreground">
              Child Sponsorship Programme
            </li>
          </ol>
        </nav>
      </Container>
    </div>
  );
}

function SponsorshipPage() {
  return (
    <SiteLayout>
      <Breadcrumb />

      <PageHero
        eyebrow="A Programme within the Education Pillar"
        title="Child Sponsorship"
        subtitle="Invest in a Child's Future"
        image={sponsorshipImg}
        imageAlt="A girl in school uniform holding her notebook beside her guardian"
        intro={
          <p>
            Every child deserves the opportunity to learn, grow, and dream beyond their
            circumstances.
          </p>
        }
        actions={
          <>
            <ActionLink to="/give" variant="accent">
              <HeartHandshake className="size-5" aria-hidden="true" />
              Sponsor a Child
            </ActionLink>
            <ActionLink to="/pillars/education" variant="outline">
              Back to the Education Pillar
            </ActionLink>
          </>
        }
      />

      <Section tone="surface">
        <Panel>
          <p className="text-[0.8rem] uppercase tracking-[0.18em] text-muted-foreground">
            How this fits together
          </p>
          <ol className="mt-5 flex flex-wrap items-center gap-3 text-sm">
            <li className="rounded-full border border-border bg-surface px-4 py-2 font-medium">
              ME2 Foundation
            </li>
            <li aria-hidden="true" className="text-accent">
              →
            </li>
            <li className="rounded-full border border-border bg-surface px-4 py-2 font-medium">
              <Link to="/pillars/education" className="hover:text-primary">
                Education Pillar
              </Link>
            </li>
            <li aria-hidden="true" className="text-accent">
              →
            </li>
            <li className="rounded-full bg-primary px-4 py-2 font-medium text-primary-foreground">
              Child Sponsorship Programme
            </li>
          </ol>
          <p className="measure mt-6 text-[1.0625rem] leading-[1.85] text-muted-foreground">
            Child Sponsorship is one of the ways ME2 Foundation delivers its Education Pillar — a
            pathway through which individuals and partners support vulnerable learners.
          </p>
        </Panel>
      </Section>


      <Section>
        <div className="grid gap-12 lg:grid-cols-12 lg:gap-16">
          <div className="lg:col-span-7">
            <Prose>
              <p>
                Our Child Sponsorship Program connects compassionate sponsors with children who need
                educational support, mentorship, and holistic care. Through carefully managed
                sponsorship, every child receives the encouragement, opportunities, and support
                needed to thrive.
              </p>
              <p>
                Sponsorship is more than meeting immediate needs, it is investing in a child's future
                and helping them realize their God-given potential.
              </p>
            </Prose>
          </div>
          <div className="lg:col-span-5">
            <Panel>
              <Heading as="h2" size="sm">
                Ways to Get Involved
              </Heading>
              <span className="mt-4 block h-px w-12 bg-accent" aria-hidden="true" />
              <ul className="mt-6 space-y-3" role="list">
                {ways.map((way) => (
                  <li
                    key={way}
                    className="flex min-h-11 items-center gap-3 rounded-xl border border-border bg-surface px-5 py-3 text-[0.95rem] font-medium"
                  >
                    <HeartHandshake className="size-5 shrink-0 text-secondary" aria-hidden="true" />
                    <span className="min-w-0">{way}</span>
                  </li>
                ))}
              </ul>
            </Panel>
          </div>
        </div>

        <dl className="mt-16 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
          {stats.map((s) => (
            <div key={s.label}>
              <StatCard value={s.value} label={s.label} />
            </div>
          ))}
        </dl>
      </Section>

      <Section tone="surface">
        <div className="grid gap-12 lg:grid-cols-12 lg:items-center lg:gap-16">
          <div className="lg:col-span-6">
            <Figure
              src={sponsorshipImg}
              alt="A sponsored learner with her guardian outside school"
              ratio="4/3"
            />
          </div>
          <div className="lg:col-span-6">
            <Heading as="h2" size="md">
              The Sponsor Experience
            </Heading>
            <p className="measure mt-6 text-[1.0625rem] leading-[1.85] text-muted-foreground">
              Sponsors follow their child's journey through a dedicated portal — profile, progress
              timeline, academic reports, health updates, documents, and communication history.
            </p>
            <div className="mt-8 flex flex-wrap gap-4">
              <ActionLink to="/portal/sponsor" variant="outline">
                Preview the Sponsor Dashboard
              </ActionLink>
            </div>
          </div>
        </div>
      </Section>

      <CtaBand
        eyebrow="Inspire Change"
        title="Invest in a Child's Future"
        body={
          <p>
            Every child deserves the opportunity to learn, grow, and dream beyond their
            circumstances.
          </p>
        }
        primary={{ to: "/give", label: "Sponsor a Child" }}
        secondary={{ to: "/contact", label: "Contact" }}
      />
    </SiteLayout>
  );
}
