"use client";

import Link from "next/link";
import { useSite } from "@/lib/data/site-provider";
import { formatDate, newestFirst } from "@/lib/format";

export function NoticeBoard({ limit }: { limit?: number }) {
  const notices = newestFirst(useSite().data.notices).slice(0, limit);
  if (notices.length === 0) return <p className="empty">এখন কোনো নোটিশ নেই।</p>;
  return (
    <ul className="board">
      {notices.map((notice) => (
        <li key={notice.id}>
          <Link href={`/notices/view/?id=${encodeURIComponent(notice.id)}`}>
            <time dateTime={notice.date}>{formatDate(notice.date)}</time>
            <h3>{notice.title}</h3>
            <p>{notice.text}</p>
            {notice.file && <span className="tag">ফাইল আছে</span>}
          </Link>
        </li>
      ))}
    </ul>
  );
}
