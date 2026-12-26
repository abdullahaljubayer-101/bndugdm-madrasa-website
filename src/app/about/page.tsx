"use client";

import { LandMap } from "@/components/land-map";
import { PageTitle } from "@/components/page-title";
import { FACTS } from "@/content/facts";
import { useSite } from "@/lib/data/site-provider";
import { asset } from "@/lib/format";

export default function AboutPage() {
  const { settings } = useSite().data;
  return (
    <>
      <PageTitle title="আমাদের কথা" />
      <section className="block about">
        <div>{settings.about.split(/\n+/).map((paragraph, index) => <p key={index}>{paragraph}</p>)}</div>
        {settings.aboutImage && <img src={asset(settings.aboutImage)} alt="" />}
      </section>
      <section className="block">
        <h2>এক নজরে</h2>
        <dl className="facts">
          {FACTS.map(([label, value]) => (
            <div key={label}>
              <dt>{label}</dt>
              <dd>{value}</dd>
            </div>
          ))}
        </dl>
      </section>
      <section className="block land-block">
        <h2>আমাদের জমি</h2>
        <LandMap />
      </section>
    </>
  );
}
