import type { Metadata } from "next";
import { ClassTiles } from "@/components/class-tiles";
import { PageTitle } from "@/components/page-title";
import { PassRates } from "@/components/pass-rates";

export const metadata: Metadata = { title: "ফলাফল" };

export default function ResultsPage() {
  return (
    <>
      <PageTitle title="ফলাফল" />
      <section className="block">
        <ClassTiles kind="result" />
      </section>
      <section className="block">
        <h2>দাখিল পরীক্ষায় পাসের হার</h2>
        <PassRates />
        <p className="muted">সূত্র: sohopathi.com, ডিসেম্বর ২০২৬</p>
      </section>
    </>
  );
}
