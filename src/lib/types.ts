export interface FileRef {
  name: string;
  url: string;
}

export interface Announcement {
  id: string;
  date: string; // YYYY-MM-DD
  text: string;
}

/** Notices and events have the same shape. */
export interface Post {
  id: string;
  date: string;
  title: string;
  text: string;
  file: FileRef | null;
}

export type PersonGroup = "teacher" | "committee" | "staff";

export interface Person {
  id: string;
  group: PersonGroup;
  name: string;
  role: string;
  phone: string;
  email: string;
  photo: string; // empty when there is no photo
}

export interface ClassInfo {
  id: string;
  name: string;
  level: string;
  boys: number;
  girls: number;
  routine: FileRef | null;
  result: FileRef | null;
}

export interface GalleryPhoto {
  id: string;
  title: string;
  image: string;
}

export interface Application {
  id: string;
  date: string;
  className: string;
  name: string;
  father: string;
  mother: string;
  address: string;
  phone: string;
}

export interface Settings {
  address: string;
  email: string;
  phone1: string;
  phone2: string;
  facebook: string;
  linkedin: string;
  youtube: string;
  heroImage: string;
  about: string;
  aboutImage: string;
  headMessage: string;
  presidentMessage: string;
  admissionInfo: string;
  admissionForm: FileRef | null;
}

export interface Tables {
  announcements: Announcement;
  notices: Post;
  events: Post;
  people: Person;
  classes: ClassInfo;
  gallery: GalleryPhoto;
  applications: Application;
}

export type TableName = keyof Tables;

export type SiteData = { [T in TableName]: Tables[T][] } & { settings: Settings };
