"use client";

import { PageTitle } from "@/components/page-title";
import { useSite } from "@/lib/data/site-provider";
import { asset } from "@/lib/format";

export default function ContactPage() {
  const { settings } = useSite().data;
  const social = [
    ["ফেসবুক", settings.facebook],
    ["লিংকডইন", settings.linkedin],
    ["ইউটিউব", settings.youtube],
  ].filter(([, url]) => /^https?:\/\//.test(url));

  return (
    <>
      <PageTitle title="যোগাযোগ" />
      <section className="block">
        <div className="map">
          <img src={asset("/images/area-satellite.jpg")} alt="ভৈরবনগর গ্রামের উপগ্রহের ছবি" />
          <span className="pin" aria-hidden="true" />
          <address>
            <strong>ঠিকানা</strong>
            <p>{settings.address}</p>
            <p>{[settings.phone1, settings.phone2].filter(Boolean).join(", ")}<br />{settings.email}</p>
            <p className="social">
              {social.map(([label, url]) => <a key={label} href={url}>{label}</a>)}
              <a href="https://www.openstreetmap.org/?mlat=22.286718&mlon=89.076914#map=16/22.286718/89.076914">মানচিত্রে দেখুন</a>
            </p>
          </address>
        </div>
      </section>
    </>
  );
}
