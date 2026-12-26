"use client";

import { ClassBars } from "@/components/class-bars";
import { PageTitle } from "@/components/page-title";
import { useSite } from "@/lib/data/site-provider";
import { bangla } from "@/lib/format";
import { byLevel, countStudents } from "@/lib/students";

export default function StudentsPage() {
  const { data } = useSite();
  return (
    <>
      <PageTitle title="শিক্ষার্থী" />
      <section className="block">
        <ul className="level-totals">
          {byLevel(data.classes).map(({ level, classes }) => (
            <li key={level}><strong>{bangla(countStudents(classes).total)}</strong> {level}</li>
          ))}
          <li><strong>{bangla(countStudents(data.classes).total)}</strong> মোট</li>
        </ul>
        <ClassBars />
      </section>
    </>
  );
}
