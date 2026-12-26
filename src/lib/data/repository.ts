import type { FileRef, Settings, SiteData, TableName, Tables } from "@/lib/types";

/**
 * Everything the site needs from its storage. Pages never talk to the storage
 * directly, so a database only has to provide these functions.
 */
export interface Repository {
  load(): Promise<SiteData>;
  add<T extends TableName>(table: T, row: Tables[T]): Promise<void>;
  update<T extends TableName>(table: T, row: Tables[T]): Promise<void>;
  remove(table: TableName, id: string): Promise<void>;
  saveSettings(settings: Settings): Promise<void>;
  saveFile(file: File): Promise<FileRef>;
  reset(): Promise<void>;
}
