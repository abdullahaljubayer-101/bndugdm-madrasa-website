// The drawing at the top of the home page: the madrasa between its pond, field
// and the river. Everything is plain SVG, so it stays sharp and loads fast.

function Palm({ x, y, size = 1, lean = 6 }: { x: number; y: number; size?: number; lean?: number }) {
  const leaves = [-165, -140, -112, -86, -60, -34, -10, 14, 194];
  return (
    <g transform={`translate(${x} ${y}) scale(${size})`}>
      <path d={`M-5 0Q${lean - 6} -60 ${lean - 3} -122H${lean + 3}Q${lean + 4} -60 6 0z`} fill="#7a5a3c" />
      {leaves.map((angle, index) => (
        <path
          key={angle}
          d="M0 0Q26 -17 62 4Q34 -2 0 5z"
          fill={index % 2 ? "#2f8a4f" : "#1f6f40"}
          transform={`translate(${lean} -122) rotate(${angle})`}
        />
      ))}
    </g>
  );
}

function Tree({ x, y, size = 1, color = "#3b9257" }: { x: number; y: number; size?: number; color?: string }) {
  return (
    <g transform={`translate(${x} ${y}) scale(${size})`}>
      <rect x="-4" y="-34" width="8" height="34" fill="#7a5a3c" />
      <path d="M-34 -42c-10-18 2-36 18-36 4-20 34-22 40-2 18 0 24 22 10 36-14 16-56 16-68 2z" fill={color} />
    </g>
  );
}

function School() {
  const rooms = [0, 1, 2, 3, 4, 5, 6];
  return (
    <g transform="translate(690 262)">
      <rect y="0" width="392" height="132" fill="#fdfdf8" />
      <path d="M-14 0L10 -34H382L406 0z" fill="#d6455d" />
      <path d="M-14 0H406V7H-14z" fill="#b93249" />
      <rect y="66" width="392" height="7" fill="#cfe3d2" />
      {rooms.map((room) =>
        [14, 80].map((top) => (
          <path
            key={`${room}-${top}`}
            d={`M${room * 55 + 13} ${top + 52}V${top + 20}q0-17 18-17t18 17V${top + 52}z`}
            fill={room === 3 && top === 80 ? "#1b6b43" : "#a7cfd8"}
          />
        )),
      )}
      <path d="M-8 132H400V140H-8z" fill="#c9bfa6" />
      <path d="M432 140V-30" stroke="#8a8f8a" strokeWidth="4" />
      <rect x="434" y="-30" width="50" height="30" fill="#006a4e" />
      <circle cx="456" cy="-15" r="9" fill="#f42a41" />
    </g>
  );
}

export function VillageScene() {
  const rows = [0, 1, 2, 3, 4, 5];
  return (
    <svg className="scene" viewBox="0 -190 1440 830" preserveAspectRatio="xMaxYMax slice" aria-hidden="true">
      <rect y="-190" width="1440" height="830" fill="#cdeaf1" />
      <g className="sky" fill="#fff">
        <circle cx="1300" cy="-70" r="46" fill="#fff6c9" />
        <path d="M1080 40h130a20 20 0 0 0-14-34 34 34 0 0 0-62-8 26 26 0 0 0-54 42z" />
        <path d="M1290 120h96a15 15 0 0 0-11-25 25 25 0 0 0-46-6 19 19 0 0 0-39 31z" />
      </g>

      <path d="M0 318c60-26 90-8 140-20s90-24 150-6 110-10 170-4 120-22 190-8 150-10 230 2 170-14 250 0 200-14 310 4v120H0z" fill="#8cc79a" />
      <path d="M0 372q360-40 720-14t720-10v292H0z" fill="#a9d68f" />

      <Tree x={618} y={372} size={1.25} />
      <Tree x={1210} y={380} size={1.35} color="#2f8a4f" />
      <Tree x={1300} y={376} size={1} />
      <Palm x={560} y={384} size={1.05} />
      <Palm x={1375} y={392} size={1.2} lean={-10} />
      <School />
      <Palm x={655} y={416} size={0.95} lean={-8} />

      <path d="M878 402c-6 44-60 62-96 96h80c22-34 58-58 60-96z" fill="#e6d3a8" />

      <g transform="translate(980 424)">
        <path d="M0 72L70 0H440V72z" fill="#d9e58a" />
        {rows.map((row) => (
          <path key={row} d={`M${64 - row * 12} ${8 + row * 12}H440`} stroke="#6fae4e" strokeWidth="5" strokeDasharray="4 9" />
        ))}
      </g>

      <g transform="translate(430 456)">
        <ellipse rx="196" ry="46" fill="#e6d3a8" />
        <ellipse rx="180" ry="38" fill="#74bccb" />
        <path d="M-110 6h52M-20 -12h70M40 14h64" stroke="#c4e6ec" strokeWidth="4" strokeLinecap="round" />
        <g fill="#3b9257">
          <ellipse cx="-60" cy="-14" rx="15" ry="5" />
          <ellipse cx="-32" cy="-20" rx="11" ry="4" />
          <ellipse cx="112" cy="-8" rx="14" ry="5" />
        </g>
        <circle cx="-58" cy="-19" r="4" fill="#d6455d" />
      </g>
      <Tree x={210} y={470} size={1.5} color="#2f8a4f" />
      <Palm x={110} y={492} size={1.5} />

      <path d="M0 520q240-36 480-10t480-6 480-8v144H0z" fill="#3f9fb4" />
      <path d="M0 520q240-36 480-10t480-6 480-8v10q-240-4-480 8t-480 6-480 10z" fill="#e6d3a8" />
      <g stroke="#8fd0dd" strokeWidth="4" strokeLinecap="round">
        <path d="M90 578h110M330 604h80M560 566h130M1010 600h140M1230 560h90M760 616h70" />
      </g>
      <g className="boat">
        <path d="M820 566q80 26 170-4-14 36-84 38-66 0-86-34z" fill="#5b3f2a" />
        <path d="M862 574q4-34 40-36t44 32q-42 12-84 4z" fill="#d8a24a" />
        <path d="M878 575q2-28 24-36M902 577q2-22 0-39M926 574q-4-26-24-36" stroke="#a87628" strokeWidth="3" fill="none" />
      </g>
    </svg>
  );
}
