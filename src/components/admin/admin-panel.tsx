"use client";

import { useEffect, useState, type ReactNode } from "react";
import { useSite } from "@/lib/data/site-provider";
import {
  AnnouncementsSection,
  ApplicationsSection,
  ClassesSection,
  GallerySection,
  PeopleSection,
  PostsSection,
  SettingsSection,
} from "./sections";

const SECTIONS: { id: string; title: string; content: ReactNode }[] = [
  { id: "notices", title: "নোটিশ", content: <PostsSection key="notices" table="notices" addLabel="নতুন নোটিশ" /> },
  { id: "announcements", title: "জরুরি ঘোষণা", content: <AnnouncementsSection /> },
  { id: "events", title: "অনুষ্ঠান", content: <PostsSection key="events" table="events" addLabel="নতুন অনুষ্ঠান" /> },
  { id: "applications", title: "ভর্তির আবেদন", content: <ApplicationsSection /> },
  { id: "teachers", title: "শিক্ষক", content: <PeopleSection key="teacher" group="teacher" addLabel="নতুন শিক্ষক" /> },
  { id: "committee", title: "ম্যানেজিং কমিটি", content: <PeopleSection key="committee" group="committee" addLabel="নতুন সদস্য" /> },
  { id: "staff", title: "কর্মচারী", content: <PeopleSection key="staff" group="staff" addLabel="নতুন কর্মচারী" /> },
  { id: "classes", title: "শ্রেণি, রুটিন ও ফল", content: <ClassesSection /> },
  { id: "gallery", title: "গ্যালারি", content: <GallerySection /> },
  { id: "settings", title: "মূল তথ্য", content: <SettingsSection /> },
];

const SIGNED_IN = "demo-admin";

// This door has no lock on purpose: it is a demo and every change stays in the
// visitor's browser. With a real database, put a real sign-in here.
export function AdminPanel() {
  const { ready, reset } = useSite();
  const [inside, setInside] = useState(false);
  const [current, setCurrent] = useState(SECTIONS[0].id);
  const [version, setVersion] = useState(0); // a new number closes every open form

  useEffect(() => setInside(sessionStorage.getItem(SIGNED_IN) === "yes"), []);

  function enter() {
    sessionStorage.setItem(SIGNED_IN, "yes");
    setInside(true);
  }

  function leave() {
    sessionStorage.removeItem(SIGNED_IN);
    setInside(false);
  }

  async function startOver() {
    if (!confirm("আপনার সব পরিবর্তন মুছে নমুনা তথ্য ফিরিয়ে আনবেন?")) return;
    await reset();
    setVersion((value) => value + 1);
  }

  if (!inside) {
    return (
      <div className="admin-door">
        <h1>অ্যাডমিন প্যানেল</h1>
        <p>এটি ডেমো, তাই পাসওয়ার্ড লাগবে না। নোটিশ, শিক্ষক, ছবি সব বদলে দেখতে পারেন। পরিবর্তন শুধু আপনার ব্রাউজারে থাকবে, অন্য কেউ দেখবে না।</p>
        <button className="button" onClick={enter}>ডেমো অ্যাডমিনে ঢুকুন</button>
      </div>
    );
  }

  const section = SECTIONS.find((item) => item.id === current)!;
  return (
    <div className="admin">
      <nav className="admin-nav" aria-label="অ্যাডমিন">
        {SECTIONS.map((item) => (
          <button key={item.id} aria-current={item.id === current ? "page" : undefined} onClick={() => setCurrent(item.id)}>
            {item.title}
          </button>
        ))}
      </nav>
      <div className="admin-body">
        <header>
          <h1>{section.title}</h1>
          <button className="text-button" onClick={startOver}>নমুনা তথ্য ফিরিয়ে আনুন</button>
          <button className="text-button" onClick={leave}>বেরিয়ে যান</button>
        </header>
        {ready ? <div key={`${current}-${version}`}>{section.content}</div> : <p>তথ্য আসছে...</p>}
      </div>
    </div>
  );
}
