// Public information about the madrasa. Unlike the sample data, this is real.
// Sources: sohopathi.com and locator.eduportalbd.com (EIIN 118986), read in December 2026.

export const MADRASA = {
  name: "ভৈরব নগর দারুল উলুম বালিকা দাখিল মাদ্রাসা",
  shortName: "ভৈরব নগর বালিকা দাখিল মাদ্রাসা",
  founded: 1996,
};

export const FACTS: [string, string][] = [
  ["EIIN", "১১৮৯৮৬"],
  ["প্রতিষ্ঠান কোড", "২০১৫৮"],
  ["প্রতিষ্ঠাকাল", "১৯৯৬"],
  ["ধরন", "বেসরকারি বালিকা মাদ্রাসা"],
  ["শ্রেণি", "প্রথম থেকে দশম"],
  ["গ্রাম ও ইউনিয়ন", "ভৈরবনগর, রমজাননগর"],
  ["উপজেলা ও জেলা", "শ্যামনগর, সাতক্ষীরা"],
  ["শিক্ষক", "১৬ জন (২০২৪)"],
  ["কর্মচারী", "৫ জন (২০২৪)"],
  ["কক্ষ", "১৩টি (২০২৪)"],
];

/** The madrasa's land, in decimals (শতক). */
export const LAND = [
  { id: "field", name: "আবাদি জমি", size: 40 },
  { id: "garden", name: "বাগান", size: 5 },
  { id: "pond", name: "পুকুর", size: 33 },
  { id: "play", name: "খেলার মাঠ", size: 30 },
  { id: "building", name: "ভবন", size: 25 },
] as const;

/** Share of students who passed the Dakhil exam, in percent. */
export const PASS_RATES: { year: number; rate: number; gpa5?: number }[] = [
  { year: 2026, rate: 68 },
  { year: 2025, rate: 31.6 },
  { year: 2024, rate: 95 },
  { year: 2023, rate: 85 },
  { year: 2022, rate: 95 },
  { year: 2021, rate: 100, gpa5: 3 },
  { year: 2020, rate: 100 },
];

export const EMERGENCY_NUMBERS: [string, string][] = [
  ["৯৯৯", "জাতীয় জরুরি সেবা"],
  ["১০৯", "নারী ও শিশু নির্যাতন প্রতিরোধ"],
  ["১০৯৮", "শিশু সহায়তা"],
  ["৩৩৩", "সরকারি তথ্য ও সেবা"],
];

export const PHOTO_CREDITS: { what: string; who: string; license: string; url: string }[] = [
  {
    what: "উপগ্রহের ছবি",
    who: "Sentinel-2 cloudless by EOX (contains modified Copernicus Sentinel data 2016 & 2017)",
    license: "CC BY 4.0",
    url: "https://s2maps.eu",
  },
  {
    what: "শ্যামনগরের জলাভূমি",
    who: "Cayambe, Wikimedia Commons",
    license: "CC BY-SA 4.0",
    url: "https://commons.wikimedia.org/wiki/File:Rural_landscape_from_FS_Hospital_Shyamnagar_2024_33.jpg",
  },
  {
    what: "ধানখেত",
    who: "Piers Brown, Flickr",
    license: "CC BY 2.0",
    url: "https://www.flickr.com/photos/32295332@N04/3424092344",
  },
  {
    what: "নদী",
    who: "D-Stanley, Flickr",
    license: "CC BY 2.0",
    url: "https://www.flickr.com/photos/79721788@N00/28302190176",
  },
];
