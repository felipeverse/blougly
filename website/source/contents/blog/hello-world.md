---
title: Hello, ugly world
published: 2026-12-11T09:00:00+00:00
tags: [ssg, dogfood]
template: post
---

This site is the first project built with Blougly, and it is also the demo. The page you are reading is Markdown with front matter. The layout around it is a Blade view. The URL carries a year because the front matter carries a publication date, written here as an ATOM string.

The tool does not know this site is special. The same binary that builds any folder of content builds this one, from the same repository, on every push to main. That is the whole pitch: a small, explicit static site generator that stays out of the way.

Every feature listed on the features page is doing real work somewhere on this site, and the source of the site lives next to the source of the tool. Copy any part of it and you have a working example.
