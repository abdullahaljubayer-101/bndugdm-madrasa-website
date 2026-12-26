"use client";

import { useState, type FormEvent } from "react";
import { FieldInput, type Field } from "./fields";

interface Props<T> {
  fields: Field<T>[];
  initial: T;
  saveLabel: string;
  onSave: (value: T) => Promise<void>;
  onCancel?: () => void;
}

export function EditForm<T>({ fields, initial, saveLabel, onSave, onCancel }: Props<T>) {
  const [draft, setDraft] = useState(initial);
  const [status, setStatus] = useState("");

  async function submit(event: FormEvent) {
    event.preventDefault();
    setStatus("সংরক্ষণ হচ্ছে...");
    try {
      await onSave(draft);
      setStatus("সংরক্ষণ হয়েছে।");
    } catch {
      setStatus("সংরক্ষণ হলো না। ব্রাউজারে জায়গা কম থাকতে পারে, ছোট ফাইল দিয়ে আবার চেষ্টা করুন।");
    }
  }

  return (
    <form className="edit-form" onSubmit={submit}>
      {fields.map((field) => (
        <FieldInput
          key={field.key}
          field={field}
          value={draft[field.key]}
          onChange={(value) => {
            setDraft((current) => ({ ...current, [field.key]: value }));
            setStatus("");
          }}
        />
      ))}
      <div className="form-actions">
        <button type="submit" className="button">{saveLabel}</button>
        {onCancel && <button type="button" className="button quiet" onClick={onCancel}>বাতিল</button>}
        <p role="status">{status}</p>
      </div>
    </form>
  );
}
