"use client";

import { useState } from "react";
import { useSite } from "@/lib/data/site-provider";
import type { TableName, Tables } from "@/lib/types";
import { EditForm } from "./edit-form";
import type { Field } from "./fields";

interface Props<T extends TableName> {
  table: T;
  rows: Tables[T][];
  fields: Field<Tables[T]>[];
  /** The values of a new row, without its id. */
  empty: () => Omit<Tables[T], "id">;
  title: (row: Tables[T]) => string;
  detail: (row: Tables[T]) => string;
  addLabel: string;
}

export function ListEditor<T extends TableName>({ table, rows, fields, empty, title, detail, addLabel }: Props<T>) {
  const { add, update, remove } = useSite();
  const [open, setOpen] = useState<string | null>(null); // a row id, or "new"

  return (
    <div className="list-editor">
      {open === "new" ? (
        <EditForm
          fields={fields}
          initial={{ ...empty(), id: crypto.randomUUID() } as Tables[T]}
          saveLabel="যোগ করুন"
          onSave={async (row) => {
            await add(table, row);
            setOpen(null);
          }}
          onCancel={() => setOpen(null)}
        />
      ) : (
        <button className="button" onClick={() => setOpen("new")}>{addLabel}</button>
      )}

      {rows.length === 0 && <p className="empty">এখানে এখনো কিছু নেই।</p>}
      <ul className="admin-rows">
        {rows.map((row) => (
          <li key={row.id}>
            {open === row.id ? (
              <EditForm
                fields={fields}
                initial={row}
                saveLabel="সংরক্ষণ করুন"
                onSave={async (changed) => {
                  await update(table, changed);
                  setOpen(null);
                }}
                onCancel={() => setOpen(null)}
              />
            ) : (
              <>
                <div>
                  <strong>{title(row)}</strong>
                  <span>{detail(row)}</span>
                </div>
                <button className="text-button" onClick={() => setOpen(row.id)} aria-label={`বদলান: ${title(row)}`}>বদলান</button>
                <button
                  className="text-button danger"
                  aria-label={`মুছুন: ${title(row)}`}
                  onClick={() => {
                    if (confirm(`“${title(row)}” মুছে ফেলবেন?`)) void remove(table, row.id);
                  }}
                >
                  মুছুন
                </button>
              </>
            )}
          </li>
        ))}
      </ul>
    </div>
  );
}
