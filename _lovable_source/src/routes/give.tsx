import { useState } from "react";
import { createFileRoute } from "@tanstack/react-router";
import { HeartHandshake, ShieldCheck } from "lucide-react";
import { SiteLayout } from "@/components/site/SiteLayout";
import { PageHero } from "@/components/site/PageHero";
import { CtaBand } from "@/components/site/CtaBand";
import { Heading, Panel, Prose, Section } from "@/components/site/ui";
import { ActionButton } from "@/components/site/Actions";

const title = "Give — Every Gift Creates Opportunity | ME2 Foundation";
const description =
  "Giving is more than making a donation, it is investing in people, ideas, and sustainable change. Support the Foundation's mission or a specific pillar.";

export const Route = createFileRoute("/give")({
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
  component: GivePage,
});

const supports = [
  "Education",
  "Child Sponsorship",
  "Entrepreneurship & Economic Empowerment",
  "Church Communication & Digital Engagement",
  "Community Initiatives",
  "General Foundation Fund",
];

const amounts = ["1,000", "2,500", "5,000", "10,000"];

function GivePage() {
  const [cause, setCause] = useState(supports[0]);
  const [frequency, setFrequency] = useState<"one-time" | "monthly">("monthly");
  const [amount, setAmount] = useState(amounts[1]);

  return (
    <SiteLayout>
      <PageHero
        eyebrow="Give"
        title="Every Gift Creates Opportunity"
        intro={
          <p>
            Giving is more than making a donation, it is investing in people, ideas, and sustainable
            change.
          </p>
        }
      />

      <Section>
        <div className="grid gap-12 lg:grid-cols-12 lg:gap-16">
          <div className="lg:col-span-6">
            <Prose>
              <p>
                Your generosity helps educate children, mentor entrepreneurs, strengthen churches,
                mobilize volunteers, and support program that transform lives and build resilient
                communities.
              </p>
              <p>
                You may choose to support the Foundation's overall mission or invest in a specific
                pillar that reflects your passion.
              </p>
            </Prose>
            <p className="mt-8 inline-flex items-center gap-2 text-sm font-medium text-secondary">
              <ShieldCheck className="size-5" aria-hidden="true" />
              Secure Giving
            </p>
          </div>

          <div className="lg:col-span-6">
            <Panel>
              <Heading as="h2" size="sm">
                Support
              </Heading>
              <span className="mt-4 block h-px w-12 bg-accent" aria-hidden="true" />

              <form className="mt-7 space-y-7" onSubmit={(e) => e.preventDefault()}>
                <fieldset>
                  <legend className="eyebrow text-muted-foreground">Choose a cause</legend>
                  <div className="mt-4 grid gap-2">
                    {supports.map((s) => (
                      <label
                        key={s}
                        className={`flex min-h-12 cursor-pointer items-center gap-3 rounded-xl border px-5 py-3 text-[0.95rem] transition-colors ${
                          cause === s
                            ? "border-primary bg-primary/5 text-foreground"
                            : "border-border bg-surface text-muted-foreground hover:border-primary/40"
                        }`}
                      >
                        <input
                          type="radio"
                          name="cause"
                          value={s}
                          checked={cause === s}
                          onChange={() => setCause(s)}
                          className="size-4 shrink-0 accent-[var(--color-primary)]"
                        />
                        <span className="min-w-0">{s}</span>
                      </label>
                    ))}
                  </div>
                </fieldset>

                <fieldset>
                  <legend className="eyebrow text-muted-foreground">Frequency</legend>
                  <div className="mt-4 grid grid-cols-2 gap-2">
                    {(["one-time", "monthly"] as const).map((f) => (
                      <button
                        key={f}
                        type="button"
                        onClick={() => setFrequency(f)}
                        aria-pressed={frequency === f}
                        className={`min-h-12 rounded-xl border px-4 text-[0.95rem] capitalize transition-colors ${
                          frequency === f
                            ? "border-primary bg-primary text-primary-foreground"
                            : "border-border bg-surface text-muted-foreground hover:border-primary/40"
                        }`}
                      >
                        {f === "one-time" ? "One-time" : "Monthly"}
                      </button>
                    ))}
                  </div>
                </fieldset>

                <fieldset>
                  <legend className="eyebrow text-muted-foreground">Amount (KES)</legend>
                  <div className="mt-4 grid grid-cols-2 gap-2 sm:grid-cols-4">
                    {amounts.map((a) => (
                      <button
                        key={a}
                        type="button"
                        onClick={() => setAmount(a)}
                        aria-pressed={amount === a}
                        className={`min-h-12 rounded-xl border px-3 text-[0.95rem] transition-colors ${
                          amount === a
                            ? "border-primary bg-primary/5 text-foreground"
                            : "border-border bg-surface text-muted-foreground hover:border-primary/40"
                        }`}
                      >
                        {a}
                      </button>
                    ))}
                  </div>
                  <label htmlFor="custom-amount" className="mt-4 block text-sm text-muted-foreground">
                    Custom amount
                  </label>
                  <input
                    id="custom-amount"
                    name="custom-amount"
                    type="text"
                    inputMode="numeric"
                    maxLength={12}
                    value={amount}
                    onChange={(e) => setAmount(e.target.value)}
                    className="mt-2 min-h-12 w-full rounded-xl border border-border bg-surface px-5 text-[0.95rem] focus:border-primary focus:outline-none"
                  />
                </fieldset>

                <ActionButton variant="accent" className="w-full">
                  <HeartHandshake className="size-5" aria-hidden="true" />
                  Donate
                </ActionButton>
                <p className="text-xs text-muted-foreground">
                  This is a design preview. Payment processing is not yet connected.
                </p>
              </form>
            </Panel>
          </div>
        </div>
      </Section>

      <CtaBand
        eyebrow="Inspire Change"
        title="Your legacy begins here"
        body={
          <>
            <p>
              ME2 Foundation is more than an organization. It is a growing community of people
              committed to creating lasting change.
            </p>
            <p className="font-display text-xl italic text-accent sm:text-2xl">
              Together, we are transforming communities and empowering futures. Volunteer. Mentor.
              Partner. Give. Inspire Change.
            </p>
          </>
        }
        primary={{ to: "/sponsorship", label: "Sponsor a Child" }}
        secondary={{ to: "/volunteer", label: "Volunteer" }}
      />
    </SiteLayout>
  );
}
