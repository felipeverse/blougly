---
title: Front matter, three date formats
published: 1796817600
slug: dates-in-front-matter
tags: [php]
template: post
---

Blougly accepts three formats for the `published` key: a unix timestamp, a plain `Y-m-d` date, and an ATOM string. This post uses the timestamp one, so the front matter of this very file contains a number where the other posts contain dates. The build treats all three the same way.

The `slug` key is also doing work here. Without it, the URL of this post would be derived from the title, exactly like the other posts. With it, the URL is shorter. Both behaviors are visible on this site, one post apart, and both come from the same front matter with no configuration anywhere.
