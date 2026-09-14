import { createFileRoute } from "@tanstack/react-router";
import { Building2, Handshake } from "lucide-react";
import { SiteLayout } from "@/components/site/SiteLayout";
import { PageHero } from "@/components/site/PageHero";
import { CtaBand } from "@/components/site/CtaBand";
import { ListPanel, Prose, Section } from "@/components/site/ui";
import { ActionLink } from "@/components/site/Actions";
import partnerImg from "@/assets/partner.jpg";

const title = "Partner With Us — Greater Impact Happens Together | ME2 Foundation";
const description =
  "ME2 Foundation works alongside churches, businesses, educational institutions, development organizations, government agencies, foundations, and community leaders.";

export const Route = createFileRoute("/partner")({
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
  component: PartnerPage,
});

function PartnerPage() {
  return (
    <SiteLayout>
      <PageHero
        eyebrow="Partner With Us"
        title="Greater Impact Happens Together"
        image={partnerImg}
        imageAlt="Community leaders and corporate partners meeting around plans"
        intro={<p>The most meaningful transformation is achieved through collaboration.</p>}
        actions={
          <ActionLink to="/contact" variant="secondary">
            <Handshake className="size-5" aria-hidden="true" />
            Partner
          </ActionLink>
        }
      />

      <Section>
        <div className="grid gap-12 lg:grid-cols-12 lg:gap-16">
          <div className="lg:col-span-7">
            <Prose>
              <p>
                ME2 Foundation works alongside churches, businesses, educational institutions,
                development organizations, government agencies, foundations, and community leaders to
                design solutions that create measurable and lasting impact.
              </p>
              <p>
                Whether you contribute expertise, funding, technology, networks, or strategic
                support, your partnership helps expand opportunities and strengthen communities.
              </p>
            </Prose>
            <div className="mt-9 flex flex-wrap items-center gap-4">
              <ActionLink to="/contact" variant="secondary">
                <Handshake className="size-5" aria-hidden="true" />
                Partner
              </ActionLink>
              <span className="inline-flex min-h-11 items-center gap-2 rounded-full border border-border px-6 text-sm text-muted-foreground">
                <Building2 className="size-5" aria-hidden="true" />
                Corporate &amp; Development Partners
              </span>
            </div>
          </div>
          <div className="lg:col-span-5">
            <ListPanel
              title="Who We Work With"
              items={[
                "Churches",
                "Businesses",
                "Educational Institutions",
                "Development Organizations",
                "Government Agencies",
                "Foundations",
                "Community Leaders",
              ]}
            />
          </div>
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
        secondary={{ to: "/volunteer", label: "Volunteer" }}
      />
    </SiteLayout>
  );
}
