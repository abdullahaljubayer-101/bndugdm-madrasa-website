# 🌱 BNDUGDM Madrasa Website

A website for Bhairab Nagar Darul Ulum Girls’ Dakhil Madrasha (ভৈরব নগর দারুল উলুম বালিকা দাখিল মাদ্রাসা), a girls’ madrasa in Bhairabnagar, Shyamnagar, Satkhira. It has everything a madrasa needs to tell people: notices, events, teachers, class routines, results and admission.

**🔗 Live demo: https://abdullahaljubayer-101.github.io/bndugdm-madrasa-website/**

![Home page](screenshots/home.png)

> I first built this site for a client in PHP and rebuilt it in Next.js. The client is not using it right now, so the names, messages, phone numbers and notices are made up. The facts about the madrasa (founding year, student numbers, results) come from public education websites.

## ✨ What you can do

- 📌 **Read notices and events**, and download the attached files
- 📝 **Apply for admission** online, or download the form
- 📚 **Get the routine and result** of a class
- 🏞️ **A drawn river village** on the home page, made with plain SVG
- 🗺️ **Land map** where the field, pond, garden, playground and building are as big as their share of the 133 decimals
- 🛠️ **Try the admin panel** with one click, no password: add a notice, change a teacher, upload a photo
- 📱 Works on phones, and the whole site is in Bangla

The demo has no database. Whatever you change stays in your own browser, and one button brings the sample data back.

| Land map | Admin panel | Phone |
| --- | --- | --- |
| ![Land map](screenshots/more.png) | ![Admin panel](screenshots/admin.png) | <img src="screenshots/phone.png" alt="Phone view" width="220"> |

## 🚀 Run it on your computer

You need [Node.js](https://nodejs.org) 22 or newer.

```bash
npm install
npm run dev
```

Then open http://localhost:3000

## 📁 Where things are

| Place | What is there |
| --- | --- |
| `src/app/` | One folder for each page |
| `src/components/` | The side menu, notice board, village drawing, land map and other parts of the pages |
| `src/components/admin/` | The admin panel |
| `src/content/` | Sample data, real facts, roles and the menu |
| `src/lib/data/` | Loading and saving. This is the only part that knows where the data lives |
| `supabase/schema.sql` | Database tables for later |

## 🔌 Adding a real database later

Pages only use the seven functions in `src/lib/data/repository.ts`, so the pages don't have to change:

1. Create a [Supabase](https://supabase.com) project and run `supabase/schema.sql` in its SQL editor. Only admins can change things, and only admins can read admission applications.
2. Create a public storage bucket for photos and files.
3. Write `src/lib/data/supabase-repository.ts` with the same seven functions, and change the one line in `src/lib/data/index.ts`.
4. Put a Supabase sign-in in front of `src/components/admin/admin-panel.tsx`, and add the admin's user id to the `admins` table.
5. Remove `output: "export"` from `next.config.ts` and host it on Vercel.

## 🧰 Built with

Next.js, React, TypeScript and plain CSS. GitHub Actions publishes it to GitHub Pages on every push.

I built a second madrasa website with a completely different look: [KAMFM Madrasa Website](https://github.com/abdullahaljubayer-101/kamfm-madrasa-website).

## 📄 License

The code is under the [MIT License](LICENSE). The photos belong to their owners, and their names and licenses are at the bottom of the website. The madrasa building pictures are drawn, they do not show the real building.

---

Made by **Abdullah Al Jubayer** · [GitHub](https://github.com/abdullahaljubayer-101) · [Portfolio](https://abdullahaljubayer.com)
