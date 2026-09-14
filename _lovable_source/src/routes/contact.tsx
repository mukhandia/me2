import { createFileRoute } from "@tanstack/react-router";
import { Mail, MapPin, Phone } from "lucide-react";
import { SiteLayout } from "@/components/site/SiteLayout";
import { PageHero } from "@/components/site/PageHero";
import { Heading, Panel, Section } from "@/components/site/ui";
import { ActionButton } from "@/components/site/Actions";

const title = "Contact ME2 Foundation";
const description =
  "Get in touch with ME2 Foundation to volunteer, partner, sponsor a child, or strengthen your church's communication.";

export const Route = createFileRoute("/contact")({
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
  component: ContactPage,
});

const interests = [
  "Volunteer",
  "Partner With Us",
  "Sponsor a Child",
  "Church Communication Support",
  "Entrepreneurship Programs",
  "General Enquiry",
];

function ContactPage() {
  return (
    <SiteLayout>
      <PageHero
        eyebrow="Contact"
        title="Let’s build something lasting together"
        intro={
          <p>
            Tell us how you would like to get involved and the right team member will respond to
            you.
          </p>
        }
      />

      <Section>
        <div className="grid gap-12 lg:grid-cols-12 lg:gap-16">
          <div className="lg:col-span-7">
            <Panel>
              <Heading as="h2" size="sm">
                Send a message
              </Heading>
              <form className="mt-7 grid gap-6 sm:grid-cols-2" onSubmit={(e) => e.preventDefault()}>
                <div className="sm:col-span-1">
                  <label htmlFor="name" className="text-sm font-medium">
                    Full name
                  </label>
                  <input
                    id="name"
                    name="name"
                    type="text"
                    required
                    maxLength={120}
                    autoComplete="name"
                    className="mt-2 min-h-12 w-full rounded-xl border border-border bg-surface px-5 text-[0.95rem] focus:border-primary focus:outline-none"
                  />
                </div>
                <div className="sm:col-span-1">
                  <label htmlFor="email" className="text-sm font-medium">
                    Email address
                  </label>
                  <input
                    id="email"
                    name="email"
                    type="email"
                    required
                    maxLength={255}
                    autoComplete="email"
                    className="mt-2 min-h-12 w-full rounded-xl border border-border bg-surface px-5 text-[0.95rem] focus:border-primary focus:outline-none"
                  />
                </div>
                <div className="sm:col-span-2">
                  <label htmlFor="interest" className="text-sm font-medium">
                    I am interested in
                  </label>
                  <select
                    id="interest"
                    name="interest"
                    className="mt-2 min-h-12 w-full rounded-xl border border-border bg-surface px-5 text-[0.95rem] focus:border-primary focus:outline-none"
                  >
                    {interests.map((i) => (
                      <option key={i} value={i}>
                        {i}
                      </option>
                    ))}
                  </select>
                </div>
                <div className="sm:col-span-2">
                  <label htmlFor="message" className="text-sm font-medium">
                    Message
                  </label>
                  <textarea
                    id="message"
                    name="message"
                    rows={6}
                    required
                    maxLength={2000}
                    className="mt-2 w-full rounded-xl border border-border bg-surface px-5 py-4 text-[0.95rem] focus:border-primary focus:outline-none"
                  />
                </div>
                <div className="sm:col-span-2">
                  <ActionButton variant="primary">Send message</ActionButton>
                  <p className="mt-4 text-xs text-muted-foreground">
                    This is a design preview. Message delivery is not yet connected.
                  </p>
                </div>
              </form>
            </Panel>
          </div>

          <div className="lg:col-span-5">
            <Panel className="bg-ink text-ink-foreground">
              <h2 className="eyebrow text-accent">Foundation Office</h2>
              <ul className="mt-6 space-y-4 text-[0.95rem] text-ink-foreground/85">
                <li className="flex gap-3">
                  <MapPin className="mt-0.5 size-5 shrink-0 text-accent" aria-hidden="true" />
                  Nairobi, Kenya
                </li>
                <li className="flex gap-3">
                  <Mail className="mt-0.5 size-5 shrink-0 text-accent" aria-hidden="true" />
                  <a href="mailto:info@me2foundation.org" className="hover:text-accent">
                    info@me2foundation.org
                  </a>
                </li>
                <li className="flex gap-3">
                  <Phone className="mt-0.5 size-5 shrink-0 text-accent" aria-hidden="true" />
                  +254 000 000 000
                </li>
              </ul>
              <p className="mt-8 font-display text-2xl leading-snug text-accent">
                Volunteer. Mentor. Partner. Give. Inspire Change.
              </p>
            </Panel>
          </div>
        </div>
      </Section>
    </SiteLayout>
  );
}
