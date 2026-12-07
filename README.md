# Web Penetration: File Inclusion and File Upload
> Author: 0xhonque

Table of content:

| Name | Topic | Difficulty |
| :----: | :-----------: | :----------: |
| northgate noticeboard | local file inclusion | Easy |
| last train before midnight | local file inclusion | Easy |
| december album | metadata exposure | Easy |
| santa scrapbook | upload, file name validation | Easy |
| fir and fable notice | upload, overwriting a trusted file | Medium |
| midnight wish desk | upload and inclusion chaining | Medium |
| holly picture house | local file inclusion, source disclosure | Medium |
| snow globe studio | upload, weak content check, execution | Hard |

Every challenge is a small PHP application with its own `source`, `poc`, and
`README.md` holding the flag. The stories are set in the winter season and
never name the vulnerability. All of them are for an isolated lab.

Play order is the table order: start with the noticeboard and finish with the
studio.

## Running a challenge

```
cd northgate-noticeboard/source
docker compose up --build
```

The app listens on `http://127.0.0.1:1000`. Every challenge uses the same port,
so run one at a time, or edit the published port in `compose.yml`.

Without compose:

```
docker build -t noticeboard .
docker run --rm -p 1000:1000 noticeboard
```

Nothing here runs as root, and no challenge touches the host filesystem.

## Layout

```
<challenge>/
  README.md      description, difficulty, flag
  source/        Dockerfile, compose.yml, public web root, private files, flag.txt
  poc/           writeup and screenshots
```
