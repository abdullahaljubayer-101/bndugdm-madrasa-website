import { browserRepository } from "./browser-repository";
import type { Repository } from "./repository";

// To use Supabase, write a supabase-repository.ts with the same functions and
// change this one line. The tables are ready in supabase/schema.sql.
export const repository: Repository = browserRepository;
