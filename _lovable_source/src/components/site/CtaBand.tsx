import type { ReactNode } from "react";
import { Container, Heading } from "./ui";
import { ActionLink } from "./Actions";

export function CtaBand({
  eyebrow,
  title,
  body,
  primary,
  secondary,
}: {
  eyebrow: string;
  title: string;
  body?: ReactNode;
  primary: { to: string; label: string };
  secondary?: { to: string; label: string };
}) {
  return (
    <section className="bg-ink text-ink-foreground">
      <Container className="py-20 sm:py-24">
        <div className="mx-auto max-w-3xl text-center">
          <p className="eyebrow text-accent">{eyebrow}</p>
          <Heading as="h2" size="lg" className="mt-6">
            {title}
          </Heading>
          {body ? (
            <div className="mx-auto mt-8 space-y-5 text-[1.0625rem] leading-[1.85] text-ink-foreground/85">
              {body}
            </div>
          ) : null}
          <div className="mt-10 flex flex-wrap justify-center gap-4">
            <ActionLink to={primary.to} variant="accent">
              {primary.label}
            </ActionLink>
            {secondary ? (
              <ActionLink to={secondary.to} variant="ghostOnInk">
                {secondary.label}
              </ActionLink>
            ) : null}
          </div>
        </div>
      </Container>
    </section>
  );
}
