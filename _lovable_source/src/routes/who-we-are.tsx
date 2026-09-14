import { createFileRoute } from "@tanstack/react-router";
import { Compass, Sparkles, Target } from "lucide-react";
import { SiteLayout } from "@/components/site/SiteLayout";
import { PageHero } from "@/components/site/PageHero";
import { CtaBand } from "@/components/site/CtaBand";
import { Container, Eyebrow, Figure, Heading, Panel, Prose, Section } from "@/components/site/ui";
import communityImg from "@/assets/community.jpg";

const title = "Who We Are — ME2 Foundation";
const description =
  "ME2 Foundation is a faith-inspired development foundation committed to unlocking human potential and strengthening communities through practical, sustainable solutions.";

export const Route = createFileRoute("/who-we-are")({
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
  component: WhoWeArePage,
});

const principles = [
  { icon: Sparkles, title: "Faith", body: "inspires compassion, integrity, and purpose." },
  {
    icon: Compass,
    title: "Skill",
    body: "equips people with knowledge, innovation, and practical solutions.",
  },
  {
    icon: Target,
    title: "Strategy",
    body: "transforms vision into measurable, sustainable impact.",
  },
];

function WhoWeArePage() {
  return (
    <SiteLayout>
      <PageHero
        eyebrow="Who We Are"
        title="Building a Legacy of Transformation"
        image={communityImg}
        imageAlt="Volunteers and community members planning together around a table"
        intro={
          <p>
            ME2 Foundation is a faith-inspired development foundation committed to unlocking human
            potential and strengthening communities through practical, sustainable solutions.
          </p>
        }
      />

      <Section>
        <div className="grid gap-12 lg:grid-cols-12 lg:gap-16">
          <div className="lg:col-span-7">
            <Prose>
              <p>
                Our work is centered on three interconnected pillars; Education, Entrepreneurship &
                Economic Empowerment, and Church Communication & Digital Engagement. Together, these
                pillars create opportunities for people to learn, innovate, lead, and contribute
                meaningfully to society.
              </p>
              <p>
                Rather than delivering short-term interventions, we invest in people, institutions,
                and strategic partnerships that create lasting transformation. We believe sustainable
                change happens when communities are equipped with the knowledge, opportunities, and
                confidence to shape their own future.
              </p>
            </Prose>
          </div>
          <div className="lg:col-span-5">
            <Panel className="bg-ink text-ink-foreground">
              <p className="eyebrow text-accent">Our Purpose</p>
              <p className="mt-5 font-display text-2xl leading-snug sm:text-3xl">
                To build a legacy platform that empowers communities through education,
                entrepreneurship, and digital faith engagement.
              </p>
            </Panel>
          </div>
        </div>
      </Section>

      <section className="bg-primary text-primary-foreground">
        <Container className="py-20 sm:py-24">
          <div className="grid gap-10 lg:grid-cols-12 lg:items-center lg:gap-16">
            <div className="lg:col-span-5">
              <p className="eyebrow text-accent">Our Mission</p>
              <Heading as="h2" size="lg" className="mt-6">
                Transforming Communities. Empowering Futures.
              </Heading>
            </div>
            <p className="text-[1.0625rem] leading-[1.85] text-primary-foreground/90 lg:col-span-7 lg:text-lg">
              We advance sustainable community transformation by expanding access to education,
              nurturing entrepreneurship, strengthening church communication, and building strategic
              partnerships that create opportunity, restore dignity, and inspire hope.
            </p>
          </div>
        </Container>
      </section>

      <Section tone="surface">
        <div className="grid gap-12 lg:grid-cols-12 lg:gap-16">
          <div className="lg:col-span-4">
            <Eyebrow>Our Guiding Principle</Eyebrow>
            <Heading as="h2" size="lg" className="mt-6">
              Faith. Skill. Strategy.
            </Heading>
            <p className="measure mt-6 text-[1.0625rem] leading-[1.85] text-muted-foreground">
              These three principles define who we are and guide everything we do.
            </p>
            <p className="mt-6 text-[1.0625rem] leading-[1.85] text-muted-foreground">
              Together, they shape every program, partnership, and opportunity we create.
            </p>
          </div>
          <div className="grid gap-6 sm:grid-cols-3 lg:col-span-8">
            {principles.map(({ icon: Icon, title: t, body }) => (
              <Panel key={t} interactive>
                <span className="grid size-12 place-items-center rounded-xl bg-primary/8 text-primary">
                  <Icon className="size-6" aria-hidden="true" />
                </span>
                <h3 className="mt-7 font-display text-3xl">{t}</h3>
                <p className="mt-3 text-[0.95rem] leading-relaxed text-muted-foreground">{body}</p>
              </Panel>
            ))}
          </div>
        </div>
      </Section>

      <Section>
        <div className="grid gap-12 lg:grid-cols-12 lg:gap-16">
          <div className="lg:col-span-5">
            <Eyebrow>Our Impact Approach</Eyebrow>
            <Heading as="h2" size="md" className="mt-6">
              Creating Change That Lasts
            </Heading>
          </div>
          <Prose className="lg:col-span-7">
            <p>
              Meaningful transformation does not happen through projects alone, it happens when
              people are equipped, institutions are strengthened, and communities take ownership of
              their future.
            </p>
            <p>
              Our approach combines education, entrepreneurship, church engagement, strategic
              partnerships, and community participation to create solutions that are practical,
              sustainable, and locally driven.
            </p>
            <p>
              By investing in people rather than dependency, we help communities build resilience,
              unlock opportunity, and create lasting impact for generations to come.
            </p>
          </Prose>
        </div>
      </Section>

      <CtaBand
        eyebrow="Inspire Change"
        title="Your legacy begins here"
        body={
          <p>
            ME2 Foundation is more than an organization. It is a growing community of people
            committed to creating lasting change.
          </p>
        }
        primary={{ to: "/give", label: "Give" }}
        secondary={{ to: "/pillars", label: "Our Pillars" }}
      />
    </SiteLayout>
  );
}
