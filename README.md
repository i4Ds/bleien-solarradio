# Bleien solar radio archive site

This repository holds the public front page of the FHNW Bleien solar-radio
archive and the quicklook browser that sits beside the FITS files.

Live site: https://soleil.i4ds.ch/solarradio/

The FITS tree, the quicklook images, and the other archive directories are
not stored here. They remain on the archive server.

## Contents

- `index.html`: the front page published on 21 December 2026, with the Facebook link and the 2009 pasture photograph added on 22 December 2026
- `FHNW_HSI-en.png`: the English School of Computer Science logo used on that page
- `index-previous.html`: the front page that was public until 21 December 2026
- `callistoQuicklooks/`: the quicklook browser, copied from the live server
  before any later change. The PHP files are the 2011 application by
  Michael Haspra, with later edits by Christian Monstein.

## What this repository is for

The first commit keeps the pages and the original PHP together, so later
changes can be compared with the code that was running on the server.

The repository now also contains a prepared hardening of the quicklook PHP.
That change is not yet installed on the archive server. The original PHP
remains in the first commit.
