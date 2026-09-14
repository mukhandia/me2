import type { ComponentType, ReactNode } from "react";
import { Link } from "@tanstack/react-router";
import { Bell, ChevronLeft, Search } from "lucide-react";
import logoAsset from "@/assets/me2-logo.png.asset.json";

export type NavGroup = {
  label: string;
  items: { label: string; icon: ComponentType<{ className?: string }>; active?: boolean }[];
};

export function DashShell({
  role,
  userName,
  groups,
  children,
}: {
  role: string;
  userName: string;
  groups: NavGroup[];
  children: ReactNode;
}) {
  return (
    <div className="flex min-h-dvh flex-col bg-surface lg:flex-row">
      {/* Sidebar */}
      <aside className="shrink-0 bg-sidebar text-sidebar-foreground lg:w-72">
        <div className="flex items-center justify-between gap-4 px-6 py-5">
          <Link to="/" className="flex min-w-0 flex-col gap-2">
            <img
              src={logoAsset.url}
              alt="ME2 Foundation logo"
              className="h-10 w-auto max-w-[180px] rounded-lg bg-white object-contain px-2 py-1"
            />
            <span className="eyebrow block truncate text-sidebar-foreground/60">{role}</span>
          </Link>
        </div>

        <nav
          className="flex gap-6 overflow-x-auto px-6 pb-5 lg:flex-col lg:gap-8 lg:overflow-visible lg:pb-8"
          aria-label={`${role} navigation`}
        >
          {groups.map((group) => (
            <div key={group.label} className="min-w-0">
              <p className="eyebrow hidden text-sidebar-foreground/50 lg:block">{group.label}</p>
              <ul className="flex gap-2 lg:mt-3 lg:flex-col lg:gap-1">
                {group.items.map(({ label, icon: Icon, active }) => (
                  <li key={label}>
                    <span
                      aria-current={active ? "page" : undefined}
                      className={`flex min-h-11 items-center gap-3 whitespace-nowrap rounded-xl px-4 text-sm transition-colors ${
                        active
                          ? "bg-sidebar-accent text-sidebar-foreground"
                          : "text-sidebar-foreground/70 hover:bg-sidebar-accent/60"
                      }`}
                    >
                      <Icon className="size-4 shrink-0" />
                      <span className="min-w-0">{label}</span>
                    </span>
                  </li>
                ))}
              </ul>
            </div>
          ))}
        </nav>

        <div className="hidden px-6 pb-8 lg:block">
          <Link
            to="/"
            className="inline-flex min-h-11 items-center gap-2 rounded-full border border-sidebar-border px-5 text-sm text-sidebar-foreground/80 transition-colors hover:border-accent hover:text-accent"
          >
            <ChevronLeft className="size-4" aria-hidden="true" />
            Back to website
          </Link>
        </div>
      </aside>

      {/* Main */}
      <div className="flex min-w-0 flex-1 flex-col">
        <header className="sticky top-0 z-30 border-b border-border bg-background/92 backdrop-blur-xl">
          <div className="grid grid-cols-[minmax(0,1fr)_auto] items-center gap-4 px-6 py-4 sm:px-8">
            <label className="flex min-w-0 items-center gap-3 rounded-full border border-border bg-surface px-5 sm:max-w-md">
              <Search className="size-4 shrink-0 text-muted-foreground" aria-hidden="true" />
              <span className="sr-only">Search</span>
              <input
                type="search"
                placeholder="Search"
                className="min-h-11 w-full min-w-0 bg-transparent text-sm focus:outline-none"
              />
            </label>
            <div className="flex items-center gap-3">
              <button
                type="button"
                aria-label="Notifications"
                className="relative grid size-11 place-items-center rounded-xl border border-border text-muted-foreground"
              >
                <Bell className="size-5" aria-hidden="true" />
                <span className="absolute right-2.5 top-2.5 size-2 rounded-full bg-accent" />
              </button>
              <span className="hidden items-center gap-3 sm:flex">
                <span className="grid size-11 shrink-0 place-items-center rounded-xl bg-primary/10 font-display text-base text-primary">
                  {userName.slice(0, 1)}
                </span>
                <span className="min-w-0">
                  <span className="block truncate text-sm font-medium">{userName}</span>
                  <span className="block truncate text-xs text-muted-foreground">{role}</span>
                </span>
              </span>
            </div>
          </div>
        </header>

        <main id="main" className="flex-1 px-6 py-8 sm:px-8 sm:py-10">
          <div className="mx-auto w-full max-w-[80rem] space-y-8">{children}</div>
        </main>
      </div>
    </div>
  );
}

export function KpiCard({
  label,
  value,
  delta,
  icon: Icon,
}: {
  label: string;
  value: string;
  delta?: string;
  icon: ComponentType<{ className?: string }>;
}) {
  return (
    <div className="rounded-2xl border border-border bg-card p-6 shadow-soft">
      <div className="flex items-start justify-between gap-4">
        <p className="min-w-0 text-sm text-muted-foreground">{label}</p>
        <span className="grid size-10 shrink-0 place-items-center rounded-xl bg-primary/8 text-primary">
          <Icon className="size-5" />
        </span>
      </div>
      <p className="mt-4 font-display text-4xl">{value}</p>
      {delta ? <p className="mt-2 text-xs text-secondary">{delta}</p> : null}
    </div>
  );
}

export function DashCard({
  title,
  action,
  children,
  className = "",
}: {
  title: string;
  action?: string;
  children: ReactNode;
  className?: string;
}) {
  return (
    <section
      className={`flex h-full flex-col rounded-2xl border border-border bg-card p-6 shadow-soft ${className}`}
    >
      <div className="flex flex-wrap items-center justify-between gap-3">
        <h2 className="font-display text-2xl">{title}</h2>
        {action ? (
          <button type="button" className="text-sm font-medium text-primary">
            {action}
          </button>
        ) : null}
      </div>
      <div className="mt-6 flex-1">{children}</div>
    </section>
  );
}

export function BarChart({
  data,
  caption,
}: {
  data: { label: string; value: number }[];
  caption: string;
}) {
  const max = Math.max(...data.map((d) => d.value), 1);
  return (
    <figure>
      <div className="flex h-48 items-stretch gap-3">
        {data.map((d) => (
          <div key={d.label} className="flex min-w-0 flex-1 flex-col items-center justify-end gap-2">
            <div
              className="w-full rounded-t-lg bg-primary/85"
              style={{ height: `${Math.max(Math.round((d.value / max) * 88), 4)}%` }}
              role="presentation"
            />
            <span className="truncate text-[0.7rem] text-muted-foreground">{d.label}</span>
          </div>
        ))}
      </div>
      <figcaption className="mt-4 text-xs text-muted-foreground">{caption}</figcaption>
    </figure>
  );
}

export function ProgressRow({ label, value }: { label: string; value: number }) {
  return (
    <div>
      <div className="flex items-center justify-between gap-4 text-sm">
        <span className="min-w-0 truncate text-muted-foreground">{label}</span>
        <span className="shrink-0 font-medium">{value}%</span>
      </div>
      <div className="mt-2 h-2 overflow-hidden rounded-full bg-surface">
        <div className="h-full rounded-full bg-secondary" style={{ width: `${value}%` }} />
      </div>
    </div>
  );
}

export function DataTable({
  columns,
  rows,
}: {
  columns: string[];
  rows: (string | ReactNode)[][];
}) {
  return (
    <div className="-mx-6 overflow-x-auto px-6">
      <table className="w-full min-w-[36rem] border-collapse text-sm">
        <thead>
          <tr className="border-b border-border text-left">
            {columns.map((c) => (
              <th key={c} scope="col" className="pb-3 pr-4 font-medium text-muted-foreground">
                {c}
              </th>
            ))}
          </tr>
        </thead>
        <tbody>
          {rows.map((row, i) => (
            <tr key={i} className="border-b border-border/60 last:border-0">
              {row.map((cell, j) => (
                <td key={j} className="py-3.5 pr-4 align-middle">
                  {cell}
                </td>
              ))}
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}

export function Pill({
  children,
  tone = "neutral",
}: {
  children: ReactNode;
  tone?: "neutral" | "good" | "warn";
}) {
  const tones = {
    neutral: "bg-surface text-muted-foreground",
    good: "bg-secondary/12 text-secondary",
    warn: "bg-accent/25 text-accent-foreground",
  } as const;
  return (
    <span className={`inline-flex rounded-full px-3 py-1 text-xs font-medium ${tones[tone]}`}>
      {children}
    </span>
  );
}
