# Contributing to GitHub Contribution Tracker

First pull request? A clearer example, a reproducible bug report, or a test for a missed edge case is welcome. You can edit documentation directly on GitHub without installing PHP.

## Pick a task

- [Browse issues](https://github.com/ozhantr/github-contribution-tracker/issues) and search open pull requests for similar work. Comment on an issue if you plan to tackle it.
- For a larger feature, open a proposal first. Describe the user problem and show a small example of the expected report.
- Keep the report runnable without a personal token, external server or runtime Composer packages. Only public PRs belong in the report.

## Open a pull request

1. Fork the repository. Clone your fork, replacing YOUR-USERNAME below with your GitHub login.

~~~sh
git clone https://github.com/YOUR-USERNAME/github-contribution-tracker.git
cd github-contribution-tracker
git switch -c fix/empty-report
~~~

2. Make one focused change. For a bug fix, add a regression test with invented data. Run **php test.php** with PHP 8.5 for a quick offline check. The [README](README.md#development) lists the full checks. No token is needed for tests.
3. Review the diff, stage only your changes, then commit and push. Adapt this example to the files you changed.

~~~sh
git diff
git add src/MarkdownRenderer.php tests/ReportTest.php
git diff --cached
git commit -m "fix(report): handle an empty result set"
git push -u origin fix/empty-report
~~~

4. Choose **Compare & pull request** on GitHub. Target **ozhantr/github-contribution-tracker** on **main**. Explain the problem, your change and how you checked it. Link an issue with `Closes #123` only if the PR fixes it.
5. Check the Actions results. Push fixes to the same branch and reply to review comments. If the branch falls behind, use **Update branch**. A maintainer may need to approve CI for a first-time contributor.

## Titles and commits

Use **type(scope): short description**. The scope is optional. Write the subject in English, start with a verb and omit the final period. Examples:

- `feat(report): show totals by year`
- `fix: count each pull request once`
- `docs: clarify the fork instructions`
- `test(client): cover incomplete search results`

Allowed types are **feat, fix, perf, docs, test, refactor, style, build, ci, chore, revert**. Add **!** before the colon for a breaking change and explain how to migrate in the PR body.

We check the PR title and squash the branch into one commit. Use the same convention for individual commits when practical. No need to rewrite your history just to tidy up commit messages.

## Safe examples

Never include access tokens, private repository names, or unredacted logs in an issue, test or screenshot. For sensitive issues, use private vulnerability reporting under Security if available. Do not post exploit details publicly.
