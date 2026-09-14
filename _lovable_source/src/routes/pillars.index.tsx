import { createFileRoute, Link } from "@tanstack/react-router";
import { ArrowRight, GraduationCap, Lightbulb, Radio } from "lucide-react";
import { SiteLayout } from "@/components/site/SiteLayout";
import { PageHero } from "@/components/site/PageHero";
import { CtaBand } from "@/components/site/CtaBand";
import { Figure, Heading, Section } from "@/components/site/ui";
import { ActionLink } from "@/components/site/Actions";
import educationImg from "@/assets/education.jpg";
import entrepreneurshipImg from "@/assets/entrepreneurship.jpg";
import churchImg from "@/assets/church.jpg";

const title = "Our Pillars of Transformation — ME2 Foundation";
const description =
  "Education, Entrepreneurship & Economic Empowerment, and Church Communication & Digital Transformation — the three interconnected pillars of ME2 Foundation.";

export const Route = createFileRoute("/pillars/")({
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
  component: PillarsPage,
});

const pillars = [
  {
    icon: GraduationCap,
    eyebrow: "Education",
    title: "Preparing Learners for Life, Leadership and Purpose",
    body: "Education should do more than prepare young people to pass examinations it should prepare them to navigate life, solve problems, create opportunities, and contribute meaningfully to society.",
    image: educationImg,
    alt: "Students learning together with a teacher in a bright classroom",
    to: "/pillars/education",
    programme: { to: "/sponsorship", label: "Child Sponsorship Programme" },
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

function PillarsPage() {
  return (
    <SiteLayout>
      <PageHero
        eyebrow="Our Pillars of Transformation"
        title="Three interconnected pillars"
        intro={
          <p>
            Our work is centered on three interconnected pillars; Education, Entrepreneurship &
            Economic Empowerment, and Church Communication & Digital Engagement. Together, these
            pillars create opportunities for people to learn, innovate, lead, and contribute
            meaningfully to society.
          </p>
        }
      />

      <Section>
        <div className="grid gap-10 lg:grid-cols-3">
          {pillars.map(({ icon: Icon, eyebrow, title: t, body, image, alt, to, ...rest }) => (
            <article
              key={t}
              className="flex h-full flex-col overflow-hidden rounded-2xl border border-border bg-card shadow-soft transition-all duration-300 hover:-translate-y-1 hover:shadow-lift"
            >
              <Figure src={image} alt={alt} ratio="16/9" className="[&_div]:rounded-none [&_div]:shadow-none" />
              <div className="flex flex-1 flex-col p-8">
                <span className="grid size-11 place-items-center rounded-xl bg-accent text-accent-foreground">
                  <Icon className="size-5" aria-hidden="true" />
                </span>
                <p className="eyebrow mt-6 text-primary">{eyebrow}</p>
                <Heading as="h2" size="sm" className="mt-4">
                  {t}
                </Heading>
                <p className="mt-5 flex-1 text-[0.95rem] leading-[1.8] text-muted-foreground">
                  {body}
                </p>
                {"programme" in rest && rest.programme ? (
                  <p className="mt-6 border-l-2 border-accent pl-4 text-[0.85rem] text-muted-foreground">
                    Delivered in part through the{" "}
                    <Link to={rest.programme.to} className="font-medium text-primary hover:underline">
                      {rest.programme.label}
                    </Link>
                  </p>
                ) : null}
                <div className="mt-7">
                  <ActionLink to={to} variant="outline">
                    Read more
                    <ArrowRight className="size-4" aria-hidden="true" />
                  </ActionLink>
                </div>
              </div>
            </article>
          ))}

        </div>
      </Section>

      <CtaBand
        eyebrow="Inspire Change"
        title="Together, we are transforming communities and empowering futures."
        primary={{ to: "/give", label: "Give" }}
        secondary={{ to: "/volunteer", label: "Volunteer" }}
      />
    </SiteLayout>
  );
}
