export const NAVIGATION: { heading: string; links: { label: string; href: string }[] }[] = [
  {
    heading: "",
    links: [
      { label: "প্রচ্ছদ", href: "/" },
      { label: "আমাদের কথা", href: "/about/" },
      { label: "নোটিশ", href: "/notices/" },
      { label: "অনুষ্ঠান", href: "/events/" },
      { label: "ছবি", href: "/gallery/" },
    ],
  },
  {
    heading: "পড়াশোনা",
    links: [
      { label: "ভর্তি", href: "/admission/" },
      { label: "রুটিন", href: "/routine/" },
      { label: "ফলাফল", href: "/results/" },
      { label: "শিক্ষার্থী", href: "/students/" },
    ],
  },
  {
    heading: "মানুষ",
    links: [
      { label: "শিক্ষক", href: "/teachers/" },
      { label: "ম্যানেজিং কমিটি", href: "/committee/" },
      { label: "কর্মচারী", href: "/staff/" },
      { label: "যোগাযোগ", href: "/contact/" },
    ],
  },
];
