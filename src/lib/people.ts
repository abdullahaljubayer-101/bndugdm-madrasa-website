import { ROLES } from "@/content/roles";
import type { Person, PersonGroup } from "@/lib/types";

/** The people of one group, the highest role first. */
export function peopleIn(people: Person[], group: PersonGroup): Person[] {
  const rank = (person: Person) => {
    const index = ROLES[group].indexOf(person.role);
    return index < 0 ? ROLES[group].length : index;
  };
  return people.filter((person) => person.group === group).sort((a, b) => rank(a) - rank(b));
}
