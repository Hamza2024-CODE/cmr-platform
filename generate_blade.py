import base64, os
with open(" chunks.b64\, \r\) as f: data = f.read().replace(\\n\, \\).replace(\\r\, \\)
decoded = base64.b64decode(data).decode(\utf-8\)
with open(r\resources/views/admin/trainees/index.blade.php\, \w\, encoding=\utf-8\) as out: out.write(decoded)
print(\SUCCESS\)
