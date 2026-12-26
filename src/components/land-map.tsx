"use client";

import { useState } from "react";
import { LAND } from "@/content/facts";
import { bangla } from "@/lib/format";

const TOTAL = LAND.reduce((sum, part) => sum + part.size, 0);
const SQUARE_METRES = 40.47; // in one decimal
const COLUMNS = [["field", "garden"], ["pond"], ["play", "building"]];

type PartId = (typeof LAND)[number]["id"];

/** Every part is drawn as large as its share of the land. */
export function LandMap() {
  const [selected, setSelected] = useState<PartId>("pond");
  const part = LAND.find((item) => item.id === selected)!;

  return (
    <div className="land">
      <div className="land-map">
        {COLUMNS.map((ids) => {
          const parts = LAND.filter((item) => ids.includes(item.id));
          return (
            <div key={ids[0]} style={{ flexGrow: parts.reduce((sum, item) => sum + item.size, 0) }}>
              {parts.map((item) => (
                <button
                  key={item.id}
                  className={`land-${item.id}`}
                  style={{ flexGrow: item.size }}
                  aria-pressed={item.id === selected}
                  onClick={() => setSelected(item.id)}
                >
                  <span>{item.name}</span>
                </button>
              ))}
            </div>
          );
        })}
      </div>
      <div className="land-info" aria-live="polite">
        <h3>{part.name}</h3>
        <p><strong>{bangla(part.size)}</strong> শতক</p>
        <p>
          মোট জমির {bangla(Math.round((part.size / TOTAL) * 100))}%, প্রায় {bangla(Math.round((part.size * SQUARE_METRES) / 10) * 10)} বর্গমিটার
        </p>
      </div>
    </div>
  );
}
