# Cinder Sec Webhook Field Walkthrough

The fixture is intentionally compact, so the review starts with the cases that pull farthest apart.

| Case | Focus | Score | Lane |
| --- | --- | ---: | --- |
| baseline | trust boundary | 138 | watch |
| stress | claim drift | 203 | ship |
| edge | replay exposure | 138 | watch |
| recovery | policy width | 237 | ship |
| stale | trust boundary | 163 | ship |

Start with `recovery` and `baseline`. They create the widest contrast in this repository's fixture set, which makes them better review anchors than the middle cases.

If `baseline` becomes less cautious without a clear reason, I would inspect the drag input first.
