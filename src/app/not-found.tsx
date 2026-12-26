import Link from "next/link";

export default function NotFound() {
  return (
    <div className="sheet">
      <h1>পাতাটি নেই</h1>
      <p>ঠিকানাটি বদলে গেছে, অথবা লিখতে ভুল হয়েছে।</p>
      <Link href="/">প্রচ্ছদে যান</Link>
    </div>
  );
}
