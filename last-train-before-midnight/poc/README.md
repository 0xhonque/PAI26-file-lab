# last train before midnight

The station board loads pages the same way, and the special timetable lives one
folder above the board.

1. Read the evening services page. It names `private/timetable-dec24.txt`.
2. Request it:

```
GET /?page=../private/timetable-dec24.txt
```

![timetable](images/04-timetable-lfi.png)

Flag: `PAI26{23_55_70_6r4nd_c3n7r4l}`
