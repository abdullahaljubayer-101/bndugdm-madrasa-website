"use client";

import { useSite } from "@/lib/data/site-provider";
import { asset } from "@/lib/format";
import { peopleIn } from "@/lib/people";
import type { PersonGroup } from "@/lib/types";

export function PeopleList({ group }: { group: PersonGroup }) {
  const people = peopleIn(useSite().data.people, group);
  if (people.length === 0) return <p className="empty">এখনো কারও তথ্য যোগ করা হয়নি।</p>;
  return (
    <ul className="people">
      {people.map((person) => (
        <li key={person.id}>
          {person.photo ? (
            <img src={asset(person.photo)} alt="" />
          ) : (
            <svg className="no-photo" viewBox="0 0 80 80" aria-hidden="true">
              <path d="M40 66V34" />
              <path d="M40 46c-14 0-20-8-20-20 13 0 20 8 20 20zM40 38c0-11 6-17 18-18 0 11-6 18-18 18z" />
            </svg>
          )}
          <h2>{person.name}</h2>
          <p>{person.role}</p>
          {person.phone && <p className="person-contact">{person.phone}</p>}
          {person.email && <p className="person-contact">{person.email}</p>}
        </li>
      ))}
    </ul>
  );
}
