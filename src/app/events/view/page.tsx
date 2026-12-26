import type { Metadata } from "next";
import { Suspense } from "react";
import { PostView } from "@/components/post-view";

export const metadata: Metadata = { title: "অনুষ্ঠান" };

// The id is in the address (?id=) and not in the path, so items added from the
// admin panel open too, even though the site is exported as plain files.
export default function EventsViewPage() {
  return (
    <Suspense>
      <PostView table="events" backLabel="সব অনুষ্ঠান" />
    </Suspense>
  );
}
