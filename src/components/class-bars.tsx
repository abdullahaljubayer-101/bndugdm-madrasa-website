"use client";

import { useSite } from "@/lib/data/site-provider";
import { bangla } from "@/lib/format";
import { countStudents } from "@/lib/students";

/** One bar for each class, as long as its number of students. */
export function ClassBars() {
  const { data } = useSite();
  const { boys } = countStudents(data.classes);
  const largest = Math.max(1, ...data.classes.map((item) => item.boys + item.girls));
  return (
    <ul className="class-bars">
      {data.classes.map((item) => {
        const total = item.boys + item.girls;
        return (
          <li key={item.id}>
            <span>{item.name}</span>
            <i style={{ width: `${(total / largest) * 100}%` }} data-level={item.level} />
            <b>
              {bangla(total)}
              {boys > 0 && <small> ({bangla(item.boys)} ছাত্র, {bangla(item.girls)} ছাত্রী)</small>}
            </b>
          </li>
        );
      })}
    </ul>
  );
}
