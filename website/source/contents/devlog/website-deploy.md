---
title: How this site deploys
published: 2026-12-11
slug: website-deploy
tags: [dogfood]
template: note
---

One workflow, two jobs. The build job installs dependencies and runs the same console command a contributor would run locally. The deploy job only exists on main: it uploads the generated folder as a Pages artifact and lets GitHub serve it.

Nothing generated is ever committed. The token used by the workflow is read-only everywhere except the deploy job, which receives exactly the two permissions it needs to publish Pages. If a build breaks, the deployed site stays exactly as it was.
