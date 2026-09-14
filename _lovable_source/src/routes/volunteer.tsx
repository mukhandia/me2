import { createFileRoute } from "@tanstack/react-router";
import { Users } from "lucide-react";
import { SiteLayout } from "@/components/site/SiteLayout";
import { PageHero } from "@/components/site/PageHero";
import { CtaBand } from "@/components/site/CtaBand";
import { ListPanel, Prose, Section } from "@/components/site/ui";
import { ActionLink } from "@/components/site/Actions";
import volunteerImg from "@/assets/volunteer.jpg";

const title = "Volunteer With Us — Your Skills Can Transform Lives | ME2 Foundation";
const description =
  "Volunteers serve across all our pillars based on their skills, interests, and availability. Apply and discover where your skills can make the greatest difference.";

export const Route = createFileRoute("/volunteer")({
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
  component: VolunteerPage,
});

function VolunteerPage() {
  return (
    <SiteLayout>
      <PageHero
        eyebrow="Volunteer With Us"
        title="Your Skills Can Transform Lives"
        image={volunteerImg}
        imageAlt="Professional volunteers and young mentees working together outdoors"
        intro={<p>Every profession has the power to create meaningful impact.</p>}
        actions={
          <ActionLink to="/contact" variant="primary">
            <Users className="size-5" aria-hidden="true" />
            Volunteer
          </ActionLink>
        }
      />

      <Section>
        <div className="grid gap-12 lg:grid-cols-12 lg:gap-16">
          <div className="lg:col-span-7">
            <Prose>
              <p>
                Whether you are a teacher, accountant, software developer, counsellor, engineer,
                lawyer, healthcare professional, photographer, marketer, entrepreneur, researcher, or
                student, your knowledge and experience can help strengthen communities.
              </p>
              <p>
                Volunteers serve across all our pillars based on their skills, interests, and
                availability from mentoring young entrepreneurs and supporting education program to
                strengthening church communication, organizing community initiatives, conducting
                research, and providing professional expertise.
              </p>
              <p className="font-display text-2xl italic leading-snug text-foreground">
                Apply and discover where your skills can make the greatest difference.
              </p>
            </Prose>
            <div className="mt-9">
              <ActionLink to="/contact" variant="primary">
                <Users className="size-5" aria-hidden="true" />
                Volunteer
              </ActionLink>
            </div>
          </div>
          <div className="lg:col-span-5">
            <ListPanel
              title="Where Volunteers Serve"
              items={[
                "Education",
                "Entrepreneurship & Economic Empowerment",
                "Church Communication & Digital Engagement",
                "Community Initiatives",
              ]}
            />
          </div>
        </div>
      </Section>

      <CtaBand
        eyebrow="Inspire Change"
        title="Greater Impact Happens Together"
        body={<p>The most meaningful transformation is achieved through collaboration.</p>}
        primary={{ to: "/partner", label: "Partner" }}
        secondary={{ to: "/give", label: "Give" }}
      />
    </SiteLayout>
  );
}
