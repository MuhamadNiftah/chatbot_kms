import urllib.request
import re

url = 'https://didimax.co.id'
req = urllib.request.Request(url, headers={'User-Agent': 'Mozilla/5.0'})
try:
    html = urllib.request.urlopen(req).read().decode('utf-8')
    m = re.search(r'rel="icon".*?href="([^"]+)"', html)
    if not m:
        m = re.search(r'href="([^"]+)".*?rel="icon"', html)
    if not m:
        m = re.search(r'rel="shortcut icon".*?href="([^"]+)"', html)
    
    if m:
        icon_url = m.group(1)
        if icon_url.startswith('/'):
            icon_url = url + icon_url
        print("Found icon URL:", icon_url)
        urllib.request.urlretrieve(icon_url, 'public/icon.png')
        print("Icon downloaded to public/icon.png")
    else:
        print("No icon found.")
except Exception as e:
    print("Error:", e)
