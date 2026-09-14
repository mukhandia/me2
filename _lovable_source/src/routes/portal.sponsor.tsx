import { createFileRoute } from "@tanstack/react-router";
import {
  Activity,
  BookOpen,
  CalendarCheck,
  CreditCard,
  FileText,
  HeartPulse,
  Home,
  Image as ImageIcon,
  MessageSquare,
  Settings,
  User,
} from "lucide-react";
import {
  BarChart,
  DashCard,
  DashShell,
  DataTable,
  KpiCard,
  Pill,
  ProgressRow,
  type NavGroup,
} from "@/components/dashboard/DashShell";
import sponsorshipImg from "@/assets/sponsorship.jpg";

const title = "Sponsor Dashboard Template — ME2 Foundation";
const description =
  "Interface template for the ME2 Foundation sponsor dashboard: sponsored child, academic performance, attendance, health updates, messages and giving history.";

export const Route = createFileRoute("/portal/sponsor")({
  head: () => ({
    meta: [
      { title },
      { name: "description", content: description },
      { property: "og:title", content: title },
      { property: "og:description", content: description },
      { property: "og:type", content: "website" },
      { name: "twitter:card", content: "summary_large_image" },
      { name: "robots", content: "noindex" },
    ],
  }),
  component: SponsorDashboard,
});

const groups: NavGroup[] = [
  {
    label: "Overview",
    items: [
      { label: "Dashboard", icon: Home, active: true },
      { label: "Sponsored Child", icon: User },
      { label: "Academic Performance", icon: BookOpen },
      { label: "Attendance", icon: CalendarCheck },
      { label: "Health Reports", icon: HeartPulse },
    ],
  },
  {
    label: "Engagement",
    items: [
      { label: "Latest Photos", icon: ImageIcon },
      { label: "Messages", icon: MessageSquare },
      { label: "Documents", icon: FileText },
    ],
  },
  {
    label: "Account",
    items: [
      { label: "Donation History", icon: CreditCard },
      { label: "Settings", icon: Settings },
    ],
  },
];

function SponsorDashboard() {
  return (
    <DashShell role="Sponsor" userName="Grace M." groups={groups}>
      <section className="overflow-hidden rounded-2xl bg-ink text-ink-foreground">
        <div className="grid gap-8 p-8 lg:grid-cols-[minmax(0,1fr)_auto] lg:items-center">
          <div className="min-w-0">
            <p className="eyebrow text-accent">Welcome back</p>
            <h1 className="mt-4 font-display text-3xl sm:text-4xl">Karibu, Grace</h1>
            <p className="mt-4 max-w-2xl text-[0.95rem] leading-relaxed text-ink-foreground/80">
              Template preview — placeholder data only. Your sponsored child’s latest updates would
              appear here.
            </p>
          </div>
          <img
            src={sponsorshipImg}
            alt="Sponsored learner portrait placeholder"
            width={1600}
            height={1200}
            loading="lazy"
            className="size-24 shrink-0 rounded-2xl object-cover"
          />
        </div>
      </section>

      <div className="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
        <KpiCard label="Sponsorship months" value="—" delta="Placeholder" icon={CalendarCheck} />
        <KpiCard label="Total given" value="—" delta="Placeholder" icon={CreditCard} />
        <KpiCard label="Reports received" value="—" delta="Placeholder" icon={FileText} />
        <KpiCard label="Unread messages" value="—" delta="Placeholder" icon={MessageSquare} />
      </div>

      <div className="grid gap-6 xl:grid-cols-3">
        <DashCard title="Academic performance" action="View all" className="xl:col-span-2">
          <BarChart
            caption="Placeholder term scores"
            data={[
              { label: "T1", value: 62 },
              { label: "T2", value: 68 },
              { label: "T3", value: 74 },
              { label: "T4", value: 71 },
              { label: "T5", value: 80 },
              { label: "T6", value: 86 },
            ]}
          />
        </DashCard>

        <DashCard title="Wellbeing">
          <div className="space-y-5">
            <ProgressRow label="Attendance" value={94} />
            <ProgressRow label="Health check-ups" value={80} />
            <ProgressRow label="Mentorship sessions" value={65} />
          </div>
        </DashCard>
      </div>

      <div className="grid gap-6 xl:grid-cols-3">
        <DashCard title="Communication timeline" action="Open messages" className="xl:col-span-2">
          <DataTable
            columns={["Date", "Type", "Summary", "Status"]}
            rows={[
              ["—", "Letter", "Placeholder message from child", <Pill tone="good">Delivered</Pill>],
              ["—", "Report", "Placeholder academic report", <Pill>Archived</Pill>],
              ["—", "Photo", "Placeholder photo update", <Pill tone="warn">New</Pill>],
            ]}
          />
        </DashCard>

        <DashCard title="Giving history" action="Manage">
          <ul className="space-y-4 text-sm">
            {["Monthly sponsorship", "Education fund", "General Foundation Fund"].map((l) => (
              <li key={l} className="flex items-center justify-between gap-4">
                <span className="min-w-0 truncate text-muted-foreground">{l}</span>
                <span className="shrink-0 font-medium">—</span>
              </li>
            ))}
          </ul>
          <div className="mt-6 flex items-center gap-2 rounded-xl bg-surface px-4 py-3 text-xs text-muted-foreground">
            <Activity className="size-4 shrink-0" aria-hidden="true" />
            No payment provider connected in this template.
          </div>
        </DashCard>
      </div>
    </DashShell>
  );
}
