import urllib.request
import re

url = 'https://didimax.co.id'
req = urllib.request.Request(url, headers={'User-Agent': 'Mozilla/5.0'})
try:
    html = urllib.request.urlopen(req).read().decode('utf-8')
    # search for png logo
    m = re.search(r'src="([^"]*logo[^"]*\.png)"', html, re.IGNORECASE)
    if m:
        logo_url = m.group(1)
        print("Found logo URL:", logo_url)
        urllib.request.urlretrieve(logo_url, 'public/logo.png')
        print("Logo downloaded to public/logo.png")
    else:
        print("No logo found in didimax.co.id")
except Exception as e:
    print("Error:", e)
