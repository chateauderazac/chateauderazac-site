# Editing the Château de Razac website

The site is plain HTML. There is no build step. Edit the files, push to GitHub, then publish.

## Files

- `index.html` is the English page, served at `/`.
- `fr/index.html` is the French page, served at `/fr/`. Every change to one page needs the matching change on the other.
- `images/` holds the photos (WebP). `fonts/` holds the self-hosted fonts.
- `contact.php` sends the contact and newsletter forms to info@chateauderazac.fr. Do not remove it.
- `robots.txt`, `sitemap.xml`, `llms.txt` and `og.jpg` support search engines and AI tools. Update `llms.txt` and the JSON-LD block in each page when facts change.
- `.cpanel.yml` lists the files that are copied to the live site. A new top-level file or folder must be added to its `cp` line or it will not go live.

## Rules

- Headings use Cormorant Garamond and body text uses Figtree. Do not change the fonts.
- Show the restoration building by building, with real dated photos. Use WebP, about 800 px wide, and add alt text in the language of the page.
- Dating of the château is "thought to be", not certain: square tower 17th century, middle section 16th century, large right-hand part 18th century. The chapel is remains only, and the rebuild is a proposal to the Bâtiments de France that is not approved.
- Keep the English and French pages in step and the French natural. A French speaker should proofread new French text.

## Working with Claude

1. Open Claude Code on the web (claude.ai/code) and connect GitHub.
2. Choose the repository `chateauderazac/chateauderazac-site`.
3. Ask for changes in plain words, for example "change the caption on the hangar photos". Claude edits both languages, checks the page, commits and pushes to the `main` branch.

## Publishing

Pushing to GitHub does not by itself update the live site, unless automatic publishing has been set up (ask John). To publish by hand:

1. Log in to cPanel (https://s915.lon1.mysecurecloudhost.com:2083), then Git Version Control, then Manage next to `chateauderazac-site`.
2. Open the Pull or Deploy tab.
3. Press **Update from Remote**, wait a few seconds, then press **Deploy HEAD Commit**.
4. Open https://chateauderazac.fr/ and https://chateauderazac.fr/fr/ and press refresh to check the change.

## Do not touch

DNS, email (DKIM, SPF, DMARC) and cPanel settings are separate from the website files. Ask John before changing them.
