import type { Metadata } from "next";
import { PageTitle } from "@/components/page-title";
import { ClassTiles } from "@/components/class-tiles";

export const metadata: Metadata = { title: "রুটিন" };

export default function RoutinePage() {
  return (
    <>
      <PageTitle title="রুটিন" />
      <section className="block">
        <ClassTiles kind="routine" />
      </section>
    </>
  );
}
