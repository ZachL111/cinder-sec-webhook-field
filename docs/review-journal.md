# Review Journal

The review surface for `cinder-sec-webhook-field` is deliberately narrow: one fixture, one scoring rule, and one local check.

The local checks classify each case as `ship`, `watch`, or `hold`. That gives the project a small review vocabulary that matches its security tooling focus without claiming live deployment or external usage.

## Cases

- `baseline`: `trust boundary`, score 138, lane `watch`
- `stress`: `claim drift`, score 203, lane `ship`
- `edge`: `replay exposure`, score 138, lane `watch`
- `recovery`: `policy width`, score 237, lane `ship`
- `stale`: `trust boundary`, score 163, lane `ship`

## Note

The useful failure mode here is a wrong decision on a named case, not a vague style disagreement.
