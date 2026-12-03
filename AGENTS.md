# AGENTS.md

Instructions for AI coding assistants working on this repository.

## Project
Multilingual personal website in plain HTML, CSS and vanilla JavaScript. Hosted on InfinityFree (PHP only).

## Conventions
- Do not add React, Vite, npm packages or any build step.
- All visible text must be stored in lang/kk.json, ru.json, en.json and tr.json. Use data-i18n keys in HTML.
- Every new key must exist in all four language files.
- Keep semantic HTML: header, nav, main, footer, one h1 per page.
- Every image needs an alt text (also translated).
- Use lowercase file names with hyphens, no spaces.

## Content rules
- Use only real information provided by the owner.
- Do not invent achievements, phone numbers, emails or addresses.
- Never commit videos, passwords, API keys or private/ files.

## Acceptance criteria
- All pages open without console errors.
- The language switcher works in all four languages.
- The mobile menu works on a narrow screen.
- Keyboard navigation works (skip link, visible focus).
- The site works without any server-side build.

## Workflow
Small commits with clear messages. Review every AI-generated change before committing.