"use client";

import { ROLES } from "@/content/roles";
import { useSite } from "@/lib/data/site-provider";
import { bangla, formatDate, newestFirst, today } from "@/lib/format";
import { peopleIn } from "@/lib/people";
import { byLevel, countStudents } from "@/lib/students";
import type { Announcement, ClassInfo, GalleryPhoto, Person, PersonGroup, Post, Settings } from "@/lib/types";
import { EditForm } from "./edit-form";
import type { Field } from "./fields";
import { ListEditor } from "./list-editor";

const ANNOUNCEMENT_FIELDS: Field<Announcement>[] = [
  { key: "date", label: "তারিখ", type: "date", required: true },
  { key: "text", label: "ঘোষণা", type: "textarea", required: true },
];

const POST_FIELDS: Field<Post>[] = [
  { key: "date", label: "তারিখ", type: "date", required: true },
  { key: "title", label: "শিরোনাম", type: "text", required: true },
  { key: "text", label: "বিস্তারিত", type: "textarea" },
  { key: "file", label: "সংযুক্ত ফাইল", type: "file" },
];

const GALLERY_FIELDS: Field<GalleryPhoto>[] = [
  { key: "title", label: "ছবির শিরোনাম", type: "text", required: true },
  { key: "image", label: "ছবি", type: "image" },
];

const CLASS_FIELDS: Field<ClassInfo>[] = [
  { key: "boys", label: "ছাত্র", type: "number" },
  { key: "girls", label: "ছাত্রী", type: "number" },
  { key: "routine", label: "রুটিন", type: "file" },
  { key: "result", label: "ফলাফল", type: "file" },
];

const SETTINGS_FIELDS: Field<Settings>[] = [
  { key: "heroImage", label: "প্রচ্ছদের বড় ছবি", type: "image" },
  { key: "about", label: "মাদ্রাসা সম্পর্কে", type: "textarea", required: true },
  { key: "aboutImage", label: "পরিচিতির ছবি", type: "image" },
  { key: "headMessage", label: "প্রতিষ্ঠান প্রধানের বাণী", type: "textarea", required: true },
  { key: "presidentMessage", label: "সভাপতির বাণী", type: "textarea", required: true },
  { key: "admissionInfo", label: "ভর্তির কাগজপত্র (প্রতি লাইনে একটি)", type: "textarea" },
  { key: "admissionForm", label: "ভর্তি ফরম", type: "file" },
  { key: "address", label: "ঠিকানা", type: "text", required: true },
  { key: "phone1", label: "মোবাইল ১", type: "tel" },
  { key: "phone2", label: "মোবাইল ২", type: "tel" },
  { key: "email", label: "ইমেইল", type: "email" },
  { key: "facebook", label: "ফেসবুক লিংক", type: "url" },
  { key: "linkedin", label: "লিংকডইন লিংক", type: "url" },
  { key: "youtube", label: "ইউটিউব লিংক", type: "url" },
];

export function AnnouncementsSection() {
  const { data } = useSite();
  return (
    <ListEditor
      table="announcements"
      rows={newestFirst(data.announcements)}
      fields={ANNOUNCEMENT_FIELDS}
      empty={() => ({ date: today(), text: "" })}
      title={(row) => row.text}
      detail={(row) => formatDate(row.date)}
      addLabel="নতুন ঘোষণা"
    />
  );
}

export function PostsSection({ table, addLabel }: { table: "notices" | "events"; addLabel: string }) {
  const { data } = useSite();
  return (
    <ListEditor
      table={table}
      rows={newestFirst(data[table])}
      fields={POST_FIELDS}
      empty={() => ({ date: today(), title: "", text: "", file: null })}
      title={(row) => row.title}
      detail={(row) => formatDate(row.date) + (row.file ? ", ফাইল আছে" : "")}
      addLabel={addLabel}
    />
  );
}

export function PeopleSection({ group, addLabel }: { group: PersonGroup; addLabel: string }) {
  const { data } = useSite();
  const fields: Field<Person>[] = [
    { key: "name", label: "নাম", type: "text", required: true },
    { key: "role", label: "পদবি", type: "select", options: ROLES[group] },
    { key: "phone", label: "মোবাইল", type: "tel" },
    { key: "email", label: "ইমেইল", type: "email" },
    { key: "photo", label: "ছবি", type: "image" },
  ];
  return (
    <ListEditor
      table="people"
      rows={peopleIn(data.people, group)}
      fields={fields}
      empty={() => ({ group, name: "", role: ROLES[group][0], phone: "", email: "", photo: "" })}
      title={(row) => row.name}
      detail={(row) => row.role}
      addLabel={addLabel}
    />
  );
}

export function GallerySection() {
  const { data } = useSite();
  return (
    <ListEditor
      table="gallery"
      rows={data.gallery}
      fields={GALLERY_FIELDS}
      empty={() => ({ title: "", image: "" })}
      title={(row) => row.title}
      detail={(row) => (row.image ? "ছবি আছে" : "ছবি নেই")}
      addLabel="নতুন ছবি"
    />
  );
}

export function ClassesSection() {
  const { data, update } = useSite();
  return (
    <div className="class-editor">
      <p>মোট শিক্ষার্থী: {bangla(countStudents(data.classes).total)}</p>
      {byLevel(data.classes).map(({ level, classes }) => (
        <section key={level}>
          <h3>{level}</h3>
          {classes.map((item) => (
            <details key={item.id}>
              <summary>
                {item.name}
                <span>{bangla(item.boys + item.girls)} জন</span>
              </summary>
              <EditForm fields={CLASS_FIELDS} initial={item} saveLabel="সংরক্ষণ করুন" onSave={(row) => update("classes", row)} />
            </details>
          ))}
        </section>
      ))}
    </div>
  );
}

export function ApplicationsSection() {
  const { data, remove } = useSite();
  if (data.applications.length === 0) {
    return <p className="empty">এখনো কোনো আবেদন নেই। ভর্তি পাতা থেকে একটি আবেদন করলে এখানে দেখা যাবে।</p>;
  }
  return (
    <ul className="admin-rows applications">
      {newestFirst(data.applications).map((item) => (
        <li key={item.id}>
          <div>
            <strong>{item.name}</strong>
            <span>{item.className}, {formatDate(item.date)}</span>
            <span>পিতা: {item.father}, মাতা: {item.mother}</span>
            <span>{item.address}</span>
            <span>{item.phone}</span>
          </div>
          <button
            className="text-button danger"
            aria-label={`মুছুন: ${item.name}`}
            onClick={() => {
              if (confirm(`${item.name}-এর আবেদন মুছে ফেলবেন?`)) void remove("applications", item.id);
            }}
          >
            মুছুন
          </button>
        </li>
      ))}
    </ul>
  );
}

export function SettingsSection() {
  const { data, saveSettings } = useSite();
  return <EditForm fields={SETTINGS_FIELDS} initial={data.settings} saveLabel="সংরক্ষণ করুন" onSave={saveSettings} />;
}
