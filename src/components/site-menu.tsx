"use client";

import Link from "next/link";
import { usePathname } from "next/navigation";
import { useEffect, useState } from "react";
import { MADRASA } from "@/content/facts";
import { NAVIGATION } from "@/content/navigation";
import { Logo } from "./logo";

const PHONE_LINKS = [
  { label: "প্রচ্ছদ", href: "/" },
  { label: "নোটিশ", href: "/notices/" },
  { label: "ভর্তি", href: "/admission/" },
];

/** A side menu on wide screens. On phones it becomes a bar at the bottom. */
export function SiteMenu() {
  const pathname = usePathname();
  const [open, setOpen] = useState(false);

  useEffect(() => setOpen(false), [pathname]);

  useEffect(() => {
    if (!open) return;
    const onKey = (event: KeyboardEvent) => {
      if (event.key === "Escape") setOpen(false);
    };
    document.addEventListener("keydown", onKey);
    document.body.classList.add("menu-open");
    return () => {
      document.removeEventListener("keydown", onKey);
      document.body.classList.remove("menu-open");
    };
  }, [open]);

  const current = (href: string) => ((href === "/" ? pathname === "/" : pathname.startsWith(href)) ? "page" : undefined);

  return (
    <>
      <aside className={open ? "side open" : "side"} id="side-menu">
        <Link href="/" className="brand">
          <Logo />
          <strong>{MADRASA.name}</strong>
        </Link>
        <nav aria-label="প্রধান মেনু">
          {NAVIGATION.map(({ heading, links }) => (
            <div key={heading}>
              {heading && <h2>{heading}</h2>}
              {links.map((link) => (
                <Link key={link.href} href={link.href} aria-current={current(link.href)} onClick={() => setOpen(false)}>{link.label}</Link>
              ))}
            </div>
          ))}
        </nav>
        <Link href="/admin/" className="admin-link" onClick={() => setOpen(false)}>অ্যাডমিন ডেমো</Link>
      </aside>
      <nav className="phone-bar" aria-label="ছোট মেনু">
        {PHONE_LINKS.map((link) => (
          <Link key={link.href} href={link.href} aria-current={!open ? current(link.href) : undefined} onClick={() => setOpen(false)}>{link.label}</Link>
        ))}
        <button aria-expanded={open} aria-controls="side-menu" onClick={() => setOpen(!open)}>{open ? "বন্ধ" : "সব পাতা"}</button>
      </nav>
    </>
  );
}
