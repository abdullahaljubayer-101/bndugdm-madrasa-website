"use client";

import { useId, useState } from "react";
import { useSite } from "@/lib/data/site-provider";
import { asset } from "@/lib/format";
import type { FileRef } from "@/lib/types";

export interface Field<T> {
  key: keyof T & string;
  label: string;
  type: "text" | "textarea" | "date" | "number" | "tel" | "email" | "url" | "select" | "image" | "file";
  options?: readonly string[];
  required?: boolean;
}

interface Props<T> {
  field: Field<T>;
  value: unknown;
  onChange: (value: unknown) => void;
}

export function FieldInput<T>({ field, value, onChange }: Props<T>) {
  const id = useId();
  const { label, type, options, required } = field;

  if (type === "image" || type === "file") {
    return <Upload id={id} label={label} image={type === "image"} value={value as string | FileRef | null} onChange={onChange} />;
  }

  const common = { id, required, value: String(value ?? "") };
  return (
    <div className="field">
      <label htmlFor={id}>
        {label}
        {!required && type !== "number" && type !== "select" && <span className="optional"> (ঐচ্ছিক)</span>}
      </label>
      {type === "textarea" ? (
        <textarea {...common} rows={5} onChange={(event) => onChange(event.target.value)} />
      ) : type === "select" ? (
        <select {...common} onChange={(event) => onChange(event.target.value)}>
          {options?.map((option) => <option key={option}>{option}</option>)}
        </select>
      ) : (
        <input
          {...common}
          type={type}
          min={type === "number" ? 0 : undefined}
          onChange={(event) => onChange(type === "number" ? Math.max(0, Math.trunc(Number(event.target.value))) : event.target.value)}
        />
      )}
    </div>
  );
}

interface UploadProps {
  id: string;
  label: string;
  image: boolean;
  value: string | FileRef | null;
  onChange: (value: string | FileRef | null) => void;
}

function Upload({ id, label, image, value, onChange }: UploadProps) {
  const { saveFile } = useSite();
  const [problem, setProblem] = useState("");
  const [busy, setBusy] = useState(false);

  async function choose(file: File | undefined) {
    if (!file) return;
    setBusy(true);
    setProblem("");
    try {
      const saved = await saveFile(file);
      onChange(image ? saved.url : saved);
    } catch (error) {
      setProblem(error instanceof Error && /[ঀ-৿]/.test(error.message) ? error.message : "ফাইলটি পড়া গেল না। অন্য একটি ফাইল দিন।");
    } finally {
      setBusy(false);
    }
  }

  return (
    <div className="field">
      <label htmlFor={id}>{label}</label>
      {image && typeof value === "string" && value && <img className="upload-preview" src={asset(value)} alt="" />}
      {!image && value && typeof value !== "string" && <p className="upload-name">{value.name}</p>}
      <input
        id={id}
        type="file"
        accept={image ? "image/png,image/jpeg,image/webp" : ".pdf,.doc,.docx,image/png,image/jpeg"}
        onChange={(event) => choose(event.target.files?.[0])}
      />
      {value && (
        <button type="button" className="text-button" onClick={() => onChange(image ? "" : null)}>
          {image ? "ছবি সরান" : "ফাইল সরান"}
        </button>
      )}
      <p className="field-status" aria-live="polite">{busy ? "পড়া হচ্ছে..." : problem}</p>
    </div>
  );
}
