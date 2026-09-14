#!/usr/bin/env python3
"""Focused fidelity: titles, descriptions, quoted copy with spaces, quirk phrases."""

from __future__ import annotations

import re
from pathlib import Path

SRC = Path(r"C:\Users\user\Desktop\me2\_lovable_source\src")
BLADE = Path(r"C:\Users\user\Desktop\me2\resources\views")

pairs = [
    ("routes/index.tsx", ["pages/home.blade.php", "components/layouts/site.blade.php"], "/"),
    ("routes/who-we-are.tsx", ["pages/who-we-are.blade.php", "components/layouts/site.blade.php"], "/who-we-are"),
    ("routes/pillars.index.tsx", ["pages/pillars/index.blade.php", "components/layouts/site.blade.php"], "/pillars"),
    ("routes/pillars.education.tsx", ["pages/pillars/education.blade.php", "components/layouts/site.blade.php"], "/pillars/education"),
    ("routes/pillars.entrepreneurship.tsx", ["pages/pillars/entrepreneurship.blade.php", "components/layouts/site.blade.php"], "/pillars/entrepreneurship"),
    ("routes/pillars.church-communication.tsx", ["pages/pillars/church-communication.blade.php", "components/layouts/site.blade.php"], "/pillars/church-communication"),
    ("routes/sponsorship.tsx", ["pages/sponsorship.blade.php", "components/layouts/site.blade.php"], "/sponsorship"),
    ("routes/volunteer.tsx", ["pages/volunteer.blade.php", "components/layouts/site.blade.php"], "/volunteer"),
    ("routes/partner.tsx", ["pages/partner.blade.php", "components/layouts/site.blade.php"], "/partner"),
    ("routes/give.tsx", ["pages/give.blade.php", "components/layouts/site.blade.php"], "/give"),
    ("routes/contact.tsx", ["pages/contact.blade.php", "components/layouts/site.blade.php"], "/contact"),
    ("routes/news.tsx", ["pages/news.blade.php", "components/layouts/site.blade.php"], "/news"),
    ("routes/portal.index.tsx", ["pages/portal/index.blade.php", "components/layouts/site.blade.php"], "/portal"),
    ("routes/portal.sponsor.tsx", ["pages/portal/sponsor.blade.php", "components/layouts/dashboard.blade.php"], "/portal/sponsor"),
    ("routes/portal.admin.tsx", ["pages/portal/admin.blade.php", "components/layouts/dashboard.blade.php"], "/portal/admin"),
    ("components/site/SiteHeader.tsx", ["components/site/header.blade.php", "resources/js/app.js"], "header"),
    ("components/site/SiteFooter.tsx", ["components/site/footer.blade.php"], "footer"),
]

# Fix header js path - it's under resources not views
pairs[15] = (
    "components/site/SiteHeader.tsx",
    None,  # special
    "header",
)

QUIRKS = [
    "career choice.it is a mindset",
    "pass examinations it should prepare",
    "support program that transform",
    "This is a design preview. Payment processing is not yet connected.",
    "This is a design preview. Message delivery is not yet connected.",
    "ME2 Foundation logo",
    "Skip to content",
    "Transforming Communities. Empowering Futures.",
    "— Child Sponsorship Programme (Education)",
    "— Child Sponsorship Programme",
]


def norm(s: str) -> str:
    return (
        s.replace("\u2019", "'")
        .replace("\u2018", "'")
        .replace("&amp;", "&")
        .replace("\\n", " ")
    )


def extract_copy_quotes(text: str) -> list[str]:
    # Remove commented blocks so we don't require commented content
    text = re.sub(r"/\*.*?\*/", "", text, flags=re.S)
    out = []
    seen = set()
    for m in re.finditer(r'"((?:\\.|[^"\\])*)"', text):
        raw = m.group(1)
        s = norm(raw)
        s = re.sub(r"\s+", " ", s).strip()
        if len(s) < 3:
            continue
        # Must look like copy: has space OR is a known short UI label
        short_ui = {
            "Give",
            "Volunteer",
            "Partner",
            "Donate",
            "Continue",
            "Manage",
            "Filters",
            "Export",
            "Search",
            "Newsletter",
            "Subscribe",
            "Contact",
            "Explore",
            "Programs",
            "Portals",
            "Faith",
            "Skill",
            "Strategy",
            "Education",
            "Monthly",
            "One-time",
            "Delivered",
            "Archived",
            "New",
            "Matched",
            "Sponsor",
            "Donor",
            "Church",
            "Letter",
            "Report",
            "Photo",
            "Date",
            "Type",
            "Summary",
            "Status",
            "Child",
            "Programme",
            "Actor",
            "Action",
            "Result",
            "Overview",
            "Account",
            "Engagement",
            "Dashboard",
            "Settings",
            "Messages",
            "Documents",
            "Wellbeing",
            "Attendance",
            "Placeholder",
            "Facebook",
            "Instagram",
            "LinkedIn",
            "YouTube",
            "Open menu",
            "Close menu",
            "Notifications",
            "Primary",
            "Mobile",
        }
        if " " not in s and s not in short_ui and "—" not in s and "–" not in s:
            continue
        if s.startswith("/") or s.startswith("@") or s.endswith((".jpg", ".png", ".tsx", ".ts")):
            continue
        if s in {"website", "summary_large_image", "article", "noindex", "robots"}:
            continue
        if re.search(r"(px-|py-|mt-|className|flex |grid |rounded-|border-|bg-|shadow-|sm:|lg:)", s):
            continue
        if s not in seen:
            seen.add(s)
            out.append(s)
    return out


def blade_blob(paths: list[str]) -> str:
    parts = []
    for p in paths:
        path = Path(p)
        if not path.is_absolute():
            if str(p).startswith("resources/"):
                path = Path(r"C:\Users\user\Desktop\me2") / p
            else:
                path = BLADE / p
        parts.append(path.read_text(encoding="utf-8"))
    return norm("\n".join(parts))


print("=== QUIRK CHECK (sitewide) ===")
all_blade = ""
for _, blades, page in [
    ("routes/index.tsx", ["pages/home.blade.php"], "/"),
    ("routes/pillars.entrepreneurship.tsx", ["pages/pillars/entrepreneurship.blade.php"], "/pillars/entrepreneurship"),
    ("routes/give.tsx", ["pages/give.blade.php"], "/give"),
    ("routes/contact.tsx", ["pages/contact.blade.php"], "/contact"),
    ("components/site/SiteHeader.tsx", ["components/site/header.blade.php"], "header"),
    ("components/site/SiteFooter.tsx", ["components/site/footer.blade.php"], "footer"),
]:
    all_blade += blade_blob(blades) + "\n"
# also search whole views
all_views = "\n".join(p.read_text(encoding="utf-8") for p in BLADE.rglob("*.blade.php"))
all_views = norm(all_views)
for q in QUIRKS:
    ok = norm(q) in all_views
    print(f"  {'OK' if ok else 'MISSING'}: {q}")

print("\n=== PER-PAGE QUOTED COPY ===")
results = []
page_pairs = [
    ("routes/index.tsx", ["pages/home.blade.php", "components/layouts/site.blade.php", "components/site/cta-band.blade.php"], "/"),
    ("routes/who-we-are.tsx", ["pages/who-we-are.blade.php", "components/layouts/site.blade.php", "components/site/cta-band.blade.php"], "/who-we-are"),
    ("routes/pillars.index.tsx", ["pages/pillars/index.blade.php", "components/layouts/site.blade.php", "components/site/cta-band.blade.php"], "/pillars"),
    ("routes/pillars.education.tsx", ["pages/pillars/education.blade.php", "components/layouts/site.blade.php", "components/site/cta-band.blade.php"], "/pillars/education"),
    ("routes/pillars.entrepreneurship.tsx", ["pages/pillars/entrepreneurship.blade.php", "components/layouts/site.blade.php", "components/site/cta-band.blade.php"], "/pillars/entrepreneurship"),
    ("routes/pillars.church-communication.tsx", ["pages/pillars/church-communication.blade.php", "components/layouts/site.blade.php", "components/site/cta-band.blade.php"], "/pillars/church-communication"),
    ("routes/sponsorship.tsx", ["pages/sponsorship.blade.php", "components/layouts/site.blade.php", "components/site/cta-band.blade.php"], "/sponsorship"),
    ("routes/volunteer.tsx", ["pages/volunteer.blade.php", "components/layouts/site.blade.php", "components/site/cta-band.blade.php"], "/volunteer"),
    ("routes/partner.tsx", ["pages/partner.blade.php", "components/layouts/site.blade.php", "components/site/cta-band.blade.php"], "/partner"),
    ("routes/give.tsx", ["pages/give.blade.php", "components/layouts/site.blade.php", "components/site/cta-band.blade.php"], "/give"),
    ("routes/contact.tsx", ["pages/contact.blade.php", "components/layouts/site.blade.php"], "/contact"),
    ("routes/news.tsx", ["pages/news.blade.php", "components/layouts/site.blade.php", "components/site/cta-band.blade.php"], "/news"),
    ("routes/portal.index.tsx", ["pages/portal/index.blade.php", "components/layouts/site.blade.php"], "/portal"),
    ("routes/portal.sponsor.tsx", ["pages/portal/sponsor.blade.php", "components/layouts/dashboard.blade.php", "components/dashboard/kpi-card.blade.php", "components/dashboard/card.blade.php", "components/dashboard/progress-row.blade.php", "components/dashboard/bar-chart.blade.php", "components/dashboard/pill.blade.php"], "/portal/sponsor"),
    ("routes/portal.admin.tsx", ["pages/portal/admin.blade.php", "components/layouts/dashboard.blade.php", "components/dashboard/kpi-card.blade.php", "components/dashboard/card.blade.php", "components/dashboard/progress-row.blade.php", "components/dashboard/bar-chart.blade.php", "components/dashboard/pill.blade.php"], "/portal/admin"),
    ("components/site/SiteHeader.tsx", ["components/site/header.blade.php"], "header"),
    ("components/site/SiteFooter.tsx", ["components/site/footer.blade.php"], "footer"),
]

for src_rel, blades, page in page_pairs:
    src = (SRC / src_rel).read_text(encoding="utf-8")
    quotes = extract_copy_quotes(src)
    blob = re.sub(r"\s+", " ", blade_blob(blades))
    # include app.js for Close menu
    if page == "header":
        blob += " " + norm((Path(r"C:\Users\user\Desktop\me2\resources\js\app.js")).read_text(encoding="utf-8"))

    missing = []
    for q in quotes:
        qn = re.sub(r"\s+", " ", q)
        if qn in blob:
            continue
        # allow emdash/hyphen swap
        if qn.replace("—", "-").replace("–", "-") in blob.replace("—", "-").replace("–", "-"):
            continue
        missing.append(q)

    status = "PASS" if not missing else f"FAIL ({len(missing)})"
    print(f"{page}: {status} checked={len(quotes)}")
    for m in missing:
        print(f"  MISSING: {m}")
    results.append((page, missing, len(quotes)))

# Also extract unquoted JSX text lines that are clearly copy (indented plain English)
print("\n=== JSX TEXT NODE SPOT CHECK (multi-word lines without quotes) ===")
jsx_text_re = re.compile(r"(?:^|\n)\s{6,}([A-Z][^\\n{<]{20,200})\n")
for src_rel, blades, page in page_pairs:
    if page in ("header", "footer"):
        continue
    src = (SRC / src_rel).read_text(encoding="utf-8")
    src = re.sub(r"/\*.*?\*/", "", src, flags=re.S)
    blob = re.sub(r"\s+", " ", blade_blob(blades))
    missing = []
    for m in jsx_text_re.finditer(src):
        line = norm(m.group(1)).strip()
        if line.endswith((",", "{", "}", "(", ")")):
            continue
        if any(line.startswith(p) for p in ("import", "export", "const", "function", "return", "type ", "interface")):
            continue
        if "{" in line or "}" in line:
            continue
        ln = re.sub(r"\s+", " ", line)
        if ln not in blob and ln.replace("—", "-") not in blob.replace("—", "-"):
            missing.append(ln)
    if missing:
        print(f"{page}: {len(missing)} possible")
        for x in missing[:12]:
            print(f"  ? {x}")
    else:
        print(f"{page}: PASS")
