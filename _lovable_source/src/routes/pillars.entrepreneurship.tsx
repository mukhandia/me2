import { createFileRoute, Link } from "@tanstack/react-router";
import {
  ArrowRight,
  Brain,
  Wrench,
  Lightbulb,
  Rocket,
  Users,
  Building2,
  TrendingUp,
  Leaf,
  Search,
  Compass,
  HeartHandshake,
  FlaskConical,
  Handshake,
  Coins,
} from "lucide-react";
import { SiteLayout } from "@/components/site/SiteLayout";
import { PageHero } from "@/components/site/PageHero";
import { CtaBand } from "@/components/site/CtaBand";
import { Container, Heading, ListPanel, Panel, Prose, Section } from "@/components/site/ui";
import { ActionLink } from "@/components/site/Actions";
import entrepreneurshipImg from "@/assets/entrepreneurship.jpg";

/* Journey stages and role statements follow the ME2 Start Small model. */
const journey = [
  { label: "Mindset", Icon: Brain, body: "Entrepreneurial thinking nurtured while young people are still in school." },
  { label: "Skills", Icon: Wrench, body: "Practical, entrepreneurial and enterprise skills built step by step." },
  { label: "Idea", Icon: Lightbulb, body: "Recognising abilities and identifying viable opportunities nearby." },
  { label: "Starting Small", Icon: Rocket, body: "Beginning with what is available — no perfect conditions required." },
  { label: "Mentorship", Icon: Users, body: "Mentors, professionals and networks walking with each young person." },
  { label: "Establishment", Icon: Building2, body: "Support through setting up and the earliest stages of trading." },
  { label: "Growth", Icon: TrendingUp, body: "Linkages to partners for appropriate resources or starter funding." },
  { label: "Sustainability", Icon: Leaf, body: "Continued support towards greater independence and sustainability." },
] as const;

const ourRole = [
  { label: "Identify potential, interests and practical skills.", Icon: Search },
  { label: "Help young people identify viable opportunities.", Icon: Compass },
  { label: "Build entrepreneurial and practical skills.", Icon: Wrench },
  { label: "Connect them with mentors, professionals and relevant networks.", Icon: HeartHandshake },
  { label: "Support them in developing and testing small ideas.", Icon: FlaskConical },
  { label: "Walk alongside them through establishment and early growth.", Icon: Building2 },
  {
    label: "Connect promising initiatives to partners who can provide appropriate resources or starter funding.",
    Icon: Handshake,
  },
  { label: "Continue supporting them towards greater independence and sustainability.", Icon: Coins },
] as const;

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
            <li aria-current="page" className="font-medium text-foreground">
              Entrepreneurship &amp; Economic Empowerment
            </li>
          </ol>
        </nav>
      </Container>
    </div>
  );
}


const title = "Entrepreneurship & Economic Empowerment — ME2 Foundation";
const description =
  "Through the Start Small Initiative, ME2 Foundation cultivates a generation of job creators with mentorship, training, market linkages, and startup support.";

export const Route = createFileRoute("/pillars/entrepreneurship")({
  head: () => ({
    meta: [
      { title },
      { name: "description", content: description },
      { property: "og:title", content: title },
      { property: "og:description", content: description },
      { property: "og:type", content: "article" },
      { name: "twitter:card", content: "summary_large_image" },
    ],
  }),
  component: EntrepreneurshipPage,
});

function EntrepreneurshipPage() {
  return (
    <SiteLayout>
      <Breadcrumb />
      <PageHero
        eyebrow="Entrepreneurship & Economic Empowerment"
        title="Cultivating a Generation of Job Creators"
        image={entrepreneurshipImg}
        imageAlt="A young entrepreneur reviewing her products with a business mentor"
        intro={
          <p>
            Across Kenya and much of Africa, thousands of young people complete their education each
            year with aspirations for a brighter future. Yet many enter a labor market that cannot
            absorb the growing number of graduates. While formal education provides valuable
            knowledge, it often places greater emphasis on preparing learners for employment than on
            equipping them to create opportunities for themselves and others.
          </p>
        }
        actions={
          <>
            <ActionLink to="/give" variant="secondary">
              Start Your Entrepreneurial Journey
            </ActionLink>
            <ActionLink to="/volunteer" variant="outline">
              Build Your Future Through Entrepreneurship
            </ActionLink>
          </>
        }
      />

      {/* Start Small journey */}
      <Section>
        <div className="max-w-3xl">
          <p className="eyebrow text-secondary">The Start Small Journey</p>
          <Heading as="h2" size="md" className="mt-5">
            Mindset first, then one step at a time
          </Heading>
          <p className="mt-6 text-[1.0625rem] leading-[1.85] text-muted-foreground">
            Entrepreneurial thinking should be nurtured while young people are still in school, not after graduation. A
            young person does not need significant capital, fully equipped premises or a perfect business plan to take
            the first step — and we keep walking with them long after it.
          </p>
        </div>
        <ol className="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4" role="list">
          {journey.map(({ label, Icon, body }, i) => (
            <li
              key={label}
              className="reveal relative flex h-full flex-col rounded-2xl border border-border bg-card p-6 shadow-soft transition-transform duration-300 hover:-translate-y-1"
            >
              <div className="flex items-center justify-between gap-3">
                <span className="flex size-11 shrink-0 items-center justify-center rounded-xl bg-secondary/10 text-secondary">
                  <Icon className="size-5" aria-hidden="true" />
                </span>
                <span className="font-display text-2xl text-accent">{String(i + 1).padStart(2, "0")}</span>
              </div>
              <h3 className="mt-5 font-display text-2xl leading-snug">{label}</h3>
              <p className="mt-3 text-[0.9rem] leading-relaxed text-muted-foreground">{body}</p>
            </li>
          ))}
        </ol>
      </Section>

      {/* Our role */}
      <Section tone="surface">
        <div className="max-w-3xl">
          <p className="eyebrow text-primary">Our Role</p>
          <Heading as="h2" size="md" className="mt-5">
            We walk with young people — not a one-off training session
          </Heading>
        </div>
        <ul className="mt-12 grid gap-5 sm:grid-cols-2" role="list">
          {ourRole.map(({ label, Icon }) => (
            <li
              key={label}
              className="reveal flex h-full items-start gap-4 rounded-2xl border border-border bg-card p-6 shadow-soft transition-all duration-300 hover:-translate-y-1 hover:border-secondary/40 hover:shadow-lift"
            >
              <span className="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                <Icon className="size-5" aria-hidden="true" />
              </span>
              <p className="text-[0.95rem] leading-relaxed text-foreground">{label}</p>
            </li>
          ))}
        </ul>
        <div className="mt-12">
          <ActionLink to="/volunteer" variant="secondary">
            Build Your Future Through Entrepreneurship
            <ArrowRight className="size-4" aria-hidden="true" />
          </ActionLink>
        </div>
      </Section>

      <Section>
        <div className="grid gap-12 lg:grid-cols-12 lg:gap-16">
          <div className="lg:col-span-7">
            <Prose>
              <p>
                ME2 Foundation believes entrepreneurship is more than a career choice.it is a
                mindset. That mindset should be nurtured alongside formal education, enabling young
                people to recognize opportunities, solve real-world challenges, and develop the
                confidence to build sustainable livelihoods.
              </p>
              <p>
                Through our{" "}
                <strong className="font-medium text-foreground">Start Small Initiative</strong>, we
                help students and young people shift their thinking from “
                <em>Where will I find a job?</em>” to “<em>How can I create value?</em>” We encourage
                them to identify their talents, utilize the resources already available around them,
                and begin with what they have, rather than waiting for significant capital, perfect
                facilities, or ideal circumstances.
              </p>
              <p>
                Our approach is practical, progressive, and relationship-driven. We walk alongside
                aspiring entrepreneurs from the earliest stages of idea development through business
                planning, mentorship, skills development, market linkages, and enterprise growth. As
                businesses mature, we continue providing guidance until they become sustainable and
                capable of creating opportunities for others.
              </p>
              <p>
                Recognizing that access to capital remains a challenge for many young entrepreneurs,
                ME2 Foundation works with corporate partners, development organizations,
                philanthropists, and individual supporters to mobilize seed funding and startup
                support for promising ventures that demonstrate commitment, innovation, and growth
                potential.
              </p>
              <p>
                By investing in people before businesses, we are cultivating a generation of ethical
                entrepreneurs who create employment, strengthen local economies, and contribute to
                thriving communities.
              </p>
            </Prose>
          </div>
          <aside className="lg:col-span-5">
            <div className="sticky top-28 space-y-6">
              <Panel className="bg-ink text-ink-foreground">
                <p className="eyebrow text-accent">Start Small Initiative</p>
                <p className="mt-5 font-display text-2xl leading-snug sm:text-3xl">
                  How can I create value?
                </p>
              </Panel>
              <Panel>
                <p className="eyebrow text-primary">Our Approach</p>
                <p className="mt-5 text-[0.95rem] leading-[1.8] text-muted-foreground">
                  Practical, progressive, and relationship-driven — from idea development to
                  enterprise growth.
                </p>
              </Panel>
            </div>
          </aside>
        </div>
      </Section>

      <Section tone="surface">
        <div className="grid gap-8 lg:grid-cols-2">
          <ListPanel
            title="Our Focus Areas"
            items={[
              "Entrepreneurial mindset development",
              "Business ideation and innovation",
              "Mentorship and business coaching",
              "Practical entrepreneurship training",
              "Financial literacy and enterprise management",
              "Business incubation and growth support",
              "Market access and networking opportunities",
              "Startup funding through strategic partnerships",
              "Ongoing mentorship until business sustainability",
            ]}
          />
          <ListPanel
            title="Who Can Get Involved"
            items={[
              "Students",
              "Young Entrepreneurs",
              "Business Mentors",
              "Trainers and Coaches",
              "Investors",
              "Corporate Partners",
              "Financial Institutions",
              "Professional Volunteers",
              "Development Partners",
            ]}
          />
        </div>
        <div className="mt-12 flex flex-wrap items-center gap-4">
          <ActionLink to="/give" variant="secondary">
            Start Your Entrepreneurial Journey
          </ActionLink>
          <span className="text-sm text-muted-foreground">or</span>
          <ActionLink to="/volunteer" variant="outline">
            Build Your Future Through Entrepreneurship
          </ActionLink>
        </div>
      </Section>

      <CtaBand
        eyebrow="Inspire Change"
        title="Greater Impact Happens Together"
        body={<p>The most meaningful transformation is achieved through collaboration.</p>}
        primary={{ to: "/partner", label: "Partner" }}
        secondary={{ to: "/pillars", label: "Our Pillars" }}
      />
    </SiteLayout>
  );
}
