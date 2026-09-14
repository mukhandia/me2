import { createFileRoute, Link } from "@tanstack/react-router";
import {
  ArrowRight,
  Compass,
  Gift,
  GraduationCap,
  Handshake,
  HeartHandshake,
  Lightbulb,
  Radio,
  Sparkles,
  Target,
  Users,
} from "lucide-react";
import { SiteLayout } from "@/components/site/SiteLayout";
import { CtaBand } from "@/components/site/CtaBand";
import {
  Container,
  Eyebrow,
  Figure,
  Heading,
  ListPanel,
  Panel,
  Prose,
  
  Section,
  StatCard,
} from "@/components/site/ui";
import { ActionLink } from "@/components/site/Actions";
import heroImg from "@/assets/hero.jpg";
import communityImg from "@/assets/community.jpg";
import educationImg from "@/assets/education.jpg";
import entrepreneurshipImg from "@/assets/entrepreneurship.jpg";
import churchImg from "@/assets/church.jpg";
import sponsorshipImg from "@/assets/sponsorship.jpg";
import volunteerImg from "@/assets/volunteer.jpg";
import partnerImg from "@/assets/partner.jpg";

const title = "ME2 Foundation — Transforming Communities. Empowering Futures.";
const description =
  "ME2 Foundation is a faith-inspired development foundation working through education, entrepreneurship, and church communication to build a legacy of hope, opportunity and service.";

export const Route = createFileRoute("/")({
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
  component: HomePage,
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

const pillars = [
  {
    icon: GraduationCap,
    eyebrow: "Education",
    title: "Preparing Learners for Life, Leadership and Purpose",
    body: "Education should do more than prepare young people to pass examinations it should prepare them to navigate life, solve problems, create opportunities, and contribute meaningfully to society.",
    image: educationImg,
    alt: "Students learning together with a teacher in a bright classroom",
    to: "/pillars/education",
  },
  {
    icon: Lightbulb,
    eyebrow: "Entrepreneurship & Economic Empowerment",
    title: "Cultivating a Generation of Job Creators",
    body: "ME2 Foundation believes entrepreneurship is more than a career choice.it is a mindset. That mindset should be nurtured alongside formal education, enabling young people to recognize opportunities, solve real-world challenges, and develop the confidence to build sustainable livelihoods.",
    image: entrepreneurshipImg,
    alt: "A young entrepreneur reviewing her products with a business mentor",
    to: "/pillars/entrepreneurship",
  },
  {
    icon: Radio,
    eyebrow: "Church Communication & Digital Transformation",
    title: "Equipping Churches for Effective Ministry in a Digital World",
    body: "The Church remains one of the most influential institutions in shaping values, strengthening families, and transforming communities. Yet many churches face challenges in communicating effectively within an increasingly digital and interconnected world.",
    image: churchImg,
    alt: "A church media team running a camera and livestream desk during a service",
    to: "/pillars/church-communication",
  },
];

const stats = [
  { value: "—", label: "Children Supported" },
  { value: "—", label: "Active Sponsors" },
  { value: "—", label: "Partner Schools" },
  { value: "—", label: "Communities Reached" },
];

const needs = [
  {
    icon: GraduationCap,
    label: "A parent or guardian looking for education support",
    to: "/pillars/education",
    action: "Education Pillar",
  },
  {
    icon: Lightbulb,
    label: "A young person interested in entrepreneurship",
    to: "/pillars/entrepreneurship",
    action: "Entrepreneurship & Economic Empowerment",
  },
  {
    icon: HeartHandshake,
    label: "A professional looking to volunteer or mentor",
    to: "/volunteer",
    action: "Volunteer",
  },
  {
    icon: Radio,
    label: "A church looking for digital transformation support",
    to: "/pillars/church-communication",
    action: "Church Communication & Digital Transformation",
  },
  {
    icon: Handshake,
    label: "A company looking for a partnership opportunity",
    to: "/partner",
    action: "Partner With Us",
  },
  {
    icon: Gift,
    label: "A donor looking for a specific programme to support",
    to: "/give",
    action: "Give",
  },
  {
    icon: Users,
    label: "Someone looking specifically for child sponsorship opportunities",
    to: "/sponsorship",
    action: "Child Sponsorship",
  },
] as const;

const participation = [
  {
    icon: Users,
    title: "Child Sponsorship",
    note: "A programme within the Education Pillar",
    to: "/sponsorship",
  },
  { icon: HeartHandshake, title: "Volunteer", note: "Give your time and skill", to: "/volunteer" },
  { icon: Handshake, title: "Partner With Us", note: "Partner as an organisation", to: "/partner" },
  { icon: Gift, title: "Give", note: "Support the work directly", to: "/give" },
] as const;


function HomePage() {
  return (
    <SiteLayout>
      {/* Hero */}
      <section className="relative isolate overflow-hidden bg-ink">
        <img
          src={heroImg}
          alt="Schoolchildren walking together outside their school in the morning light"
          width={1920}
          height={1280}
          className="absolute inset-0 size-full object-cover object-center opacity-35"
        />
        <div
          className="absolute inset-0 bg-gradient-to-b from-ink/85 via-ink/80 to-ink/95 lg:bg-gradient-to-r lg:from-ink/95 lg:via-ink/85 lg:to-ink/55"
          aria-hidden="true"
        />
        <Container className="relative py-24 text-center sm:py-32 lg:py-40">
          <div className="mx-auto max-w-3xl">
            
            <Heading as="h1" size="xl" className="rise mt-7 text-ink-foreground">
              Transforming Communities. Empowering Futures.
            </Heading>
            <p className="rise mt-7 font-display text-2xl italic text-accent sm:text-3xl">
              Building a Legacy of Hope, Opportunity and Service
            </p>
            <p className="rise mx-auto mt-8 max-w-2xl text-[1.0625rem] leading-[1.85] text-ink-foreground/85">
              Every community holds the potential to thrive. What transforms that potential into lasting impact is
              access to opportunity, knowledge, and purpose.
            </p>
            <div className="rise mt-10 flex flex-wrap justify-center gap-4">
              <ActionLink to="/give" variant="accent">
                Join the Mission
              </ActionLink>
              <ActionLink to="/pillars" variant="ghostOnInk">
                Discover Our Impact
              </ActionLink>
            </div>
          </div>
        </Container>
      </section>


      {/* Introduction */}
      <Section size="default">
        <div className="mx-auto max-w-3xl text-center">
          <Eyebrow>Our Commitment</Eyebrow>
          <Heading as="h2" size="lg" className="mt-6">
            Practical pathways to lasting change
          </Heading>
          <p className="mt-7 text-[1.0625rem] leading-[1.85] text-muted-foreground">
            Guided by our conviction that{" "}
            <strong className="font-medium text-foreground">Faith, Skill and Strategy</strong> are the foundation of
            meaningful transformation, we are building a legacy of hope, opportunity, and service.
          </p>
        </div>
      </Section>


      {/* Pillar quick access — immediately below the hero */}
      <Section tone="paper" size="default">
        <div className="max-w-3xl">
          <Eyebrow>Explore Our Three Pillars</Eyebrow>
          <Heading as="h2" size="lg" className="mt-6">
            Our Pillars of Transformation
          </Heading>
        </div>
        <div className="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
          {pillars.map(({ icon: Icon, eyebrow, title: t, body, image, alt, to }) => (
            <Link
              key={to}
              to={to}
              className="group flex h-full flex-col overflow-hidden rounded-2xl border border-border bg-card shadow-soft transition-all duration-300 hover:-translate-y-1 hover:border-primary/40 hover:shadow-lift focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
            >
              <div className="relative aspect-[16/9] overflow-hidden">
                <img
                  src={image}
                  alt={alt}
                  loading="lazy"
                  className="size-full object-cover transition-transform duration-500 group-hover:scale-[1.04]"
                />
                <span className="absolute bottom-3 left-3 grid size-11 place-items-center rounded-xl bg-accent text-accent-foreground shadow-soft">
                  <Icon className="size-5" aria-hidden="true" />
                </span>
              </div>
              <div className="flex flex-1 flex-col p-7">
                <h3 className="font-display text-2xl leading-snug">{eyebrow}</h3>
                <p className="mt-3 text-[0.95rem] font-medium leading-snug text-primary">{t}</p>
                <p className="mt-4 line-clamp-4 text-[0.95rem] leading-relaxed text-muted-foreground">{body}</p>
                <span className="mt-auto inline-flex items-center gap-2 pt-6 text-[0.95rem] font-medium text-primary">
                  Learn More
                  <ArrowRight className="size-4 transition-transform group-hover:translate-x-1" aria-hidden="true" />
                </span>
              </div>
            </Link>
          ))}
        </div>
      </Section>

      {/* Participation & support pathways */}
      <Section size="default">
        <div className="max-w-3xl">
          <Eyebrow>Ways to participate and support</Eyebrow>
          <Heading as="h2" size="md" className="mt-6">
            Choose how you would like to get involved
          </Heading>
        </div>
        <div className="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
          {participation.map(({ icon: Icon, title: t, note, to }) => (
            <Link
              key={to}
              to={to}
              className="group flex h-full flex-col rounded-2xl border border-border bg-card p-7 shadow-soft transition-all duration-300 hover:-translate-y-1 hover:border-primary/40 hover:shadow-lift focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
            >
              <span className="grid size-11 place-items-center rounded-xl bg-accent text-accent-foreground">
                <Icon className="size-5" aria-hidden="true" />
              </span>
              <h3 className="mt-6 font-display text-2xl leading-snug">{t}</h3>
              <p className="mt-3 flex-1 text-[0.9rem] leading-relaxed text-muted-foreground">{note}</p>
              <span className="mt-6 inline-flex items-center gap-2 text-[0.9rem] font-medium text-primary">
                Continue
                <ArrowRight className="size-4 transition-transform group-hover:translate-x-1" aria-hidden="true" />
              </span>
            </Link>
          ))}
        </div>
      </Section>



      {/* Guiding principle */}
      <Section tone="paper" size="default">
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


      {/* Who We Are */}
      <Section tone="surface">
        <div className="grid gap-12 lg:grid-cols-12 lg:gap-16">
          <div className="lg:col-span-6">
            <Eyebrow>Who We Are</Eyebrow>
            <Heading as="h2" size="md" className="mt-6">
              Building a Legacy of Transformation
            </Heading>
            <Prose className="mt-7">
              <p>
                ME2 Foundation is a faith-inspired development foundation committed to unlocking human potential and
                strengthening communities through practical, sustainable solutions.
              </p>
              <p>
                Our work is centered on three interconnected pillars; Education, Entrepreneurship & Economic
                Empowerment, and Church Communication & Digital Engagement. Together, these pillars create opportunities
                for people to learn, innovate, lead, and contribute meaningfully to society.
              </p>
            </Prose>
            <div className="mt-8">
              <Link
                to="/who-we-are"
                className="group inline-flex min-h-11 items-center gap-2 text-[0.95rem] font-medium text-primary"
              >
                Read our full story
                <ArrowRight className="size-4 transition-transform group-hover:translate-x-1" aria-hidden="true" />
              </Link>
            </div>
          </div>
          <div className="flex flex-col lg:col-span-6">
            <Figure
              src={communityImg}
              alt="Volunteers and community members planning together around a table"
              ratio="4/3"
            />
            <Panel className="mt-6 h-auto bg-ink text-ink-foreground">
              <p className="eyebrow text-accent">Our Purpose</p>
              <p className="mt-5 font-display text-2xl leading-snug sm:text-3xl">
                To build a legacy platform that empowers communities through education, entrepreneurship, and digital
                faith engagement.
              </p>
            </Panel>
          </div>
        </div>
      </Section>

      {/* Mission */}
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
              We advance sustainable community transformation by expanding access to education, nurturing
              entrepreneurship, strengthening church communication, and building strategic partnerships that create
              opportunity, restore dignity, and inspire hope.
            </p>
          </div>
        </Container>
      </section>


      {/* Impact approach */}
      <Section tone="surface">
        <div className="grid gap-12 lg:grid-cols-12 lg:gap-16">
          <div className="lg:col-span-5">
            <Eyebrow>Our Impact Approach</Eyebrow>
            <Heading as="h2" size="md" className="mt-6">
              Creating Change That Lasts
            </Heading>
          </div>
          <Prose className="lg:col-span-7">
            <p>
              Meaningful transformation does not happen through projects alone, it happens when people are equipped,
              institutions are strengthened, and communities take ownership of their future.
            </p>
            <p>
              Our approach combines education, entrepreneurship, church engagement, strategic partnerships, and
              community participation to create solutions that are practical, sustainable, and locally driven.
            </p>
            <p>
              By investing in people rather than dependency, we help communities build resilience, unlock opportunity,
              and create lasting impact for generations to come.
            </p>
          </Prose>
        </div>
        <dl className="mt-16 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
          {stats.map((s) => (
            <div key={s.label}>
              <StatCard value={s.value} label={s.label} />
            </div>
          ))}
        </dl>
      </Section>

      {/* Child Sponsorship */}
      <Section>
        <div className="grid gap-12 lg:grid-cols-12 lg:items-center lg:gap-16">
          <div className="lg:col-span-6">
            <Figure
              src={sponsorshipImg}
              alt="A girl in school uniform holding her notebook beside her guardian"
              ratio="4/3"
            />
          </div>
          <div className="lg:col-span-6">
            <Eyebrow>Be Part of the Change</Eyebrow>
            <p className="mt-4 text-[0.8rem] text-muted-foreground">
              A programme within our{" "}
              <Link to="/pillars/education" className="font-medium text-primary hover:underline">
                Education Pillar
              </Link>
            </p>
            <Heading as="h2" size="lg" className="mt-4">
              Child Sponsorship
            </Heading>

            <p className="mt-5 font-display text-2xl italic text-secondary">Invest in a Child's Future</p>
            <Prose className="mt-7">
              <p>Every child deserves the opportunity to learn, grow, and dream beyond their circumstances.</p>
              <p>
                Sponsorship is more than meeting immediate needs, it is investing in a child's future and helping them
                realize their God-given potential.
              </p>
            </Prose>
            <div className="mt-8 flex flex-wrap gap-4">
              <ActionLink to="/sponsorship" variant="accent">
                Sponsor a Child
              </ActionLink>
            </div>
          </div>
        </div>
      </Section>

      {/* Volunteer / Partner */}
      <Section tone="surface">
        <div className="grid gap-10 lg:grid-cols-2">
          <Panel className="overflow-hidden p-0" interactive>
            <img
              src={volunteerImg}
              alt="Professional volunteers and young mentees working together outdoors"
              width={1600}
              height={1200}
              loading="lazy"
              className="aspect-[16/9] w-full object-cover"
            />
            <div className="flex flex-1 flex-col p-8">
              <Eyebrow>Volunteer With Us</Eyebrow>
              <Heading as="h2" size="sm" className="mt-5">
                Your Skills Can Transform Lives
              </Heading>
              <p className="mt-5 flex-1 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                Every profession has the power to create meaningful impact.
              </p>
              <div className="mt-7">
                <ActionLink to="/volunteer" variant="primary">
                  Volunteer
                </ActionLink>
              </div>
            </div>
          </Panel>

          <Panel className="overflow-hidden p-0" interactive>
            <img
              src={partnerImg}
              alt="Community leaders and corporate partners meeting around plans"
              width={1600}
              height={1200}
              loading="lazy"
              className="aspect-[16/9] w-full object-cover"
            />
            <div className="flex flex-1 flex-col p-8">
              <Eyebrow>Partner With Us</Eyebrow>
              <Heading as="h2" size="sm" className="mt-5">
                Greater Impact Happens Together
              </Heading>
              <p className="mt-5 flex-1 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                The most meaningful transformation is achieved through collaboration.
              </p>
              <div className="mt-7">
                <ActionLink to="/partner" variant="secondary">
                  Partner
                </ActionLink>
              </div>
            </div>
          </Panel>
        </div>
      </Section>

      {/* Give */}
      <Section>
        <div className="grid gap-12 lg:grid-cols-12 lg:gap-16">
          <div className="lg:col-span-6">
            <Eyebrow>Give</Eyebrow>
            <Heading as="h2" size="lg" className="mt-6">
              Every Gift Creates Opportunity
            </Heading>
            <Prose className="mt-7">
              <p>Giving is more than making a donation, it is investing in people, ideas, and sustainable change.</p>
              <p>
                Your generosity helps educate children, mentor entrepreneurs, strengthen churches, mobilize volunteers,
                and support program that transform lives and build resilient communities.
              </p>
            </Prose>
            <div className="mt-8">
              <ActionLink to="/give" variant="accent">
                Donate
              </ActionLink>
            </div>
          </div>
          <div className="lg:col-span-6">
            <ListPanel
              title="Support"
              items={[
                "Education",
                "Child Sponsorship",
                "Entrepreneurship & Economic Empowerment",
                "Church Communication & Digital Engagement",
                "Community Initiatives",
                "General Foundation Fund",
              ]}
            />
          </div>
        </div>
      </Section>

      {/* Visitor pathways — go straight to what you need */}
      <section className="border-b border-border bg-surface">
        <Container className="py-12 sm:py-14">
          <div className="flex flex-wrap items-end justify-between gap-4">
            <div>
              <Eyebrow>Find your pathway</Eyebrow>
              <h2 className="mt-4 font-display text-3xl leading-tight sm:text-4xl">
                What are you looking for?
              </h2>
            </div>
            <Link
              to="/pillars"
              className="inline-flex min-h-11 items-center gap-2 text-sm font-medium text-primary hover:underline"
            >
              See everything ME2 does
              <ArrowRight className="size-4" aria-hidden="true" />
            </Link>
          </div>

          <ul className="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3" role="list">
            {needs.map(({ icon: Icon, label, to, action }) => (
              <li key={label}>
                <Link
                  to={to}
                  className="group flex h-full items-start gap-4 rounded-2xl border border-border bg-card p-5 shadow-soft transition-all duration-300 hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-lift focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                >
                  <span className="grid size-10 shrink-0 place-items-center rounded-xl bg-primary/8 text-primary">
                    <Icon className="size-5" aria-hidden="true" />
                  </span>
                  <span className="min-w-0">
                    <span className="block text-[0.95rem] font-medium leading-snug text-foreground">
                      {label}
                    </span>
                    <span className="mt-2 inline-flex items-center gap-1.5 text-[0.8rem] font-medium text-primary">
                      {action}
                      <ArrowRight
                        className="size-3.5 transition-transform group-hover:translate-x-1"
                        aria-hidden="true"
                      />
                    </span>
                  </span>
                </Link>
              </li>
            ))}
          </ul>
        </Container>
      </section>

      <CtaBand
        eyebrow="Your legacy begins here"
        title="Your legacy begins here"
        body={
          <>
            <p>
              ME2 Foundation is more than an organization. It is a growing community of people committed to creating
              lasting change.
            </p>
            <p>
              Whether you choose to volunteer, mentor, sponsor a child, strengthen your church, partner with us, or
              invest in community transformation, your contribution becomes part of a larger story of hope, opportunity,
              and impact.
            </p>
            <p className="font-display text-xl italic text-accent sm:text-2xl">
              Together, we are transforming communities and empowering futures. Volunteer. Mentor. Partner. Give.
              Inspire Change.
            </p>
          </>
        }
        primary={{ to: "/give", label: "Give" }}
        secondary={{ to: "/volunteer", label: "Volunteer" }}
      />
    </SiteLayout>
  );
}
