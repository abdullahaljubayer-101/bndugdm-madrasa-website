import type { Metadata } from "next";
import { PageTitle } from "@/components/page-title";
import { PeopleList } from "@/components/people-list";

export const metadata: Metadata = { title: "ম্যানেজিং কমিটি" };

export default function CommitteePage() {
  return (
    <>
      <PageTitle title="ম্যানেজিং কমিটি" />
      <section className="block">
        <PeopleList group="committee" />
      </section>
    </>
  );
}
