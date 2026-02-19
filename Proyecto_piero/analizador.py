import os
import sys

# Forzar ruta local
sys.path.insert(0, os.path.abspath(os.path.dirname(__file__)))

try:
    from google import genai
    from google.genai import Client
    from PIL import Image
    from dotenv import load_dotenv
    print("✅ ¡CONSEGUIDO! Librería detectada.")
except ImportError as e:
    print(f"❌ Error de importación: {e}")
    sys.exit()

load_dotenv()
client = Client(api_key=os.getenv("GOOGLE_API_KEY"))

def analizar():
    ruta = "google_images/imagen_1.png"
    if not os.path.exists(ruta):
        print(f"❌ No veo la imagen")
        return

    try:
        img = Image.open(ruta)
        print(f"👁️ Analizando con Gemini 2.0...")
        
        # CAMBIO DE MODELO AQUÍ
        response = client.models.generate_content(
            model="gemini-2.0-flash", 
            contents=["Describe la imagen en español", img]
        )
        
        print("\n--- IA DICE: ---")
        print(response.text)
        
    except Exception as e:
        print(f"❌ Error: {e}")

if __name__ == "__main__":
    analizar()