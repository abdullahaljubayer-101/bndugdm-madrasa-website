import type { Metadata } from "next";
import { PageTitle } from "@/components/page-title";
import { EventLine } from "@/components/event-line";

export const metadata: Metadata = { title: "অনুষ্ঠান" };

export default function EventsPage() {
  return (
    <>
      <PageTitle title="অনুষ্ঠান" />
      <section className="block">
        <EventLine />
      </section>
    </>
  );
}
