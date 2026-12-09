# Web Penetration: File Inclusion and File Upload
> Author: 0xhonque

Table of content:

| Name | Topic | Difficulty |
| :----: | :-----------: | :----------: |
| northgate noticeboard | local file inclusion | Easy |
| last train before midnight | local file inclusion | Easy |
| santa scrapbook | upload, file name validation | Easy |
| fir and fable notice | upload, overwriting a trusted file | Medium |
| midnight wish desk | upload and inclusion chaining | Medium |

Five challenges are deployed for the class lab. They run together on ports
8101 to 8105, in the table order.

Every challenge is a small PHP application with its own `source`, `poc`, and
`README.md` holding the flag. The stories are set in the winter season and
never name the vulnerability. All of them are for an isolated lab.

Play order is the table order: start with the noticeboard and finish with the
wish desk. Both bug classes appear early, so students meet inclusion and upload
before the chaining exercise.

Two harder challenges, the holly picture house (source disclosure) and the
snow globe studio (weak content check with execution), plus the december album
(metadata exposure), were removed from this build. They remain in the git
history if the lab needs a harder variant.

## Keeping the lab private

These applications are intentionally exploitable, including code execution.
Use a disposable VPS or VM with no other data, and keep the ports on loopback
or a private VPN. Do not open 8101-8105 on the public internet.

To reach the lab from your own machine, forward the ports over SSH:

```
ssh -N -L 8101:127.0.0.1:8101 -L 8102:127.0.0.1:8102 \
       -L 8103:127.0.0.1:8103 -L 8104:127.0.0.1:8104 \
       -L 8105:127.0.0.1:8105 user@vps
```

For a class, connect the VPS and the students to a private VPN such as
WireGuard or Tailscale instead.

## Running the lab

Install Docker Engine with the Compose plugin first. From the repository root:

```
docker compose up -d --build
```

| Challenge | URL | Topic |
| --- | --- | --- |
| Northgate Noticeboard | <http://127.0.0.1:8101> | local file inclusion |
| Northgate Station | <http://127.0.0.1:8102> | local file inclusion |
| Santa's Postcard Scrapbook | <http://127.0.0.1:8103> | upload, file name validation |
| Fir & Fable Bookshop | <http://127.0.0.1:8104> | upload, overwriting a trusted file |
| The Midnight Wish Desk | <http://127.0.0.1:8105> | upload and inclusion chaining |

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
