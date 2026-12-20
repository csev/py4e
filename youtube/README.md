# PY4E YouTube playlist data

Course-specific YouTube metadata for PY4E. Shared tooling and the full workflow
live in [`media-util`](../../media-util/README.md)
(`/Users/csev/htdocs/media-util`).

Lecture binaries, `media.yaml`, and whisper output live in
`~/Desktop/teach/py4e-media` (`MEDIA_ROOT` / `MEDIA_YAML` / `WHISPER_ROOT` in
`media.env`). Layout and naming for that tree are in its `README.md`.

## Files here

- `youtube-playlist.jsonl` — playlist dump used when building `media.yaml`
- `youtube-oauth-token.json` — cached OAuth token after first consent

OAuth client secret (Desktop app JSON) lives outside the course tree:

```text
~/.ssh/youtube_client_secret.json
```

(or set `YOUTUBE_CLIENT_SECRETS`). Smoke-test with `test-youtube-oauth.py`.

Course env (repo root): `../media.env`

## Keeping things up to date

After a media file, `media.yaml` title, or `lessons.json` edit:

```bash
source /Users/csev/htdocs/py4e/media.env
cd /Users/csev/htdocs/py4e

compare-media-root.py                 # MEDIA_ROOT ↔ media.yaml
compare-lessons.py                    # lessons.json ↔ media.yaml
update-lessons-from-media-yaml.py --dry-run
# update-lessons-from-media-yaml.py   # copy media.yaml titles into lessons.json
```

If a `media.yaml` title changed, the last command copies it onto matching
`lessons.json` entries (those with a `media` path). Review wording stays in
`lessons.json`. Refresh disk metadata in `media.yaml` with
`update-media-meta-from-fs.py` when files on disk change.

## Workflow (summary)

```bash
source /Users/csev/htdocs/py4e/media.env
cd /Users/csev/htdocs/py4e

# 1. Download existing YouTube playlist
dump-youtube-playlist.sh

# 2. Align lessons.json <-> MEDIA_ROOT
compare-lessons-root.py

# 3. Remove orphan whisper artifacts
compare-whisper-root.py --remove

# 4. Transcribe missing media (all of MEDIA_ROOT, or only lessons.json)
whisper-media.sh
# whisper-lessons

# 5. Generate titles/tags/descriptions (Ollama must be running)
whisper-desc

# 6. Build media.yaml (course titles: PY nn.mm …)
bootstrap-media-yaml.py

# 7. Sync titles into lessons.json (Review: stays lessons-only)
update-lessons-from-media-yaml.py

# 8. Push titles / descriptions / tags to YouTube (optional; OAuth required)
test-youtube-oauth.py                # once, if needed
update-youtube-from-media-yaml.py    # dry-run
# update-youtube-from-media-yaml.py --apply
```

See the media-util [INSTALL.md](../../media-util/INSTALL.md) and
[README.md](../../media-util/README.md) for install notes and the full workflow.
