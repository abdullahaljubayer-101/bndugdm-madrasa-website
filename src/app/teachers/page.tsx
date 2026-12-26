import type { Metadata } from "next";
import { PageTitle } from "@/components/page-title";
import { PeopleList } from "@/components/people-list";

export const metadata: Metadata = { title: "শিক্ষক" };

export default function TeachersPage() {
  return (
    <>
      <PageTitle title="শিক্ষক" />
      <section className="block">
        <PeopleList group="teacher" />
      </section>
    </>
  );
}
