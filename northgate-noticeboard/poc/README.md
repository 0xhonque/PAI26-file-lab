# northgate noticeboard

The board loads whatever `page` names, straight into `include`.

1. Open the board and read the staff memo. It says the spare invitation was
   moved one folder above the board, to `private/invitation.txt`.
2. Request it:

```
GET /?page=../private/invitation.txt
```

The include base is the web root, so one `../` reaches the private folder.

![before](images/01-noticeboard-lfi.png)

Flag: `PAI26{7h3_1nv1t4710n_w45_0n3_f0ld3r_up}`
