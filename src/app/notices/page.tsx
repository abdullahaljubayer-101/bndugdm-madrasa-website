import type { Metadata } from "next";
import { PageTitle } from "@/components/page-title";
import { NoticeBoard } from "@/components/notice-board";

export const metadata: Metadata = { title: "নোটিশ" };

export default function NoticesPage() {
  return (
    <>
      <PageTitle title="নোটিশ" />
      <section className="block">
        <NoticeBoard />
      </section>
    </>
  );
}
