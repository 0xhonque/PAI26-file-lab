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

## Keeping the lab private

These applications are intentionally exploitable, including code execution.
Use a disposable VPS or VM with no other data, and keep the ports on loopback
or a private VPN. Do not open 8101-8108 on the public internet.

To reach the lab from your own machine, forward the ports over SSH:

```
ssh -N -L 8101:127.0.0.1:8101 -L 8102:127.0.0.1:8102 user@vps
```

Add one `-L` for each challenge you need, then browse the `127.0.0.1` links
below. For a class, connect the VPS and the students to a private VPN such as
WireGuard or Tailscale instead.

## Running all eight

Install Docker Engine with the Compose plugin first. From the repository root:

```
docker compose up -d --build
```

| Challenge | URL |
| --- | --- |
| Northgate Noticeboard | <http://127.0.0.1:8101> |
| Santa's Postcard Scrapbook | <http://127.0.0.1:8102> |
| The Midnight Wish Desk | <http://127.0.0.1:8103> |
| Northgate Station | <http://127.0.0.1:8104> |
| Fir & Fable Bookshop | <http://127.0.0.1:8105> |
| The December Album | <http://127.0.0.1:8106> |
| The Holly Picture House | <http://127.0.0.1:8107> |
| The Snow Globe Studio | <http://127.0.0.1:8108> |

Each service has its own network and a 256 MB and 128-process limit. The
containers drop Linux capabilities. They have no host mounts, but the PHP
process is root inside its own container. `docker compose down` removes the
containers and any files uploaded during the lab.

## Running one challenge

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

Nothing here mounts the host filesystem.

## Layout

```
<challenge>/
  README.md      description, difficulty, flag
  source/        Dockerfile, compose.yml, public web root, private files, flag.txt
  poc/           writeup and screenshots
```
