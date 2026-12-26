/** A seedling growing out of an open book, with the river below. */
export function Logo({ size = 60 }: { size?: number }) {
  return (
    <svg width={size} height={size} viewBox="0 0 64 64" aria-hidden="true">
      <circle cx="32" cy="32" r="31" fill="#1b6b43" />
      <path d="M32 38V19" stroke="#fff" strokeWidth="2.5" strokeLinecap="round" />
      <path d="M32 27C22 27 18 21 18 13c9 0 14 5 14 14z" fill="#a9dba0" />
      <path d="M32 22c0-8 4-12 12-13 0 8-4 13-12 13z" fill="#fff" />
      <path d="M32 40c-5-4-11-5-17-4v10c6-1 12 0 17 4 5-4 11-5 17-4V36c-6-1-12 0-17 4z" fill="#fff" />
      <path d="M32 40v10" stroke="#1b6b43" strokeWidth="1.8" />
      <path d="M12 54c5-3 8 2 13 0s8-3 13 0 8 2 14 0" fill="none" stroke="#8ed0dc" strokeWidth="2.5" strokeLinecap="round" />
    </svg>
  );
}
