import { sampleData } from "@/content/sample-data";
import type { SiteData, TableName, Tables } from "@/lib/types";
import type { Repository } from "./repository";

// Keeps the visitor's changes in their own browser (IndexedDB). Everyone starts
// from the same sample data and nobody else sees what they change.

const DATABASE = "bndugdm-madrasa-website";
const STORE = "site";
const KEY = "data-v1";
const MAX_FILE_SIZE = 2 * 1024 * 1024;
const MAX_IMAGE_SIDE = 1400;

function open(): Promise<IDBDatabase> {
  return new Promise((resolve, reject) => {
    const request = indexedDB.open(DATABASE, 1);
    request.onupgradeneeded = () => request.result.createObjectStore(STORE);
    request.onsuccess = () => resolve(request.result);
    request.onerror = () => reject(request.error);
  });
}

async function run<T>(mode: IDBTransactionMode, action: (store: IDBObjectStore) => IDBRequest<T>): Promise<T> {
  const database = await open();
  try {
    return await new Promise((resolve, reject) => {
      const transaction = database.transaction(STORE, mode);
      const request = action(transaction.objectStore(STORE));
      transaction.oncomplete = () => resolve(request.result);
      transaction.onabort = () => reject(transaction.error);
      transaction.onerror = () => reject(transaction.error);
    });
  } finally {
    database.close();
  }
}

async function load(): Promise<SiteData> {
  const saved = await run<SiteData | undefined>("readonly", (store) => store.get(KEY));
  return saved ?? structuredClone(sampleData);
}

// Changes wait for each other, so two quick ones can't overwrite one another.
let last: Promise<unknown> = Promise.resolve();
function change(edit: (data: SiteData) => void): Promise<void> {
  const next = last.then(async () => {
    const data = await load();
    edit(data);
    await run("readwrite", (store) => store.put(data, KEY));
  });
  last = next.catch(() => undefined);
  return next;
}

function rowsOf<T extends TableName>(data: SiteData, table: T): Tables[T][] {
  return data[table] as Tables[T][];
}

function readAsUrl(file: Blob): Promise<string> {
  return new Promise((resolve, reject) => {
    const reader = new FileReader();
    reader.onload = () => resolve(reader.result as string);
    reader.onerror = () => reject(reader.error);
    reader.readAsDataURL(file);
  });
}

async function shrinkImage(file: File): Promise<string> {
  const image = await createImageBitmap(file);
  const scale = Math.min(1, MAX_IMAGE_SIDE / Math.max(image.width, image.height));
  const canvas = document.createElement("canvas");
  canvas.width = Math.round(image.width * scale);
  canvas.height = Math.round(image.height * scale);
  const context = canvas.getContext("2d")!;
  context.fillStyle = "#fff";
  context.fillRect(0, 0, canvas.width, canvas.height);
  context.drawImage(image, 0, 0, canvas.width, canvas.height);
  image.close();
  return canvas.toDataURL("image/jpeg", 0.85);
}

export const browserRepository: Repository = {
  load,

  add: (table, row) => change((data) => void rowsOf(data, table).push(row)),

  update: (table, row) =>
    change((data) => {
      const rows = rowsOf(data, table);
      const index = rows.findIndex((item) => item.id === row.id);
      if (index >= 0) rows[index] = row;
    }),

  remove: (table, id) =>
    change((data) => {
      const rows = rowsOf(data, table);
      const index = rows.findIndex((item) => item.id === id);
      if (index >= 0) rows.splice(index, 1);
    }),

  saveSettings: (settings) => change((data) => void (data.settings = settings)),

  async saveFile(file) {
    if (file.type.startsWith("image/")) return { name: file.name, url: await shrinkImage(file) };
    if (file.size > MAX_FILE_SIZE) throw new Error("ফাইলটি ২ মেগাবাইটের চেয়ে বড়।");
    return { name: file.name, url: await readAsUrl(file) };
  },

  async reset() {
    await last;
    await run("readwrite", (store) => store.delete(KEY));
  },
};
