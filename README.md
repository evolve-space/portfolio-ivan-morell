<h1 align="center">🚀 Portfolio · Iván Morell</h1>

<p align="center">
  <em>Datos, análisis y desarrollo web — con algún experimento creativo por el camino.</em><br/>
  Un recorrido por los proyectos que he construido para aprender, experimentar y crear cosas que funcionan.
</p>

<p align="center">
  <a href="https://portfolio-ivan-ms.vercel.app/"><img src="https://img.shields.io/badge/🌐_Portfolio_Web-000000?style=for-the-badge&logo=vercel&logoColor=white" /></a>
  <a href="https://www.linkedin.com/in/ivan-morell-salmeron-b76073245/"><img src="https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white" /></a>
  <a href="mailto:imsmorsell2002@gmail.com"><img src="https://img.shields.io/badge/Email-D14836?style=for-the-badge&logo=gmail&logoColor=white" /></a>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Python-3776AB?style=flat-square&logo=python&logoColor=white" />
  <img src="https://img.shields.io/badge/Laravel-FF2D20?style=flat-square&logo=laravel&logoColor=white" />
  <img src="https://img.shields.io/badge/Excel-217346?style=flat-square&logo=microsoft-excel&logoColor=white" />
  <img src="https://img.shields.io/badge/Docker-2496ED?style=flat-square&logo=docker&logoColor=white" />
  <img src="https://img.shields.io/badge/OpenCV-5C3EE8?style=flat-square&logo=opencv&logoColor=white" />
</p>

---

## 🎯 ¿Qué encontrarás aquí?

Cinco proyectos repartidos entre **análisis de datos**, **desarrollo web** y un par de **experimentos personales**. Cada carpeta es independiente, con su propio código y README.

| # | Proyecto | Tipo | Stack principal |
|---|----------|------|-----------------|
| 1 | [Proyecto-Final-COVID](#1-proyecto-final-covid-) | 📊 Data Analysis | Python · pandas |
| 2 | [analisis_ventas_bmw](#2-analisis_ventas_bmw-) | 📈 Business Intelligence | Excel · Dashboards |
| 3 | [pet-hotel](#3-pet-hotel-) | 🌐 Full-Stack Web | Laravel · Filament · Stripe |
| 4 | [CVProjects](#4-cvprojects) | 👁️ Computer Vision | OpenCV · Pygame |
| 5 | [Clio-s-Adventure](#5-clio-s-adventure) | 🎨 Side project | Unity · C# |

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

## 3. pet-hotel 🐶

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

## 🧪 Otros experimentos

Pequeños proyectos personales para explorar tecnologías que me llaman la atención.

### 4. CVProjects
Mini-juegos clásicos (Pong y Snake) controlados con la **webcam** en lugar del teclado, usando detección de mano/dedos con OpenCV.
**Stack:** Python · OpenCV · Pygame · NumPy — 📂 [`CVProjects/`](./CVProjects)

### 5. Clio-s-Adventure
Pequeño proyecto en Unity 2D para familiarizarme con el motor (tilemaps, animaciones, scripts en C#).
📄 [Documentación](https://docs.google.com/document/d/1YSecjRd32wECotv6J3cDkHYP7xw0ykhapuVqvlAo4vM/edit?usp=sharing) — 📂 [`Clio-s-Adventure/`](./Clio-s-Adventure)

---

## 🧰 Stack global del portfolio

`Python` · `pandas` · `OpenCV` · `PHP` · `Laravel` · `Filament` · `Livewire` · `Excel` · `Docker` · `Tailwind` · `Unity` · `C#`

---

## 👤 Autor

**Iván Morell**

🌐 **Portfolio web:** [portfolio-ivan-ms.vercel.app](https://portfolio-ivan-ms.vercel.app/)
💼 **LinkedIn:** [ivan-morell-salmeron](https://www.linkedin.com/in/ivan-morell-salmeron-b76073245/)
📬 **Email:** [imsmorsell2002@gmail.com](mailto:imsmorsell2002@gmail.com)

> ¿Tienes feedback o ideas para colaborar? Estoy abierto a escucharlas.
