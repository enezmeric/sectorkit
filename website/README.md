# Project website

The pages at <https://enezmeric.github.io/sectorkit/>: an introduction, one page per sector pack, and a clickable copy of every pack with its admin panel.

```bash
php website/build.php /tmp/site http://localhost:8080   # build into an empty folder
php -S localhost:8080 -t /tmp/site                      # look at it
sh website/publish.sh                                   # build and push to the gh-pages branch (maintainers)
```

- `content.php`: all text, in English and Turkish. A pack listed under `packs` gets a page, a demo and a shop in the street.
- `pages/`: templates. `assets/`: style and pictures.
- `demo.php`: saves a pack as plain files, using a temporary database. Demo pages are kept out of search engines, and their forms send nothing.

The dates in the demos are from the day of the build, so publish again now and then.
