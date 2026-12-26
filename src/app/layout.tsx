import type { Metadata } from "next";
import { Baloo_Da_2, Hind_Siliguri } from "next/font/google";
import { SampleStrip } from "@/components/sample-strip";
import { SiteFooter } from "@/components/site-footer";
import { SiteMenu } from "@/components/site-menu";
import { MADRASA } from "@/content/facts";
import { SiteProvider } from "@/lib/data/site-provider";
import "./globals.css";
import "./admin.css";

const baloo = Baloo_Da_2({ subsets: ["bengali", "latin"], variable: "--font-baloo" });
const hind = Hind_Siliguri({ subsets: ["bengali", "latin"], weight: ["400", "600"], variable: "--font-hind" });

export const metadata: Metadata = {
  title: { default: MADRASA.name, template: `%s | ${MADRASA.shortName}` },
  description: "শ্যামনগর, সাতক্ষীরার একটি বালিকা মাদ্রাসার নমুনা ওয়েবসাইট।",
  robots: { index: false, follow: false }, // a demo should not appear in search results
};

export default function RootLayout({ children }: { children: React.ReactNode }) {
  return (
    <html lang="bn" className={`${baloo.variable} ${hind.variable}`}>
      <body>
        <SiteProvider>
          <a className="skip" href="#content">মূল অংশে যান</a>
          <SiteMenu />
          <div className="page">
            <SampleStrip />
            <main id="content">{children}</main>
            <SiteFooter />
          </div>
        </SiteProvider>
      </body>
    </html>
  );
}
