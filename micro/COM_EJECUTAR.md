# 🚀 Cómo Ejecutar el Microservicio

## ✅ Tienes Docker instalado - ¡Perfecto!

Como no tienes Maven ni Java instalados, **usa Docker**:

### Pasos:

1. **Entra a la carpeta micro:**
```bash
cd micro
```

2. **Ejecuta con Docker:**
```bash
docker-compose up
```

Eso es todo. El microservicio estará disponible en: `http://localhost:8082`

---

## 🧪 Probar el Microservicio

Una vez que esté corriendo, abre tu navegador en:

- **Estadísticas:** http://localhost:8082/api/stats
- **Health Check:** http://localhost:8082/api/stats/health

O desde la terminal:
```bash
curl http://localhost:8082/api/stats
```

---

## ⏹️ Detener el Microservicio

Presiona `Ctrl + C` en la terminal donde está corriendo.

O si quieres detenerlo en segundo plano:
```bash
docker-compose down
```

---

## 🔄 Reconstruir y Ejecutar

Si haces cambios en el código:
```bash
docker-compose up --build
```

---

## 📝 Nota

Docker se encargará de:
- ✅ Descargar todas las dependencias
- ✅ Compilar el código Java
- ✅ Ejecutar el microservicio
- ✅ Conectar a tu base de datos MySQL

**No necesitas instalar nada más.** 🎉




