# GitHub Contribution Tracker

**Your open-source contributions. One click. Zero setup.**

[![Contribution report](https://github.com/ozhantr/github-contribution-tracker/actions/workflows/report.yml/badge.svg)](https://github.com/ozhantr/github-contribution-tracker/actions/workflows/report.yml) [![PHP checks](https://github.com/ozhantr/github-contribution-tracker/actions/workflows/checks.yml/badge.svg)](https://github.com/ozhantr/github-contribution-tracker/actions/workflows/checks.yml) · [View a real report](https://github.com/ozhantr/github-contribution-tracker/actions/runs/50389800647) · [Fork this repository](https://github.com/ozhantr/github-contribution-tracker/fork)

See which repositories you've contributed to and how many of your public pull requests were merged, are still open, or closed without merging.

**Fork → Run → Discover**

Fork once and enable GitHub Actions if prompted. No personal token, local installation, or configuration required.

[![Sample GitHub Actions report showing 84 public pull requests across 48 repositories, with totals by repository](https://github.com/user-attachments/assets/d75485be-25d3-42aa-bd32-a88b75f383f8)](https://github.com/ozhantr/github-contribution-tracker/actions/runs/50387737015)

*Preview from [the first run](https://github.com/ozhantr/github-contribution-tracker/actions/runs/50387737015). Your report uses the account that starts the workflow.*

## Run your report

1. Fork this repository into your GitHub account.
2. Open **Actions** in your fork and enable workflows if prompted.
3. Select **Contribution report** and click **Run workflow** on the default branch. Confirm **Run workflow**.
4. Open the completed run and scroll to the **report** job summary. Select a repository name to see your pull requests there.

The report follows the person who starts the run, including re-runs. To refresh it, start a new run.

## What counts

Each row shows merged, open, and closed unmerged pull requests. Drafts count as open while active. Your own public repositories are included. Commits without a pull request, reviews, issues and private repositories are excluded.

GitHub Search returns at most the newest 1,000 matches per query. A warning appears for partial results. Totals describe only the retrieved pull requests. Newly created PRs may take time to appear in search.

## Privacy and permissions

The workflow uses the temporary GitHub Actions token and requests read-only access to repository contents. The report uses public data and is visible to anyone who can view the workflow run. No token needs to be added to repository secrets.

## Contributing

New to open source? Start with a documentation improvement or a small test. Read the [step-by-step contribution guide](CONTRIBUTING.md) for your first branch, commit and pull request. You can also [report a bug or propose a feature](https://github.com/ozhantr/github-contribution-tracker/issues/new/choose).

## Development

The report runs on PHP 8.5 with the GitHub CLI. It needs no Composer packages. The entry point is `bin/report.php`. The original `php report.php` command still works.

Run `php test.php` for a quick offline smoke test. The separate [PHP checks workflow](.github/workflows/checks.yml) installs PHPUnit 12, PHPStan 2, PHP-CS-Fixer 3 and Rector 2 only for development. With those tools on your PATH, run the following from the repository root.

```sh
phpunit tests && php test.php
phpstan analyse --level=10 --no-progress src bin report.php
php-cs-fixer fix --dry-run --diff --using-cache=no --rules=@PSR12,no_unused_imports .
rector process --config=.github/rector.php --dry-run --no-progress-bar
```

PHPStan checks production code at level 10. The style and upgrade checks only report proposed changes. Dependabot checks GitHub Actions weekly and groups updates into a pull request for review.
