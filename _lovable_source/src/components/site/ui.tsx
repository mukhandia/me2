import type { ElementType, ReactNode } from "react";

/* ---------- Layout scaffolding (12-column grid, 8px rhythm) ---------- */

export function Section({
  id,
  children,
  tone = "paper",
  className = "",
  size = "default",
}: {
  id?: string;
  children: ReactNode;
  tone?: "paper" | "surface" | "card" | "ink";
  className?: string;
  size?: "default" | "tight" | "roomy";
}) {
  const tones = {
    paper: "bg-background text-foreground",
    surface: "bg-surface text-foreground",
    card: "bg-card text-card-foreground",
    ink: "bg-ink text-ink-foreground",
  } as const;

  const sizes = {
    tight: "py-14 sm:py-16",
    default: "py-20 sm:py-28 lg:py-32",
    roomy: "py-24 sm:py-32 lg:py-40",
  } as const;

  return (
    <section id={id} className={`${tones[tone]} ${sizes[size]} ${className}`}>
      <Container>{children}</Container>
    </section>
  );
}

export function Container({
  children,
  className = "",
}: {
  children: ReactNode;
  className?: string;
}) {
  return (
    <div className={`mx-auto w-full max-w-[84rem] px-6 sm:px-8 lg:px-12 ${className}`}>
      {children}
    </div>
  );
}

export function Eyebrow({
  children,
  tone = "primary",
}: {
  children: ReactNode;
  tone?: "primary" | "accent" | "secondary";
}) {
  const tones = {
    primary: "text-primary",
    accent: "text-accent",
    secondary: "text-secondary",
  } as const;
  return (
    <p className={`eyebrow flex items-center gap-3 ${tones[tone]}`}>
      <span className="h-px w-8 shrink-0 bg-current opacity-60" aria-hidden="true" />
      <span className="min-w-0">{children}</span>
    </p>
  );
}

export function Heading({
  children,
  as: Tag = "h2",
  size = "lg",
  className = "",
}: {
  children: ReactNode;
  as?: ElementType;
  size?: "sm" | "md" | "lg" | "xl";
  className?: string;
}) {
  const sizes = {
    sm: "text-2xl sm:text-3xl",
    md: "text-3xl sm:text-4xl",
    lg: "text-[2.125rem] sm:text-5xl lg:text-[3.5rem]",
    xl: "text-[2.5rem] sm:text-6xl lg:text-[4.5rem]",
  } as const;
  return <Tag className={`font-display ${sizes[size]} ${className}`}>{children}</Tag>;
}

/* ---------- Editorial prose ---------- */

export function Prose({
  children,
  className = "",
  tone = "muted",
}: {
  children: ReactNode;
  className?: string;
  tone?: "muted" | "ink";
}) {
  const tones = {
    muted: "text-muted-foreground",
    ink: "text-ink-foreground/85",
  } as const;
  return (
    <div
      className={`measure space-y-6 text-[1.0625rem] leading-[1.85] ${tones[tone]} ${className}`}
    >
      {children}
    </div>
  );
}

export function DropCapParagraph({ children }: { children: ReactNode }) {
  return (
    <p className="first-letter:float-left first-letter:mr-3 first-letter:font-display first-letter:text-[3.25rem] first-letter:leading-[0.86] first-letter:text-primary">
      {children}
    </p>
  );
}

export function Rule({ className = "" }: { className?: string }) {
  return (
    <div className={`flex items-center gap-3 ${className}`} aria-hidden="true">
      <span className="h-px flex-1 bg-border" />
      <span className="size-1.5 rotate-45 bg-accent" />
      <span className="h-px flex-1 bg-border" />
    </div>
  );
}

/* ---------- Cards & panels ---------- */

export function Panel({
  children,
  className = "",
  interactive = false,
}: {
  children: ReactNode;
  className?: string;
  interactive?: boolean;
}) {
  return (
    <div
      className={`flex h-full flex-col rounded-2xl border border-border bg-card p-8 shadow-soft ${
        interactive
          ? "transition-all duration-300 hover:-translate-y-1 hover:border-primary/40 hover:shadow-lift"
          : ""
      } ${className}`}
    >
      {children}
    </div>
  );
}

export function ListPanel({
  title,
  items,
  columns = 1,
}: {
  title: string;
  items: readonly string[];
  columns?: 1 | 2;
}) {
  return (
    <Panel>
      <h3 className="font-display text-2xl">{title}</h3>
      <span className="mt-4 block h-px w-12 bg-accent" aria-hidden="true" />
      <ul
        className={`mt-6 grid gap-x-8 gap-y-3 ${columns === 2 ? "sm:grid-cols-2" : ""}`}
        role="list"
      >
        {items.map((item) => (
          <li key={item} className="flex gap-3 text-[0.95rem] leading-relaxed text-muted-foreground">
            <span
              className="mt-[0.6em] size-1.5 shrink-0 rotate-45 bg-secondary"
              aria-hidden="true"
            />
            <span className="min-w-0">{item}</span>
          </li>
        ))}
      </ul>
    </Panel>
  );
}

export function StatCard({ value, label }: { value: string; label: string }) {
  return (
    <div className="rounded-2xl border border-border bg-card px-7 py-8 text-center shadow-soft">
      <p className="font-display text-4xl text-primary sm:text-5xl">{value}</p>
      <p className="mt-3 text-sm text-muted-foreground">{label}</p>
    </div>
  );
}

export function Figure({
  src,
  alt,
  ratio = "4/3",
  caption,
  className = "",
  priority = false,
}: {
  src: string;
  alt: string;
  ratio?: "4/3" | "3/4" | "16/9" | "1/1" | "5/4";
  caption?: string;
  className?: string;
  priority?: boolean;
}) {
  const ratios = {
    "4/3": "aspect-[4/3]",
    "3/4": "aspect-[3/4]",
    "16/9": "aspect-video",
    "1/1": "aspect-square",
    "5/4": "aspect-[5/4]",
  } as const;

  return (
    <figure className={className}>
      <div className="overflow-hidden rounded-2xl bg-surface shadow-lift">
        <img
          src={src}
          alt={alt}
          width={1600}
          height={1200}
          loading={priority ? "eager" : "lazy"}
          className={`${ratios[ratio]} w-full object-cover transition-transform duration-[1200ms] ease-out hover:scale-[1.03]`}
        />
      </div>
      {caption ? (
        <figcaption className="mt-4 text-sm text-muted-foreground">{caption}</figcaption>
      ) : null}
    </figure>
  );
}
