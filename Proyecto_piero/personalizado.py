import requests
from bs4 import BeautifulSoup
import os
import re
from urllib.parse import urljoin, urlparse, quote
import time
import random
import base64

# ----------------------------
# CONFIG
# ----------------------------
SEARCH_QUERY = input("Introduce el termino que quieres buscar: ").strip()
if not SEARCH_QUERY:
    print("Error: debes introducir un término de búsqueda.")
    exit(1)

OUTPUT_DIR = "google_images"
RESULTS_PER_PAGE = 20

# HEADERS CORREGIDOS: Se eliminó 'Accept-Encoding' para evitar datos binarios (gzip)
HEADERS = {
    'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
    'Accept': 'text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,image/apng,*/*;q=0.8',
    'Accept-Language': 'es-ES,es;q=0.9,en;q=0.8',
    'DNT': '1',
    'Connection': 'keep-alive',
    'Upgrade-Insecure-Requests': '1',
}

# ----------------------------
# Google Images URL Builder
# ----------------------------
def build_google_images_url(query, start=0):
    base_url = "https://www.google.com/search"
    params = {
        'q': query,
        'tbm': 'isch',
        'hl': 'es',
        'ijn': '0',
        'start': start,
    }
    return f"{base_url}?{'&'.join(f'{k}={quote(str(v))}' for k, v in params.items())}"

# ----------------------------
# Preparación
# ----------------------------
os.makedirs(OUTPUT_DIR, exist_ok=True)
session = requests.Session()
session.headers.update(HEADERS)

# ----------------------------
# Descarga de HTML y extracción
# ----------------------------
def download_google_images(query, num_images=20):
    all_image_urls = set()
    start = 0
    
    while len(all_image_urls) < num_images:
        url = build_google_images_url(query, start)
        print(f"Descargando página desde: {url}")
        
        try:
            # Espera aleatoria para no ser bloqueado rápidamente
            time.sleep(random.uniform(3, 6))
            
            response = session.get(url, timeout=15)
            response.raise_for_status()
            
            # Usamos response.text porque ya viene como string legible
            soup = BeautifulSoup(response.text, 'html.parser')
            
            # Método 1: Etiquetas img estándar
            for img in soup.find_all('img'):
                src = img.get('src') or img.get('data-src')
                if src and src.startswith('http'):
                    if 'google.com' not in src or 'logo' not in src.lower():
                        all_image_urls.add(src)
            
            # Método 2: Expresiones regulares para URLs en scripts (imágenes de alta resolución)
            script_tags = soup.find_all('script')
            for script in script_tags:
                if script.string:
                    url_patterns = [
                        r'\"(https://[^\"]*\.(?:jpg|jpeg|png|gif|webp))\"',
                    ]
                    for pattern in url_patterns:
                        matches = re.findall(pattern, script.string, re.IGNORECASE)
                        for match in matches:
                            if 'google' not in match.lower():
                                all_image_urls.add(match)
            
            print(f"Total imágenes encontradas: {len(all_image_urls)}")
            
            if len(all_image_urls) >= num_images:
                break
                
            start += RESULTS_PER_PAGE
            if start > 60: # Límite de seguridad
                break
                
        except Exception as e:
            print(f"Error inesperado: {e}")
            break
    
    return list(all_image_urls)[:num_images]

# ----------------------------
# Descarga de archivos al disco
# ----------------------------
def download_images(image_urls):
    print(f"\nDescargando {len(image_urls)} imágenes en la carpeta '{OUTPUT_DIR}'...")
    
    success_count = 0
    for i, img_url in enumerate(image_urls):
        try:
            # Generar nombre de archivo
            ext = 'jpg'
            if 'png' in img_url.lower(): ext = 'png'
            elif 'webp' in img_url.lower(): ext = 'webp'
            
            filename = f"imagen_{i+1}.{ext}"
            filepath = os.path.join(OUTPUT_DIR, filename)
            
            # Descarga real del archivo
            img_response = session.get(img_url, timeout=10)
            img_response.raise_for_status()
            
            with open(filepath, "wb") as f:
                f.write(img_response.content)
            
            print(f"✔ [{i+1}/{len(image_urls)}] Guardada: {filename}")
            success_count += 1
            time.sleep(random.uniform(1, 2))
            
        except Exception as e:
            print(f"✘ Error con imagen {i+1}: {e}")
    
    return success_count

# ----------------------------
# Ejecución Principal
# ----------------------------
if __name__ == "__main__":
    print("🔍 Iniciando búsqueda segura...")
    urls = download_google_images(SEARCH_QUERY, num_images=10)
    
    if urls:
        count = download_images(urls)
        print(f"\n✅ ¡Listo! Se han guardado {count} imágenes.")
    else:
        print("❌ No se pudo obtener ninguna imagen. Google podría estar bloqueando la sesión.")