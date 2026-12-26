const MONTHS = [
  "জানুয়ারি", "ফেব্রুয়ারি", "মার্চ", "এপ্রিল", "মে", "জুন",
  "জুলাই", "আগস্ট", "সেপ্টেম্বর", "অক্টোবর", "নভেম্বর", "ডিসেম্বর",
];

/** Writes the digits in Bangla: 2026 becomes ২০২৬. */
export function bangla(value: string | number): string {
  return String(value).replace(/\d/g, (digit) => "০১২৩৪৫৬৭৮৯"[Number(digit)]);
}

/** Splits 2026-12-20 into day, month and year, in Bangla. */
export function dateParts(date: string) {
  const [year, month, day] = date.split("-").map(Number);
  return { day: bangla(day), month: MONTHS[month - 1] ?? "", year: bangla(year) };
}

export function formatDate(date: string): string {
  const { day, month, year } = dateParts(date);
  return `${day} ${month} ${year}`;
}

/** Today in the visitor's own time zone, as YYYY-MM-DD. */
export function today(): string {
  const now = new Date();
  const pad = (value: number) => String(value).padStart(2, "0");
  return `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}`;
}

export function newestFirst<T extends { date: string }>(rows: T[]): T[] {
  return [...rows].sort((a, b) => b.date.localeCompare(a.date));
}

/** Adds the site's folder to the address of a file in public/. */
export function asset(url: string): string {
  return url.startsWith("/") ? `${process.env.NEXT_PUBLIC_BASE_PATH ?? ""}${url}` : url;
}
