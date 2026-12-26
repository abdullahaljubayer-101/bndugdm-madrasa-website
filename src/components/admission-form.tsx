"use client";

import { useState, type FormEvent } from "react";
import { useSite } from "@/lib/data/site-provider";
import { today } from "@/lib/format";

const TEXT_FIELDS = [
  { name: "name", label: "শিক্ষার্থীর নাম" },
  { name: "father", label: "পিতার নাম" },
  { name: "mother", label: "মাতার নাম" },
  { name: "address", label: "ঠিকানা" },
] as const;

export function AdmissionForm() {
  const { data, add } = useSite();
  const [status, setStatus] = useState<"idle" | "sending" | "sent" | "failed">("idle");

  async function submit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault();
    const form = event.currentTarget;
    const values = new FormData(form);
    const read = (name: string) => String(values.get(name) ?? "").trim();
    setStatus("sending");
    try {
      await add("applications", {
        id: crypto.randomUUID(),
        date: today(),
        className: read("className"),
        name: read("name"),
        father: read("father"),
        mother: read("mother"),
        address: read("address"),
        phone: read("phone"),
      });
      form.reset();
      setStatus("sent");
    } catch {
      setStatus("failed");
    }
  }

  return (
    <form className="admission-form" onSubmit={submit}>
      <p className="form-note">এটি ডেমো ফরম। আবেদন মাদ্রাসায় যাবে না, শুধু আপনার এই ব্রাউজারে থাকবে।</p>
      <div className="field">
        <label htmlFor="className">যে শ্রেণিতে ভর্তি হতে চান</label>
        <select id="className" name="className" required>
          {data.classes.map((item) => <option key={item.id}>{item.name}</option>)}
        </select>
      </div>
      {TEXT_FIELDS.map(({ name, label }) => (
        <div className="field" key={name}>
          <label htmlFor={name}>{label}</label>
          <input id={name} name={name} required maxLength={200} pattern=".*\S.*" title="ঘরটি পূরণ করুন" />
        </div>
      ))}
      <div className="field">
        <label htmlFor="phone">অভিভাবকের মোবাইল</label>
        <input
          id="phone"
          name="phone"
          type="tel"
          required
          placeholder="01XXXXXXXXX"
          pattern="[0-9০-৯+ \-]{11,16}"
          title="১১ অঙ্কের মোবাইল নম্বর দিন"
        />
      </div>
      <button className="button" disabled={status === "sending"}>আবেদন জমা দিন</button>
      <p role="status">
        {status === "sent" && "আবেদন জমা হয়েছে। অ্যাডমিন ডেমোর “ভর্তির আবেদন” অংশে দেখা যাবে।"}
        {status === "failed" && "আবেদন জমা হলো না। আবার চেষ্টা করুন।"}
      </p>
    </form>
  );
}
