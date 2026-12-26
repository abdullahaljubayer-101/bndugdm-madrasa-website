"use client";

import Link from "next/link";
import { useSite } from "@/lib/data/site-provider";
import { dateParts, newestFirst } from "@/lib/format";

export function EventLine({ limit }: { limit?: number }) {
  const events = newestFirst(useSite().data.events).slice(0, limit);
  if (events.length === 0) return <p className="empty">এখন কোনো অনুষ্ঠান নেই।</p>;
  return (
    <ol className="event-line">
      {events.map((event) => {
        const { day, month, year } = dateParts(event.date);
        return (
          <li key={event.id}>
            <time dateTime={event.date}><b>{day}</b> {month} {year}</time>
            <div>
              <h3><Link href={`/events/view/?id=${encodeURIComponent(event.id)}`}>{event.title}</Link></h3>
              <p>{event.text}</p>
            </div>
          </li>
        );
      })}
    </ol>
  );
}
