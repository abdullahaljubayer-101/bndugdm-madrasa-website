import { PASS_RATES } from "@/content/facts";
import { bangla } from "@/lib/format";

export function PassRates() {
  return (
    <ul className="class-bars pass-rates">
      {PASS_RATES.map(({ year, rate, gpa5 }) => (
        <li key={year}>
          <span>{bangla(year)}</span>
          <i style={{ width: `${rate}%` }} />
          <b>
            {bangla(rate)}%
            {gpa5 && <small> জিপিএ-৫: {bangla(gpa5)}</small>}
          </b>
        </li>
      ))}
    </ul>
  );
}
