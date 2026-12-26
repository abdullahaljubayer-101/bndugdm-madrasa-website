"use client";

import { createContext, useContext, useEffect, useMemo, useState, type ReactNode } from "react";
import { sampleData } from "@/content/sample-data";
import type { SiteData } from "@/lib/types";
import { repository } from ".";
import type { Repository } from "./repository";

interface Site extends Omit<Repository, "load"> {
  data: SiteData;
  /** False until the saved data has been read. */
  ready: boolean;
}

const SiteContext = createContext<Site | null>(null);

export function SiteProvider({ children }: { children: ReactNode }) {
  const [data, setData] = useState(sampleData);
  const [ready, setReady] = useState(false);

  useEffect(() => {
    repository
      .load()
      .then(setData)
      .catch(() => undefined) // a private window without storage still shows the sample data
      .finally(() => setReady(true));
  }, []);

  const site = useMemo<Site>(() => {
    const refresh = async () => setData(await repository.load());
    return {
      data,
      ready,
      add: (table, row) => repository.add(table, row).then(refresh),
      update: (table, row) => repository.update(table, row).then(refresh),
      remove: (table, id) => repository.remove(table, id).then(refresh),
      saveSettings: (settings) => repository.saveSettings(settings).then(refresh),
      saveFile: (file) => repository.saveFile(file),
      reset: () => repository.reset().then(refresh),
    };
  }, [data, ready]);

  return <SiteContext value={site}>{children}</SiteContext>;
}

export function useSite(): Site {
  const site = useContext(SiteContext);
  if (!site) throw new Error("useSite needs a SiteProvider above it");
  return site;
}
