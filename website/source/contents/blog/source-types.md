---
title: The six source kinds
published: 2026-12-10
tags: [ssg]
template: post
---

A Blougly source directory has six kinds of things, and each has exactly one job.

- `contents/` holds Markdown with front matter. Each file becomes a page.
- `site/` holds Blade files. Each file becomes a page, rendered as-is with the full context.
- `views/` holds the Blade layouts those pages use.
- `data/` holds JSON files. They are published verbatim and handed to every template.
- `assets/` holds anything else. Files are copied byte for byte.
- `config.json` is the site identity, exposed to every template.

A directory can be missing without breaking anything: a site with no data, no contents and no assets just builds a smaller site. Wrong extensions throw instead of guessing: a `.txt` inside `contents/` is an error carrying the file name, not a warning buried in a log.
