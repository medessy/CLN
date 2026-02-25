# CLAUDE.md

This file provides guidance for AI assistants (Claude and others) working in this repository.

---

## Repository Overview

**Name**: CLN
**Owner**: medessy
**Status**: Newly initialized — no source code has been added yet.

This repository was initialized on 2026-02-22. As of 2026-02-25, it contains only a placeholder `.gitkeep` file. This CLAUDE.md will be updated as the project evolves.

---

## Git Workflow

### Branch Naming

- Feature branches for Claude Code sessions follow the pattern:
  `claude/<task-slug>-<session-id>`
  Example: `claude/claude-md-mm2cl0z769ekc2rs-QjHUH`
- General feature branches: `feature/<description>`
- Bug fixes: `fix/<description>`
- All AI-driven development must happen on a designated branch — never directly on `master`.

### Commit Practices

- Write clear, imperative commit messages (e.g., "Add authentication module", not "Added auth").
- Keep commits focused and atomic — one logical change per commit.
- Include a brief body if the change is non-obvious.

### Push Procedure

```bash
git push -u origin <branch-name>
```

- Never force-push to `master`.
- Retry push up to 4 times with exponential backoff (2s, 4s, 8s, 16s) on network errors.

---

## Development Conventions (to be updated as project grows)

> These sections will be populated once the technology stack is chosen and source code is added.

### Project Structure

*(To be defined when source code is added.)*

### Language & Framework

*(To be defined.)*

### Code Style

- Follow language-specific idioms and the style guide for whichever stack is adopted.
- Prefer readability over cleverness.
- Avoid over-engineering — implement the minimum needed for the current task.

### Testing

- Write tests for all non-trivial logic.
- Tests should live alongside or near the code they cover.
- Confirm tests pass before committing.

### Environment & Configuration

- Use `.env` for local secrets; never commit `.env` to version control.
- Provide `.env.example` with all required keys (no real values).
- Document any required environment variables here as they are introduced.

---

## AI Assistant Guidelines

### Scope of Changes

- Only modify files directly relevant to the requested task.
- Do not add unrequested features, refactors, or commentary to unchanged code.
- Prefer editing existing files over creating new ones.

### Security

- Never commit secrets, credentials, or tokens.
- Do not introduce SQL injection, XSS, command injection, or other OWASP Top 10 vulnerabilities.
- Validate input at system boundaries; trust internal framework guarantees elsewhere.

### Reversibility

- Prefer reversible operations. Confirm with the user before destructive actions (deleting files, force-pushing, dropping data).
- Do not bypass git hooks (`--no-verify`) unless explicitly instructed.

### Communication

- Keep responses concise and direct.
- Reference specific file paths and line numbers when discussing code (e.g., `src/auth.ts:42`).
- No emojis unless the user requests them.

---

## Updating This File

Whenever significant changes are made to the project — new stack decisions, directory structure, CI/CD setup, test infrastructure, or coding conventions — update this file to reflect the current state of the repository.
