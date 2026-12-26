import type { Metadata } from "next";
import { PageTitle } from "@/components/page-title";
import { PeopleList } from "@/components/people-list";

export const metadata: Metadata = { title: "কর্মচারী" };

export default function StaffPage() {
  return (
    <>
      <PageTitle title="কর্মচারী" />
      <section className="block">
        <PeopleList group="staff" />
      </section>
    </>
  );
}
