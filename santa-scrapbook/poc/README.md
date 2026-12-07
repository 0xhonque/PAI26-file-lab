# santa scrapbook

Uploads are validated by the file name only.

1. Send the sample `letter.txt`. It is refused because the extension is not
   an image.
2. Copy the same text to `wish.png` and send it. The extension check passes.
3. The curator reopens the card and finds it is not a picture, so it comes
   back with the stamp.

```
cp letter.txt wish.png
curl -F card=@wish.png http://127.0.0.1:1000/
```

![bypass](images/02-scrapbook-bypass.png)

Flag: `PAI26{4_p1c7ur3_15_ju57_4_n4m3}`
