# december album

The caption says the stall is unknown, but the original scan carries a PNG
`tEXt` note.

1. Open the album and click the gingerbread house "original".
2. Read the file's text chunks rather than the picture:

```
curl -s http://127.0.0.1:1000/photos/gingerbread-house.png | strings | grep note
```

The note names the stall and the archive entry.

![album](images/06a-album.png)
![note](images/06b-metadata-note.png)

The second image is the served PNG read in the browser and its `tEXt` note
printed, which is the same extraction the command above performs.

Flag: `PAI26{c1nn4m0n_c0rn3r_574ll_7}`
