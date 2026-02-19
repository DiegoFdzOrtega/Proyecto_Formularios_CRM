import requests
from bs4 import BeautifulSoup
import os
import re
from urllib.parse import urljoin, urlparse, quote
import time
import random

# ----------------------------
# CONFIG - Específico para Deepseek
# ----------------------------
SEARCH_QUERY = input("Introduce el término para DEEPSEEK: ").strip()
if not SEARCH_QUERY:
    print("Error: debes introducir un término.")
    exit(1)

OUTPUT_DIR = "deepseek_results" # Carpeta diferente para no mezclar
RESULTS_PER_PAGE = 20

# HEADERS SIN COMPRESIÓN PARA EVITAR EL ERROR BINARIO
HEADERS = {
    'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
    'Accept': 'text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,image/apng,*/*;q=0.8',
    'Accept-Language': 'es-ES,es;q=0.9',
    'DNT': '1',
    'Connection': 'keep-alive',
    'Upgrade-Insecure-Requests': '1',
}

def build_google_images_url(query, start=0):
    base_url = "https://www.google.com/search"
    params = {
        'q': query,
        'tbm': 'isch',
        'hl': 'es',
        'start': start,
    }
    return f"{base_url}?{'&'.join(f'{k}={quote(str(v))}' for k, v in params.items())}"

os.makedirs(OUTPUT_DIR, exist_ok=True)
session = requests.Session()
session.headers.update(HEADERS)

def download_images_deepseek(query, num_images=10):
    all_urls = set()
    start = 0
    
    while len(all_urls) < num_images:
        url = build_google_images_url(query, start)
        print(f"🤖 Deepseek Script accediendo a: {url}")
        
        try:
            time.sleep(random.uniform(2, 4))
            response = session.get(url, timeout=15)
            response.raise_for_status()
            
            # Al no enviar 'Accept-Encoding', response.text será HTML puro
            soup = BeautifulSoup(response.text, 'html.parser')
            
            # Extraer imágenes
            for img in soup.find_all('img'):
                src = img.get('src') or img.get('data-src')
                if src and src.startswith('http'):
                    if 'gstatic' in src or 'google' not in src.lower():
                        all_urls.add(src)
            
            print(f"✅ Encontradas {len(all_urls)} imágenes.")
            if len(all_urls) >= num_images: break
            start += RESULTS_PER_PAGE
            if start > 60: break

        except Exception as e:
            print(f"❌ Error en deepseek.py: {e}")
            break
            
    return list(all_urls)[:num_images]

if __name__ == "__main__":
    urls = download_images_deepseek(SEARCH_QUERY)
    print(f"\nFinalizado. Tienes {len(urls)} URLs listas para procesar.")