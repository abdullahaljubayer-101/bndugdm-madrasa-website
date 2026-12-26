"use client";

import { EMERGENCY_NUMBERS, PHOTO_CREDITS } from "@/content/facts";
import { useSite } from "@/lib/data/site-provider";

export function SiteFooter() {
  const { settings } = useSite().data;
  return (
    <footer className="site-footer">
      <ul className="hotlines" aria-label="জরুরি নম্বর">
        {EMERGENCY_NUMBERS.map(([number, label]) => (
          <li key={number}><strong>{number}</strong>{label}</li>
        ))}
      </ul>
      <div className="footer-row">
        <p>{settings.address}<br />{settings.phone1}, {settings.email}</p>
        <p>
          <a href="https://moedu.gov.bd/">শিক্ষা মন্ত্রণালয়</a>
          <a href="https://bmeb.gov.bd/">মাদ্রাসা শিক্ষা বোর্ড</a>
        </p>
      </div>
      <p className="credits">
        মাদ্রাসা ভবন ও শ্রেণিকক্ষের ছবি আঁকা, আসল নয়।{" "}
        {PHOTO_CREDITS.map((credit) => (
          <span key={credit.what}>
            {credit.what}: <a href={credit.url}>{credit.who}</a>, {credit.license}.{" "}
          </span>
        ))}
      </p>
    </footer>
  );
}
