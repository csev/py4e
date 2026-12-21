# Repository Guidelines

## Git hooks

The book and sample-code zip files are rebuilt by a local pre-commit hook. Git does not enable hooks on a fresh checkout, and GitHub does not run this hook.

At the start of every Cursor session, verify the hook and install it when it is missing. See `.cursor/rules/git-hooks.mdc`.

```bash
test -x .git/hooks/pre-commit && grep -q 'make-zips.sh' .git/hooks/pre-commit || bash qa/install-git-hooks.sh
```

`bash qa/install-git-hooks.sh` copies `.githooks/pre-commit` into `.git/hooks/pre-commit`. When a commit includes book sources or sample code, that hook runs `book3/make-zips.sh` and stages the new zips into the same commit.

## media-util (shared media tooling)

Lecture media tooling (whisper, `media.yaml` bootstrap, compare scripts, YouTube helpers) lives in a **separate** git repo, not in this tree:

- **Repo:** [csev/media-util](https://github.com/csev/media-util.git) (`media-util`)
- **Usual checkout:** a **peer folder** next to this course root, e.g. `../media-util` when this repo is `py4e` under the same parent (`htdocs/py4e` ↔ `htdocs/media-util`)

Course wiring: `media.env` sets `MEDIA_UTIL` and prepends `$MEDIA_UTIL/bin` to `PATH`. Source `media.env` from the course root before running those tools. Docs and workflow live in `media-util/README.md` and `youtube/README.md`. Course-specific bits that stay in this tree are `media.env`, `lessons.json`, and `youtube/`. `media.yaml` and `whisper/` live in `~/Desktop/teach/py4e-media` (`MEDIA_YAML` and `WHISPER_ROOT` in `media.env`).

After a title or media-file change, source `media.env` and check drift with `compare-lessons.py`. Copy `media.yaml` titles into `lessons.json` with `update-lessons-from-media-yaml.py` (dry-run first, then `--apply`). Catalog vs disk checks use `tv check` from the collection `media.env`.
