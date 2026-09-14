import { createFileRoute, Link } from "@tanstack/react-router";
import {
  GraduationCap,
  Users,
  Compass,
  HeartHandshake,
  Laptop,
  Briefcase,
  School,
  HandHeart,
  BookOpen,
  ArrowRight,
} from "lucide-react";
import { SiteLayout } from "@/components/site/SiteLayout";
import { PageHero } from "@/components/site/PageHero";
import { CtaBand } from "@/components/site/CtaBand";
import { Container, Heading, Panel, Prose, Section } from "@/components/site/ui";
import { ActionLink } from "@/components/site/Actions";
import educationImg from "@/assets/education.jpg";
import sponsorshipImg from "@/assets/sponsorship.jpg";

const title = "Education — Preparing Learners for Life, Leadership and Purpose";
const description =
  "The ME2 Foundation Education Pillar combines academic support with mentorship, leadership development, life skills, digital literacy, values formation, and career guidance.";

export const Route = createFileRoute("/pillars/education")({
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
  component: EducationPage,
});

/* Stage labels and steps follow the ME2 Program Operationalization Document. */
const journeyStages = [
  {
    stage: "Identification & Intake",
    Icon: Users,
    steps: ["Community scouting", "Needs assessments", "Child profiling", "Intake approval"],
  },
  {
    stage: "Education Support Services",
    Icon: School,
    steps: [
      "Enrollment and school placement",
      "Provision of basic needs",
      "Health and counselling support",
      "Academic monitoring and termly evaluations",
    ],
  },
  {
    stage: "Mentorship, Monitoring & Future Preparation",
    Icon: Compass,
    steps: [
      "Mentorship and coaching",
      "Leadership development and life skills",
      "Field monitoring visits and tracking key indicators",
      "Career guidance and entrepreneurship exposure",
    ],
  },
] as const;

const supportAreas = [
  { label: "Educational sponsorship and scholarships", Icon: GraduationCap },
  { label: "Mentorship and coaching", Icon: HeartHandshake },
  { label: "Leadership development", Icon: Compass },
  { label: "Life skills and personal development", Icon: Users },
  { label: "Digital literacy and emerging technologies", Icon: Laptop },
  { label: "Career guidance and entrepreneurship exposure", Icon: Briefcase },
  { label: "School partnerships", Icon: School },
  { label: "Parent and community engagement", Icon: HandHeart },
  { label: "Academic support initiatives", Icon: BookOpen },
] as const;

const audiences = [
  "Learners",
  "Parents and Guardians",
  "Schools and Educational Institutions",
  "Teachers",
  "Mentors",
  "Education Professionals",
  "Volunteers",
  "Sponsors",
  "Corporate Partners",
  "Development Partners",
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
              Education
            </li>
          </ol>
        </nav>
      </Container>
    </div>
  );
}

function EducationPage() {
  return (
    <SiteLayout>
      <Breadcrumb />

      <PageHero
        eyebrow="Education"
        title="Preparing Learners for Life, Leadership and Purpose"
        image={educationImg}
        imageAlt="Students learning together with a teacher in a bright classroom"
        intro={
          <p>
            Education should do more than prepare young people to pass examinations it should prepare them to navigate
            life, solve problems, create opportunities, and contribute meaningfully to society.
          </p>
        }
        actions={
          <>
            <ActionLink to="/give" variant="primary">
              Invest in a learner’s future
            </ActionLink>
            <ActionLink to="/sponsorship" variant="outline">
              Sponsor a Child
            </ActionLink>
          </>
        }
      />

      {/* Learner support journey */}
      <Section>
        <div className="max-w-3xl">
          <p className="eyebrow text-primary">The Learner Support Journey</p>
          <Heading as="h2" size="md" className="mt-5">
            We walk alongside every learner
          </Heading>
          <p className="mt-6 text-[1.0625rem] leading-[1.85] text-muted-foreground">
            Our support begins long before a school fee is paid and continues well beyond the classroom — from
            identifying learners in their communities to preparing them for life, leadership, purpose and future
            opportunity.
          </p>
        </div>
        <ol className="mt-12 grid gap-6 lg:grid-cols-3" role="list">
          {journeyStages.map(({ stage, Icon, steps }, i) => (
            <li
              key={stage}
              className="reveal relative flex h-full flex-col rounded-2xl border border-border bg-card p-7 shadow-soft transition-transform duration-300 hover:-translate-y-1"
            >
              <div className="flex items-center gap-4">
                <span className="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                  <Icon className="size-5" aria-hidden="true" />
                </span>
                <span className="font-display text-3xl text-accent">{String(i + 1).padStart(2, "0")}</span>
              </div>
              <h3 className="mt-5 font-display text-2xl leading-snug">{stage}</h3>
              <ul className="mt-5 space-y-3" role="list">
                {steps.map((s) => (
                  <li key={s} className="flex items-start gap-3 text-[0.95rem] leading-relaxed text-muted-foreground">
                    <span className="mt-2 size-1.5 shrink-0 rotate-45 bg-secondary" aria-hidden="true" />
                    <span className="min-w-0">{s}</span>
                  </li>
                ))}
              </ul>
              {i < journeyStages.length - 1 ? (
                <ArrowRight className="absolute right-5 top-7 size-4 text-border" aria-hidden="true" />
              ) : null}
            </li>
          ))}
        </ol>
      </Section>


      {/* Support areas */}
      <Section tone="surface">
        <div className="max-w-2xl">
          <p className="eyebrow text-secondary">How We Create Impact</p>
          <Heading as="h2" size="md" className="mt-5">
            Holistic learner development
          </Heading>
        </div>
        <div className="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
          {supportAreas.map(({ label, Icon }) => (
            <div
              key={label}
              className="reveal flex h-full items-start gap-4 rounded-2xl border border-border bg-card p-6 shadow-soft transition-all duration-300 hover:-translate-y-1 hover:border-primary/40 hover:shadow-lift"
            >
              <span className="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                <Icon className="size-5" aria-hidden="true" />
              </span>
              <p className="text-[0.95rem] leading-relaxed text-foreground">{label}</p>
            </div>
          ))}
        </div>
      </Section>

      {/* Pillar context */}
      {/* <Section size="tight">
        <div className="grid gap-4 sm:grid-cols-3">
          <div className="rounded-2xl border border-primary/40 bg-card p-6 shadow-soft">
            <p className="eyebrow text-primary">Pillar</p>
            <p className="mt-3 font-display text-2xl">Education</p>
          </div>
          <Link
            to="/pillars/entrepreneurship"
            className="rounded-2xl border border-border bg-surface p-6 transition-colors hover:border-primary/40"
          >
            <p className="eyebrow text-muted-foreground">Pillar</p>
            <p className="mt-3 font-display text-2xl text-muted-foreground">
              Entrepreneurship &amp; Economic Empowerment
            </p>
          </Link>
          <Link
            to="/pillars/church-communication"
            className="rounded-2xl border border-border bg-surface p-6 transition-colors hover:border-primary/40"
          >
            <p className="eyebrow text-muted-foreground">Pillar</p>
            <p className="mt-3 font-display text-2xl text-muted-foreground">
              Church Communication &amp; Digital Transformation
            </p>
          </Link>
        </div>
      </Section> */}

      {/* Narrative */}
      <Section tone="surface">
        <div className="grid gap-12 lg:grid-cols-12 lg:gap-16">
          <div className="lg:col-span-7">
            <Prose>
              <p>
                Across many communities, academic success is still viewed as the ultimate goal. Yet every year,
                thousands of learners complete their education only to discover that qualifications alone do not
                guarantee opportunity. Many leave school without the practical skills, confidence, mentorship, or
                direction needed to thrive in an ever-changing world.
              </p>
              <p className="font-display text-2xl italic leading-snug text-foreground">
                ME2 Foundation believes education must go beyond the classroom.
              </p>
              <p>
                Our Education Pillar is designed to nurture well-rounded individuals by combining academic support with
                mentorship, leadership development, life skills, digital literacy, values formation, and career and
                entrepreneurship guidance. We help learners discover their strengths, develop practical competencies,
                and build the confidence to pursue purposeful futures.
              </p>
              <p>
                We believe every child carries unique gifts. Our responsibility is to help them discover those gifts,
                develop them with excellence, and use them to create positive change within their families, communities,
                and beyond.
              </p>
              <p>
                Our vision is to raise a generation of ethical leaders, innovative thinkers, compassionate citizens, and
                lifelong learners who are equipped to shape a better future.
              </p>
            </Prose>
          </div>
          <aside className="lg:col-span-5">
            <div className="sticky top-28 space-y-6">
              <Panel className="bg-ink text-ink-foreground">
                <p className="eyebrow text-accent">Apex Scholars Program</p>
                <p className="mt-5 font-display text-2xl leading-snug sm:text-3xl">
                  ME2 Foundation believes education must go beyond the classroom.
                </p>
              </Panel>
              <Panel>
                <p className="eyebrow text-primary">Our Vision</p>
                <p className="mt-5 text-[0.95rem] leading-[1.8] text-muted-foreground">
                  A generation of ethical leaders, innovative thinkers, compassionate citizens, and lifelong learners.
                </p>
              </Panel>
            </div>
          </aside>
        </div>
      </Section>

      {/* Apex Scholars within Education */}
      <Section>
        <div className="overflow-hidden rounded-2xl border border-border bg-card shadow-lift">
          <div className="grid lg:grid-cols-2">
            <div className="p-8 sm:p-12">
              <p className="flex flex-wrap items-center gap-2 text-[0.75rem] text-muted-foreground">
                <span>ME2 Foundation</span>
                <ArrowRight className="size-3" aria-hidden="true" />
                <span>Education Pillar</span>
                <ArrowRight className="size-3" aria-hidden="true" />
                <span className="font-medium text-primary">Apex Scholars / Child Sponsorship Programme</span>
              </p>
              <Heading as="h2" size="md" className="mt-6">
                A programme within Education
              </Heading>
              <p className="measure mt-6 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                Through the <strong className="font-medium text-foreground">Apex Scholars Program</strong>, we identify
                bright learners whose potential is limited by financial or social barriers and connect them with
                opportunities that enable them to remain in school and flourish. But our commitment extends beyond
                scholarships. We walk alongside learners through mentorship, personal development, exposure programs,
                and continuous support that prepares them not only for examinations, but for life.
              </p>
              <div className="mt-9 flex flex-wrap gap-4">
                <ActionLink to="/sponsorship" variant="primary">
                  Sponsor a Child
                </ActionLink>
                <ActionLink to="/give" variant="outline">
                  Invest in a learner’s future
                </ActionLink>
              </div>
            </div>
            <div className="min-h-64 lg:min-h-full">
              <img
                src={sponsorshipImg}
                alt="A sponsored learner smiling with school books in hand"
                width={1600}
                height={1200}
                loading="lazy"
                className="size-full object-cover"
              />
            </div>
          </div>
        </div>
      </Section>

      {/* Who can get involved */}
      <Section tone="surface">
        <div className="max-w-2xl">
          <p className="eyebrow text-primary">Who Can Get Involved</p>
          <Heading as="h2" size="md" className="mt-5">
            Find where you fit
          </Heading>
        </div>
        <ul className="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-3" role="list">
          {audiences.map((item) => (
            <li
              key={item}
              className="reveal flex items-center gap-3 rounded-2xl border border-border bg-card px-6 py-5 text-[0.95rem] shadow-soft transition-colors duration-300 hover:border-secondary/50"
            >
              <span className="size-1.5 shrink-0 rotate-45 bg-secondary" aria-hidden="true" />
              <span className="min-w-0">{item}</span>
            </li>
          ))}
        </ul>
        <div className="mt-12">
          <ActionLink to="/give" variant="primary">
            Invest in a learner’s future
          </ActionLink>
        </div>
      </Section>

      <CtaBand
        eyebrow="Child Sponsorship"
        title="Invest in a Child's Future"
        body={<p>Every child deserves the opportunity to learn, grow, and dream beyond their circumstances.</p>}
        primary={{ to: "/sponsorship", label: "Sponsor a Child" }}
        secondary={{ to: "/pillars", label: "Our Pillars" }}
      />
    </SiteLayout>
  );
}
