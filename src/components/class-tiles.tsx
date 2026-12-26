"use client";

import { useSite } from "@/lib/data/site-provider";
import { asset } from "@/lib/format";

export function ClassTiles({ kind }: { kind: "routine" | "result" }) {
  const { data } = useSite();
  return (
    <ul className="class-tiles">
      {data.classes.map((item) => {
        const file = item[kind];
        return (
          <li key={item.id}>
            {file ? (
              <a href={asset(file.url)} download={file.name}>
                <strong>{item.name}</strong>
                <span>নামিয়ে নিন</span>
              </a>
            ) : (
              <div>
                <strong>{item.name}</strong>
                <span>শিগগির আসবে</span>
              </div>
            )}
          </li>
        );
      })}
    </ul>
  );
}
