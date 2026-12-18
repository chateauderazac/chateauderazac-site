# Editing the Château de Razac website

The site is plain HTML. There is no build step. Edit the files, push to GitHub, then publish.

## Files

- `index.html` is the English page, served at `/`.
- `fr/index.html` is the French page, served at `/fr/`; `de/index.html` is German, at `/de/`; `nl/index.html` is Dutch, at `/nl/`. Every change to one page needs the matching change on all four.
- `history/index.html` (English, at `/history/`) and `fr/histoire/index.html` (French, at `/fr/histoire/`), `de/geschichte/index.html` (German) and `nl/geschiedenis/index.html` (Dutch) are the history page, written from the archive transcriptions. They reuse the main page's header, footer and styles; German and Dutch visitors are linked to the English page. A new top-level folder must also be added to `FILES` in `deploy-hook.php`.
- `images/` holds the photos (WebP). `fonts/` holds the self-hosted fonts.
- `contact.php` sends the contact and newsletter forms to info@chateauderazac.fr. Do not remove it.
- `robots.txt`, `sitemap.xml`, `llms.txt` and `og.jpg` support search engines and AI tools. Update `llms.txt` and the JSON-LD block in each page when facts change.
- `.cpanel.yml` lists the files that are copied to the live site. A new top-level file or folder must be added to its `cp` line or it will not go live.

## Rules

- Headings use Cormorant Garamond and body text uses Figtree. Do not change the fonts.
- Show the restoration building by building, with real dated photos. Use WebP, about 800 px wide, and add alt text in the language of the page.
- Dating of the château is "thought to be", not certain: square tower 17th century, middle section 16th century, large right-hand part 19th century. The chapel is remains only, and the rebuild is a proposal to the Bâtiments de France that is not approved.
- Keep the English, French, German and Dutch pages in step. A native speaker should proofread new French, German and Dutch text; the German and Dutch were translated by Claude and have not yet been proofread.

## Working with Claude

1. Open Claude Code on the web (claude.ai/code) and connect GitHub.
2. Choose the repository `chateauderazac/chateauderazac-site`.
3. Ask for changes in plain words, for example "change the caption on the hangar photos". Claude edits both languages, checks the page, commits and pushes to the `main` branch.

## Publishing

Publishing is automatic. When a change is pushed to the `main` branch on GitHub, a webhook calls `deploy-hook.php` on the server, which pulls the new files and copies them live within a few seconds. Refresh https://chateauderazac.fr/ to check.

If a change does not appear after a minute:

1. In GitHub, open the repository, then Settings, Webhooks, and look at Recent Deliveries for errors.
2. Or publish by hand: log in to cPanel (https://s915.lon1.mysecurecloudhost.com:2083), open Git Version Control, then Manage, then Pull or Deploy. Press **Update from Remote**, wait a few seconds, then press **Deploy HEAD Commit**.

## Do not touch

DNS, email (DKIM, SPF, DMARC) and cPanel settings are separate from the website files. Ask John before changing them.
