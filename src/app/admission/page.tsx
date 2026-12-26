"use client";

import { AdmissionForm } from "@/components/admission-form";
import { PageTitle } from "@/components/page-title";
import { useSite } from "@/lib/data/site-provider";
import { asset } from "@/lib/format";

export default function AdmissionPage() {
  const { settings } = useSite().data;
  const papers = settings.admissionInfo.split("\n").filter((line) => line.trim());

  return (
    <>
      <PageTitle title="ভর্তি" />
      <section className="block admission">
        <div>
          <h2>সঙ্গে যা আনবেন</h2>
          <ul className="papers">{papers.map((paper) => <li key={paper}>{paper}</li>)}</ul>
          {settings.admissionForm && (
            <p>
              কাগজে পূরণ করতে চাইলে{" "}
              <a href={asset(settings.admissionForm.url)} download={settings.admissionForm.name}>ভর্তি ফরম নামিয়ে নিন</a>।
            </p>
          )}
        </div>
        <AdmissionForm />
      </section>
    </>
  );
}
