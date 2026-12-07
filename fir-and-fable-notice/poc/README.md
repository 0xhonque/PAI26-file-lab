# fir and fable notice

Notes are pinned under the file name the sender gives them, so a note named
`hours.txt` replaces the published opening hours.

1. Open the printable hours page. It prints from `notices/hours.txt`.
2. Pin a note with that exact name and new contents.
3. The shop compares the notice with the sealed copy in the safe, finds they
   differ, and reprints the sealed original on the page.

```
curl -F note=@hours.txt "http://127.0.0.1:1000/?p=notes"
```

![tampered](images/05-tampered-notice.png)

Flag: `PAI26{7h3_w1nd0w_n07ic3_w45_r3pl4c3d}`
