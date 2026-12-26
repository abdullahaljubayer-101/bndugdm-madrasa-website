interface Props {
  title: string;
  children?: React.ReactNode;
}

export function PageTitle({ title, children }: Props) {
  return (
    <header className="page-title">
      <h1>{title}</h1>
      {children && <p>{children}</p>}
      <svg viewBox="0 0 1200 60" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 34q150-34 300 0t300 0 300 0 300 0v26H0z" />
      </svg>
    </header>
  );
}
