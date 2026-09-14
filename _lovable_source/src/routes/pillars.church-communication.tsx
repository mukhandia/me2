import { createFileRoute } from "@tanstack/react-router";
import { SiteLayout } from "@/components/site/SiteLayout";
import { PageHero } from "@/components/site/PageHero";
import { CtaBand } from "@/components/site/CtaBand";
import { ListPanel, Panel, Prose, Section } from "@/components/site/ui";
import { ActionLink } from "@/components/site/Actions";
import churchImg from "@/assets/church.jpg";

const title = "Church Communication & Digital Transformation — ME2 Foundation";
const description =
  "ME2 Foundation partners with churches to strengthen communication systems, improve digital engagement, and build capacity to reach every generation.";

export const Route = createFileRoute("/pillars/church-communication")({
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
  component: ChurchPage,
});

function ChurchPage() {
  return (
    <SiteLayout>
      <PageHero
        eyebrow="Church Communication & Digital Transformation"
        title="Equipping Churches for Effective Ministry in a Digital World"
        image={churchImg}
        imageAlt="A church media team running a camera and livestream desk during a service"
        intro={
          <p>
            The Church remains one of the most influential institutions in shaping values,
            strengthening families, and transforming communities. Yet many churches face challenges
            in communicating effectively within an increasingly digital and interconnected world.
          </p>
        }
        actions={
          <ActionLink to="/contact" variant="primary">
            Transform Your Church's Digital Ministry
          </ActionLink>
        }
      />

      <Section>
        <div className="grid gap-12 lg:grid-cols-12 lg:gap-16">
          <div className="lg:col-span-7">
            <Prose>
              <p className="font-display text-2xl italic leading-snug text-foreground">
                ME2 Foundation exists to help churches bridge that gap.
              </p>
              <p>
                Through our Church Communication & Digital Transformation Pillar, we partner with
                churches to strengthen communication systems, improve digital engagement, and build
                the capacity needed to reach every generation with clarity, excellence, and
                relevance.
              </p>
              <p>
                We believe communication is not merely an administrative function; it is a ministry.
                When churches communicate well, they disciple more effectively, build stronger
                communities, engage younger generations, and extend their impact far beyond the
                church building.
              </p>
              <p>
                Our support goes beyond technology. We work with churches to develop communication
                strategies, strengthen branding and public engagement, improve media production,
                establish effective digital platforms, and integrate emerging technologies including
                Artificial Intelligence to enhance ministry while remaining faithful to the Gospel.
              </p>
              <p>
                We also help churches design inclusive ministry programs that intentionally engage
                children, youth, young adults, families, senior adults, and persons living with
                disabilities, ensuring that no one is left behind.
              </p>
              <p>
                Through communication assessments, consultancy, training, digital resource
                development, media infrastructure planning, website development, livestream
                solutions, AI-powered communication tools, and ongoing technical support, we help
                churches become future-ready while remaining firmly rooted in biblical truth.
              </p>
              <p>
                Beyond individual church support, ME2 Foundation is building a collaborative digital
                ecosystem where churches can access practical resources, learn from one another,
                share best practices, connect with communication professionals, and receive expert
                guidance that strengthens ministry for years to come.
              </p>
              <p>
                Our vision is to see churches across Africa communicating with excellence, embracing
                innovation responsibly, and using technology to advance the Great Commission more
                effectively.
              </p>
            </Prose>
          </div>
          <aside className="lg:col-span-5">
            <div className="sticky top-28 space-y-6">
              <Panel className="bg-ink text-ink-foreground">
                <p className="eyebrow text-accent">Communication as Ministry</p>
                <p className="mt-5 font-display text-2xl leading-snug sm:text-3xl">
                  ME2 Foundation exists to help churches bridge that gap.
                </p>
              </Panel>
              <Panel>
                <p className="eyebrow text-primary">Our Vision</p>
                <p className="mt-5 text-[0.95rem] leading-[1.8] text-muted-foreground">
                  Churches across Africa communicating with excellence and embracing innovation
                  responsibly.
                </p>
              </Panel>
            </div>
          </aside>
        </div>
      </Section>

      <Section tone="surface">
        <div className="grid gap-8 lg:grid-cols-2">
          <ListPanel
            title="Services and Support Include"
            items={[
              "Church Communication Audits",
              "Digital Transformation Strategy",
              "Church Branding & Identity",
              "Website Development & Digital Presence",
              "Social Media Strategy & Content Planning",
              "Livestream & Media Production Support",
              "AI Tools for Ministry Communication",
              "Communication & Media Training",
              "Equipment Planning & Advisory",
              "Ministry Program Design",
              "Resource Development",
              "Digital Accessibility Solutions",
              "Ongoing Communication Consultancy",
            ]}
            columns={2}
          />
          <ListPanel
            title="Who Can Participate"
            items={[
              "Churches",
              "Pastors and Church Leaders",
              "Communication & Media Teams",
              "Worship & Creative Teams",
              "IT Professionals",
              "Graphic Designers",
              "Photographers & Videographers",
              "Software Developers",
              "Digital Strategists",
              "Trainers",
              "Volunteers",
              "Technology Partners",
            ]}
            columns={2}
          />
        </div>
        <div className="mt-12">
          <ActionLink to="/contact" variant="primary">
            Transform Your Church's Digital Ministry
          </ActionLink>
        </div>
      </Section>

      <CtaBand
        eyebrow="Inspire Change"
        title="Your legacy begins here"
        primary={{ to: "/give", label: "Give" }}
        secondary={{ to: "/volunteer", label: "Volunteer" }}
      />
    </SiteLayout>
  );
}
