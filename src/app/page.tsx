"use client";

import Link from "next/link";
import { ClassBars } from "@/components/class-bars";
import { EventLine } from "@/components/event-line";
import { LandMap } from "@/components/land-map";
import { NoticeBoard } from "@/components/notice-board";
import { VillageScene } from "@/components/village-scene";
import { MADRASA } from "@/content/facts";
import { useSite } from "@/lib/data/site-provider";
import { asset, bangla, formatDate, newestFirst } from "@/lib/format";
import { peopleIn } from "@/lib/people";
import { countStudents } from "@/lib/students";

export default function HomePage() {
  const { data } = useSite();
  const { settings } = data;
  const announcement = newestFirst(data.announcements)[0];
  const head = peopleIn(data.people, "teacher")[0];
  const president = peopleIn(data.people, "committee")[0];

  return (
    <>
      <section className="welcome">
        {settings.heroImage ? <img className="scene" src={asset(settings.heroImage)} alt="" /> : <VillageScene />}
        <div>
          <h1>{MADRASA.name}</h1>
          <p>ভৈরবনগর গ্রামের মেয়েদের মাদ্রাসা, {bangla(MADRASA.founded)} সাল থেকে</p>
          <Link className="button" href="/admission/">ভর্তির আবেদন</Link>
        </div>
      </section>

      {announcement && (
        <p className="announcement">
          <strong>জরুরি</strong>
          <span>{announcement.text}</span>
          <time dateTime={announcement.date}>{formatDate(announcement.date)}</time>
        </p>
      )}

      <section className="block">
        <h2>নোটিশ</h2>
        <NoticeBoard limit={3} />
        <Link className="more" href="/notices/">সব নোটিশ দেখুন</Link>
      </section>

      <section className="block land-block">
        <h2>১৩৩ শতক জমির ওপর আমাদের মাদ্রাসা</h2>
        <p>কোনো একটি অংশে চাপ দিন। ছবিতে যে অংশ যত বড়, জমিও তত বেশি।</p>
        <LandMap />
      </section>

      <section className="block two">
        <div>
          <h2>{bangla(countStudents(data.classes).total)} জন মেয়ে পড়ে এখানে</h2>
          <ClassBars />
        </div>
        <div>
          <h2>অনুষ্ঠান</h2>
          <EventLine limit={3} />
          <Link className="more" href="/events/">সব অনুষ্ঠান</Link>
        </div>
      </section>

      <section className="block voices">
        <figure>
          <blockquote>{settings.headMessage}</blockquote>
          {head && <figcaption><strong>{head.name}</strong> {head.role}</figcaption>}
        </figure>
        <figure>
          <blockquote>{settings.presidentMessage}</blockquote>
          {president && <figcaption><strong>{president.name}</strong> {president.role}</figcaption>}
        </figure>
      </section>
    </>
  );
}
