"use client";

import { PageTitle } from "@/components/page-title";
import { useSite } from "@/lib/data/site-provider";
import { asset } from "@/lib/format";

export default function GalleryPage() {
  const photos = useSite().data.gallery.filter((photo) => photo.image);
  return (
    <>
      <PageTitle title="ছবি" />
      <section className="block">
        {photos.length === 0 && <p className="empty">এখনো কোনো ছবি নেই।</p>}
        <div className="gallery">
          {photos.map((photo) => (
            <figure key={photo.id}>
              <a href={asset(photo.image)} target="_blank" rel="noreferrer">
                <img src={asset(photo.image)} alt={photo.title} loading="lazy" />
              </a>
              <figcaption>{photo.title}</figcaption>
            </figure>
          ))}
        </div>
      </section>
    </>
  );
}
