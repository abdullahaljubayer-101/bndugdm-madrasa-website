import type { NextConfig } from "next";

// GitHub Pages serves the site from a folder, so the workflow sets BASE_PATH.
// On Vercel, leave BASE_PATH empty and remove `output` to get a normal server.
const basePath = process.env.BASE_PATH ?? "";

const config: NextConfig = {
  output: "export",
  trailingSlash: true,
  agentRules: false,
  experimental: { agentUpgrade: false },
  basePath,
  env: { NEXT_PUBLIC_BASE_PATH: basePath },
};

export default config;
