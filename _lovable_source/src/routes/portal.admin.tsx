import { createFileRoute } from "@tanstack/react-router";
import {
  BarChart3,
  Bell,
  Building2,
  ClipboardList,
  Coins,
  FileText,
  Home,
  Lightbulb,
  Radio,
  Settings,
  ShieldCheck,
  Users,
  UsersRound,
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

const title = "Administrative Dashboard Template — ME2 Foundation";
const description =
  "Interface template for the ME2 Foundation administrative dashboard: analytics, sponsors, children, donations, volunteers, monitoring & evaluation and reports.";

export const Route = createFileRoute("/portal/admin")({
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
  component: AdminDashboard,
});

const groups: NavGroup[] = [
  {
    label: "Overview",
    items: [
      { label: "Dashboard", icon: Home, active: true },
      { label: "Analytics", icon: BarChart3 },
      { label: "Monitoring & Evaluation", icon: ClipboardList },
    ],
  },
  {
    label: "Programmes",
    items: [
      { label: "Children", icon: UsersRound },
      { label: "Sponsors", icon: Users },
      { label: "Donations", icon: Coins },
      { label: "Volunteers", icon: Users },
      { label: "Entrepreneurship", icon: Lightbulb },
      { label: "Church Communication", icon: Radio },
      { label: "Partners", icon: Building2 },
    ],
  },
  {
    label: "System",
    items: [
      { label: "Reports", icon: FileText },
      { label: "Notifications", icon: Bell },
      { label: "Roles & Permissions", icon: ShieldCheck },
      { label: "Settings", icon: Settings },
    ],
  },
];

function AdminDashboard() {
  return (
    <DashShell role="Administrator" userName="Admin" groups={groups}>
      <div className="grid grid-cols-[minmax(0,1fr)_auto] items-center gap-4 sm:flex sm:justify-between">
        <div className="min-w-0">
          <p className="eyebrow text-primary">Administrative Dashboard</p>
          <h1 className="mt-3 truncate font-display text-3xl sm:text-4xl">Foundation overview</h1>
        </div>
        <div className="flex shrink-0 gap-2">
          <button
            type="button"
            className="min-h-11 rounded-full border border-border bg-card px-5 text-sm"
          >
            Filters
          </button>
          <button
            type="button"
            className="min-h-11 rounded-full bg-primary px-5 text-sm text-primary-foreground"
          >
            Export
          </button>
        </div>
      </div>

      <div className="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
        <KpiCard label="Children supported" value="—" delta="Placeholder" icon={UsersRound} />
        <KpiCard label="Active sponsors" value="—" delta="Placeholder" icon={Users} />
        <KpiCard label="Donations (YTD)" value="—" delta="Placeholder" icon={Coins} />
        <KpiCard label="Volunteers engaged" value="—" delta="Placeholder" icon={ClipboardList} />
      </div>

      <div className="grid gap-6 xl:grid-cols-3">
        <DashCard title="Giving trend" action="View report" className="xl:col-span-2">
          <BarChart
            caption="Placeholder monthly giving"
            data={[
              { label: "Jan", value: 40 },
              { label: "Feb", value: 52 },
              { label: "Mar", value: 48 },
              { label: "Apr", value: 61 },
              { label: "May", value: 70 },
              { label: "Jun", value: 66 },
              { label: "Jul", value: 78 },
              { label: "Aug", value: 84 },
            ]}
          />
        </DashCard>

        <DashCard title="Programme progress">
          <div className="space-y-5">
            <ProgressRow label="Education" value={72} />
            <ProgressRow label="Entrepreneurship" value={54} />
            <ProgressRow label="Church Communication" value={61} />
            <ProgressRow label="Community Initiatives" value={38} />
          </div>
        </DashCard>
      </div>

      <div className="grid gap-6 xl:grid-cols-3">
        <DashCard title="Sponsorship matching" action="Open queue" className="xl:col-span-2">
          <DataTable
            columns={["Child", "Programme", "Sponsor", "Status"]}
            rows={[
              ["—", "Education", "—", <Pill tone="warn">Awaiting match</Pill>],
              ["—", "Education", "—", <Pill tone="good">Matched</Pill>],
              ["—", "Community", "—", <Pill>Under review</Pill>],
              ["—", "Education", "—", <Pill tone="good">Matched</Pill>],
            ]}
          />
        </DashCard>

        <DashCard title="Activity feed">
          <ul className="space-y-5 text-sm">
            {[
              "Placeholder: new sponsor registration",
              "Placeholder: donation receipt issued",
              "Placeholder: academic report uploaded",
              "Placeholder: volunteer application received",
            ].map((a) => (
              <li key={a} className="flex gap-3">
                <span className="mt-2 size-1.5 shrink-0 rotate-45 bg-accent" aria-hidden="true" />
                <span className="min-w-0 text-muted-foreground">{a}</span>
              </li>
            ))}
          </ul>
        </DashCard>
      </div>

      <DashCard title="Audit logs" action="View all">
        <DataTable
          columns={["Timestamp", "Actor", "Action", "Result"]}
          rows={[
            ["—", "Administrator", "Placeholder action", <Pill tone="good">Success</Pill>],
            ["—", "Administrator", "Placeholder action", <Pill tone="good">Success</Pill>],
            ["—", "System", "Placeholder job", <Pill>Queued</Pill>],
          ]}
        />
      </DashCard>
    </DashShell>
  );
}
