# Field Notes

`cinder-sec-webhook-field` is easiest to review by starting with the fixture, not the prose.

The domain cases cover `trust boundary`, `claim drift`, `replay exposure`, and `policy width`. They sit beside the smaller starter fixture so the project has both a compact scoring check and a domain-flavored review check.

`recovery` is the strongest case at 237 on `policy width`. `baseline` is the cautious anchor at 138 on `trust boundary`.

The extra check gives the repository a behavior path that can fail for a domain reason, not only a syntax reason.
