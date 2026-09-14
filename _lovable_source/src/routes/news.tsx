import { createFileRoute } from "@tanstack/react-router";
import { SiteLayout } from "@/components/site/SiteLayout";
import { PageHero } from "@/components/site/PageHero";
import { CtaBand } from "@/components/site/CtaBand";
import { Heading, Panel, Section } from "@/components/site/ui";
import communityImg from "@/assets/community.jpg";
import educationImg from "@/assets/education.jpg";
import churchImg from "@/assets/church.jpg";

const title = "News & Media — ME2 Foundation";
const description =
  "Stories, updates, and media resources from ME2 Foundation across education, entrepreneurship, and church communication.";

export const Route = createFileRoute("/news")({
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
  component: NewsPage,
});

const categories = [
  { label: "Education", image: educationImg, alt: "Learners in a classroom" },
  { label: "Community Initiatives", image: communityImg, alt: "Community members planning" },
  { label: "Church Communication", image: churchImg, alt: "Church media team at work" },
];

const resources = [
  "Organizational Profile",
  "Brand Guidelines",
  "Logos",
  "Photography",
  "Videos",
  "Downloads",
];

function NewsPage() {
  return (
    <SiteLayout>
      <PageHero
        eyebrow="News & Media"
        title="Stories of hope, opportunity, and impact"
        intro={
          <p>
            This is where ME2 Foundation stories, programme updates, and media resources will be
            published as they are released.
          </p>
        }
      />

      <Section>
        <div className="grid gap-10 lg:grid-cols-3">
          {categories.map((c) => (
            <article
              key={c.label}
              className="flex h-full flex-col overflow-hidden rounded-2xl border border-border bg-card shadow-soft transition-all duration-300 hover:-translate-y-1 hover:shadow-lift"
            >
              <img
                src={c.image}
                alt={c.alt}
                width={1600}
                height={1200}
                loading="lazy"
                className="aspect-[16/9] w-full object-cover"
              />
              <div className="flex flex-1 flex-col p-8">
                <p className="eyebrow text-primary">{c.label}</p>
                <Heading as="h2" size="sm" className="mt-4">
                  Coming soon
                </Heading>
                <p className="mt-4 flex-1 text-[0.95rem] leading-relaxed text-muted-foreground">
                  Updates from this pillar will appear here.
                </p>
              </div>
            </article>
          ))}
        </div>
      </Section>

      <Section tone="surface">
        <div className="grid gap-10 lg:grid-cols-12 lg:gap-16">
          <div className="lg:col-span-5">
            <Heading as="h2" size="md">
              Media & Resource Centre
            </Heading>
            <p className="measure mt-6 text-[1.0625rem] leading-[1.85] text-muted-foreground">
              A single place for partners, media, and churches to access approved ME2 Foundation
              materials.
            </p>
          </div>
          <div className="lg:col-span-7">
            <Panel>
              <ul className="grid gap-3 sm:grid-cols-2" role="list">
                {resources.map((r) => (
                  <li
                    key={r}
                    className="flex min-h-12 items-center rounded-xl border border-border bg-surface px-5 text-[0.95rem] text-muted-foreground"
                  >
                    {r}
                  </li>
                ))}
              </ul>
            </Panel>
          </div>
        </div>
      </Section>

      <CtaBand
        eyebrow="Inspire Change"
        title="Your legacy begins here"
        primary={{ to: "/give", label: "Give" }}
        secondary={{ to: "/contact", label: "Contact" }}
      />
    </SiteLayout>
  );
}
