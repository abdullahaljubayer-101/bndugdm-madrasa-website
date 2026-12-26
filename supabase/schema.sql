-- Tables for the day this site gets a real database.
-- Run it in the Supabase SQL editor. The columns match src/lib/types.ts,
-- so class_name here is className there.

create table announcements (
  id uuid primary key default gen_random_uuid(),
  date date not null default current_date,
  text text not null
);

create table notices (
  id uuid primary key default gen_random_uuid(),
  date date not null default current_date,
  title text not null,
  text text not null default '',
  file jsonb -- { "name": "...", "url": "..." }
);

create table events (
  id uuid primary key default gen_random_uuid(),
  date date not null default current_date,
  title text not null,
  text text not null default '',
  file jsonb
);

create table people (
  id uuid primary key default gen_random_uuid(),
  "group" text not null check ("group" in ('teacher', 'committee', 'staff')),
  name text not null,
  role text not null,
  phone text not null default '',
  email text not null default '',
  photo text not null default ''
);

create table classes (
  id uuid primary key default gen_random_uuid(),
  position int not null unique, -- the order on the site
  name text not null,
  level text not null,
  boys int not null default 0 check (boys >= 0),
  girls int not null default 0 check (girls >= 0),
  routine jsonb,
  result jsonb
);

create table gallery (
  id uuid primary key default gen_random_uuid(),
  created_at timestamptz not null default now(),
  title text not null,
  image text not null
);

create table applications (
  id uuid primary key default gen_random_uuid(),
  date date not null default current_date,
  class_name text not null,
  name text not null check (length(name) <= 200),
  father text not null check (length(father) <= 200),
  mother text not null check (length(mother) <= 200),
  address text not null check (length(address) <= 200),
  phone text not null check (length(phone) <= 20)
);

-- One row that holds the Settings object.
create table settings (
  id boolean primary key default true check (id),
  data jsonb not null
);

-- The people who may use the admin panel. Add a row for each one by hand.
create table admins (
  user_id uuid primary key references auth.users (id) on delete cascade
);

create function is_admin() returns boolean
language sql stable security definer set search_path = ''
as $$ select exists (select 1 from public.admins where user_id = (select auth.uid())) $$;

-- Everyone can read the public tables, only admins can change them.
do $$
declare
  t text;
begin
  foreach t in array array['announcements', 'notices', 'events', 'people', 'classes', 'gallery', 'settings'] loop
    execute format('alter table %I enable row level security', t);
    execute format('create policy "Everyone reads" on %I for select using (true)', t);
    execute format('create policy "Admins add" on %I for insert to authenticated with check ((select is_admin()))', t);
    execute format('create policy "Admins change" on %I for update to authenticated using ((select is_admin())) with check ((select is_admin()))', t);
    execute format('create policy "Admins delete" on %I for delete to authenticated using ((select is_admin()))', t);
  end loop;
end $$;

-- Anyone can apply, but only admins can see the applications.
alter table applications enable row level security;
create policy "Everyone applies" on applications for insert with check (true);
create policy "Admins read" on applications for select to authenticated using ((select is_admin()));
create policy "Admins delete" on applications for delete to authenticated using ((select is_admin()));

-- No policies here, so nobody can change the admin list from the website.
alter table admins enable row level security;
