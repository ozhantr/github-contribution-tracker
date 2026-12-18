# GitHub Contribution Tracker

**Your open-source contributions. One click. Zero setup.**

[![Contribution report](https://github.com/ozhantr/github-contribution-tracker/actions/workflows/report.yml/badge.svg)](https://github.com/ozhantr/github-contribution-tracker/actions/workflows/report.yml) · [View a real report](https://github.com/ozhantr/github-contribution-tracker/actions/runs/50387737015) · [Fork this repository](https://github.com/ozhantr/github-contribution-tracker/fork)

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

## Development

Run **php test.php** with PHP 8.1 or later. The tests use fixtures without network access. The workflow runs them before querying GitHub with the preinstalled GitHub CLI.
