"""
Módulo ML para Cibersafe — alineado con la sección Inteligencia (IoCs, riesgo).

Flujo recomendado:
1. Preparar datos tabulares (CSV) con features numéricas y columna de etiqueta.
2. Ajustar ``TrainConfig`` (rutas, épocas, hiperparámetros).
3. Ejecutar: ``python train.py`` desde el directorio ``python/``.
4. Revisar artefactos en ``artifacts/`` (pesos .pth y métricas JSON).

Los datos de ejemplo simulan señales de indicadores (entropía, antigüedad DNS, etc.)
para clasificación binaria riesgo bajo vs alto, coherente con el panel de intel.
"""
