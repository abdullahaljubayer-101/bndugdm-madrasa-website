import type { ClassInfo } from "@/lib/types";

export function countStudents(classes: ClassInfo[]) {
  const boys = classes.reduce((sum, item) => sum + item.boys, 0);
  const girls = classes.reduce((sum, item) => sum + item.girls, 0);
  return { boys, girls, total: boys + girls };
}

/** The classes of each level, in the order they appear. */
export function byLevel(classes: ClassInfo[]) {
  const levels = [...new Set(classes.map((item) => item.level))];
  return levels.map((level) => ({ level, classes: classes.filter((item) => item.level === level) }));
}
