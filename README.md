# Advent of Code 2022 Solutions

Standalone Advent of Code 2022 solver scripts in PHP, plus a small set of Python experiments and runner prototypes.

## Overview

This repository is a portfolio-style snapshot of Advent of Code 2022 problem-solving work.
The tracked codebase is centered on day-specific PHP scripts such as `day-4.php`, `day-10.php`, `day-16 part2.php`, `day-22 part2.php`, and `day-25.php`.
Most of those scripts read puzzle input from `inputs/day-*.txt` and print final answers directly to standard output.
The repository also includes Python files, but the main Python runner (`adven.py`) depends on template modules and paths that are not committed here.

## Key Features

- Standalone PHP solver scripts for multiple Advent of Code 2022 challenges, with separate files for Part 1 and Part 2 on several harder days.
- Puzzle-specific parsing and simulation work across multiple problem types, including interval analysis, stack manipulation, ASCII rendering, graph search, map wrapping, dynamic-grid pathfinding, and custom number conversion.
- Console-oriented outputs such as `Parte 1` / `Parte 2` responses and rendered text grids.
- A small amount of exploratory Python work alongside the PHP solutions.

## Tech Stack

- Languages: PHP, Python
- Runtime: PHP CLI, Python 3
- Data format: Plain text puzzle inputs
- Tooling: Git
- Testing: No automated test framework is committed

## Architecture

- `day-*.php`: standalone solver scripts. Many of them read `inputs/day-*.txt` and print the answer immediately.
- `inputs/`: local puzzle input files referenced by many PHP solvers.
- `adven.py`: a Python runner scaffold for Advent of Code 2022 that expects external `src/` and `utils/` modules that are not present in this repository.
- `test.py`, `hoy.php`, `creaCasos.php`: exploratory or helper scripts used for puzzle-specific experiments.

Typical flow:

1. Load a day-specific text input file.
2. Parse the raw text into arrays, coordinates, ranges, stacks, or graph structures.
3. Compute Part 1 and/or Part 2.
4. Print the final answer to the console.

## Getting Started

Prerequisites:

- PHP CLI

This repository does not include a one-command local setup or a centralized application entry point.
The most self-contained workflow is to run an individual PHP solver from the repository root.

Representative commands verified in the current workspace:

```bash
php "day-4.php"
php "day-10.php"
php "day-25.php"
```

Important note:

Many PHP scripts expect local files under `inputs/day-*.txt`, but those text files are ignored by `.gitignore` and are not part of the tracked repository contents.
In a fresh clone, you should expect to recreate or restore those inputs before the scripts will run.

## Configuration

- `adven.py` references the `AOCcookie` environment variable when attempting to download Advent of Code inputs.
- The same Python runner also expects `../../Templates/Python/`, `src/`, and `utils/` modules that are not committed in this repository.

## Testing

No automated test suite, lint configuration, type-checking setup, or build script is committed in the tracked tree.
`test.py` is an exploratory puzzle script rather than a formal test harness.

## CI/CD

No CI/CD configuration is committed in the repository.

## Notes

- This codebase is best understood as a collection of standalone puzzle solutions rather than a packaged application.
- The PHP scripts are the strongest public portfolio artifacts in the repository.
- The Python files provide useful context, but the checked-in Python runner is not reproducible on its own.
