<h1 align="center">🚀 Portfolio · Iván Morell</h1>

<p align="center">
  <em>De datos a videojuegos, pasando por web y visión por computador.</em><br/>
  Un recorrido por los proyectos que he construido para aprender, experimentar y crear cosas que funcionan.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Python-3776AB?style=flat-square&logo=python&logoColor=white" />
  <img src="https://img.shields.io/badge/Laravel-FF2D20?style=flat-square&logo=laravel&logoColor=white" />
  <img src="https://img.shields.io/badge/Unity-000000?style=flat-square&logo=unity&logoColor=white" />
  <img src="https://img.shields.io/badge/OpenCV-5C3EE8?style=flat-square&logo=opencv&logoColor=white" />
  <img src="https://img.shields.io/badge/Excel-217346?style=flat-square&logo=microsoft-excel&logoColor=white" />
  <img src="https://img.shields.io/badge/Docker-2496ED?style=flat-square&logo=docker&logoColor=white" />
</p>

---

## 🎯 ¿Qué encontrarás aquí?

Cinco proyectos, cinco mundos distintos. Cada carpeta es independiente, con su propio código y su propio README.

| # | Proyecto | Tipo | Stack principal |
|---|----------|------|-----------------|
| 1 | [Proyecto-Final-COVID](#1-proyecto-final-covid-) | 📊 Data Analysis | Python · pandas |
| 2 | [analisis_ventas_bmw](#2-analisis_ventas_bmw-) | 📈 Business Intelligence | Excel · Dashboards |
| 3 | [Clio-s-Adventure](#3-clio-s-adventure-) | 🎮 Game Dev | Unity · C# |
| 4 | [pet-hotel](#4-pet-hotel-) | 🌐 Full-Stack Web | Laravel · Filament · Stripe |
| 5 | [CVProjects](#5-cvprojects-) | 👁️ Computer Vision | OpenCV · Pygame |

---

## 1. Proyecto-Final-COVID 📊

> **Hilando datos dispersos sobre la pandemia hasta convertirlos en un dataset coherente y listo para analizar.**

🔹 **Qué hace** — Combina datasets de *Our World in Data* (`CovidDeaths`, `CovidVaccinations`, fertilidad, densidad de población, crecimiento demográfico y acceso a saneamiento), los limpia, los unifica por país (ISO-3) y los agrega semanalmente.

🔹 **Pipeline** — `eda.py` lee los CSV de `data/`, hace el merge, filtra países, optimiza tipos (`float32`, `int32`, `category`), agrupa por semana y exporta el resultado a `clean/covid_dataset.csv`.

🔹 **Stack** — Python · pandas

📂 [`Proyecto-Final-COVID/`](./Proyecto-Final-COVID)

---

## 2. analisis_ventas_bmw 📈

> **Excel llevado al límite: del CSV crudo de Kaggle a un dashboard interactivo con insights de negocio.**

🔹 **Qué hace** — Toma el dataset *BMW Worldwide Sales Records 2010-2024* de Kaggle, lo importa, lo limpia (duplicados, formatos, columna ID) y construye tablas dinámicas y un dashboard interactivo conectado con segmentadores.

🔹 **Insights destacados**
- 📉 El **Serie 7 híbrido** vende parecido en Europa y Oriente Medio… pero los beneficios se desploman en Europa.
- ⚡ El **X1 eléctrico** se corona como top ventas en eléctricos, con Norteamérica como mercado clave.
- 🌏 **Asia** mantiene ventas estables y se convierte en la región más rentable, incluso durante la pandemia.
- 🛢️ Las motorizaciones medias (2.0L–3.0L) acumulan más kilometraje; las grandes generan más beneficio por unidad.

🔹 **Entregables** — Dashboard en Excel + informe completo en PDF (`Análisis_Ventas_BMW_con_Excel.pdf`) + capturas en `Img/`.

🔹 **Stack** — Excel (tablas dinámicas, segmentadores, dashboard)

📂 [`analisis_ventas_bmw/`](./analisis_ventas_bmw)

---

## 3. Clio-s-Adventure 🎮

> **Un videojuego 2D hecho en Unity — tilemaps, animaciones, scripts y mucha pixel art.**

🔹 **Qué hace** — Proyecto de videojuego 2D con la estructura completa de Unity: escenas, tilemaps, animaciones, prefabs, materiales y scripts en C#.

🔹 **Estructura** — `Assets/` · `Scenes/` · `Scripts/` · `Animations/` · `Tilemap/` · `TextMesh Pro/`

🔹 **Documentación** — 📄 [Documento del proyecto en Google Docs](https://docs.google.com/document/d/1YSecjRd32wECotv6J3cDkHYP7xw0ykhapuVqvlAo4vM/edit?usp=sharing)

🔹 **Stack** — Unity · C# · TextMesh Pro

📂 [`Clio-s-Adventure/`](./Clio-s-Adventure)

---

## 4. pet-hotel 🐶

> **Aplicación web real, en producción, para un hotel canino: reservas, e-commerce y panel admin.**

🌐 **En vivo:** [pethotelp9.com](https://pethotelp9.com/)

🔹 **Qué hace**
- 📅 Sistema de reservas de hospedaje (con confirmación del admin).
- 🛒 E-commerce de productos caninos con carrito y pago con Stripe.
- ⭐ Galería de reseñas con valoraciones.
- 🔔 Notificaciones automáticas (facturas, recordatorios).
- 🛠️ Panel de administración completo.
- 🗺️ Integración con Google Maps Platform para reseñas.

🔹 **Stack** — Laravel 12 (PHP 8.2) · Filament 3 · Livewire 3 · Stripe (Cashier) · Socialite · Spatie Media Library · DomPDF · Tailwind · Vite · Pest (testing) · Laravel Sail (Docker)

📂 [`pet-hotel/`](./pet-hotel)

---

## 5. CVProjects 👁️

> **Jugar a los clásicos… sin tocar el teclado. La cámara es el mando.**

🔹 **Qué hace** — Colección de mini-juegos donde la webcam detecta tu mano o tus dedos para reemplazar el control tradicional.

| Juego | Control |
|-------|---------|
| 🏓 **Pong** | Mueves la pala con la posición de la mano |
| 🐍 **Snake** | Diriges la serpiente con gestos del dedo |

🔹 **Stack** — Python 3 · OpenCV · Pygame · NumPy

🔹 **Ejecución rápida**
```bash
pip install opencv-python numpy pygame
python Pong/main.py        # o python SnakeGame/main.py
```

📂 [`CVProjects/`](./CVProjects)

---

## 🧰 Stack global del portfolio

`Python` · `pandas` · `OpenCV` · `Pygame` · `PHP` · `Laravel` · `Filament` · `Livewire` · `Excel` · `Unity` · `C#` · `Docker` · `Tailwind`

---

## 👤 Autor

**Iván Morell** · 📬 [imsmorsell2002@gmail.com](mailto:imsmorsell2002@gmail.com)

> ¿Tienes feedback o ideas para colaborar? Estoy abierto a escucharlas.
