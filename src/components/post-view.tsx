"use client";

import Link from "next/link";
import { useSearchParams } from "next/navigation";
import { useSite } from "@/lib/data/site-provider";
import { asset, formatDate } from "@/lib/format";

interface Props {
  table: "notices" | "events";
  backLabel: string;
}

export function PostView({ table, backLabel }: Props) {
  const { data, ready } = useSite();
  const id = useSearchParams().get("id");
  const post = data[table].find((item) => item.id === id);

  if (!post) {
    return (
      <div className="sheet">
        <h1>{ready ? "পাওয়া যায়নি" : "খোঁজা হচ্ছে..."}</h1>
        {ready && <p>লেখাটি মুছে ফেলা হয়েছে, অথবা লিংকটি ঠিক নেই।</p>}
        <Link href={`/${table}/`}>{backLabel}</Link>
      </div>
    );
  }
  return (
    <article className="sheet article">
      <Link href={`/${table}/`}>{backLabel}</Link>
      <h1>{post.title}</h1>
      <time dateTime={post.date}>{formatDate(post.date)}</time>
      {post.text.split(/\n+/).map((paragraph, index) => <p key={index}>{paragraph}</p>)}
      {post.file && (
        <a className="button" href={asset(post.file.url)} download={post.file.name}>
          ফাইল নামান: {post.file.name}
        </a>
      )}
    </article>
  );
}
