import type { Metadata } from "next";
import { AdminPanel } from "@/components/admin/admin-panel";

export const metadata: Metadata = { title: "অ্যাডমিন" };

export default function AdminPage() {
  return (
    <div className="block">
      <AdminPanel />
    </div>
  );
}
