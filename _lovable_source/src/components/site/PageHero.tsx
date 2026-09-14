import type { ReactNode } from "react";
import { Container, Eyebrow, Heading } from "./ui";

export function PageHero({
  eyebrow,
  title,
  subtitle,
  intro,
  image,
  imageAlt,
  actions,
}: {
  eyebrow: string;
  title: string;
  subtitle?: string;
  intro?: ReactNode;
  image?: string;
  imageAlt?: string;
  actions?: ReactNode;
}) {
  return (
    <section className="border-b border-border bg-surface">
      <Container className="py-16 sm:py-20 lg:py-24">
        <div className="grid gap-12 lg:grid-cols-12 lg:items-center lg:gap-16">
          <div className={image ? "lg:col-span-7" : "lg:col-span-9"}>
            <div className="rise">
              <Eyebrow>{eyebrow}</Eyebrow>
            </div>
            <Heading as="h1" size="xl" className="rise mt-6">
              {title}
            </Heading>
            {subtitle ? (
              <p className="rise mt-6 font-display text-2xl italic text-primary sm:text-3xl">
                {subtitle}
              </p>
            ) : null}
            {intro ? (
              <div className="rise measure mt-7 space-y-5 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                {intro}
              </div>
            ) : null}
            {actions ? <div className="rise mt-9 flex flex-wrap gap-4">{actions}</div> : null}
          </div>

          {image ? (
            <div className="lg:col-span-5">
              <div className="overflow-hidden rounded-2xl shadow-lift">
                <img
                  src={image}
                  alt={imageAlt ?? ""}
                  width={1600}
                  height={1200}
                  className="aspect-[4/3] w-full object-cover lg:aspect-[5/4]"
                />
              </div>
            </div>
          ) : null}
        </div>
      </Container>
    </section>
  );
}
