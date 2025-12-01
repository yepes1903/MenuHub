# 📦 Guía de Instalación - Microservicio

## ❌ Problema: Maven no está instalado

Si ves el error `'mvn' no se reconoce como nombre de un cmdlet`, significa que Maven no está instalado.

## ✅ Soluciones

### Opción 1: Usar Docker (MÁS FÁCIL) ⭐

**Ventajas:** No necesitas instalar nada

```bash
cd micro
docker-compose up
```

Esto construirá y ejecutará el microservicio automáticamente.

---

### Opción 2: Usar el Wrapper de Maven (mvnw) ⭐

**Ventajas:** No necesitas instalar Maven manualmente

He creado un wrapper de Maven para ti. Solo necesitas:

1. **Verificar que tienes Java instalado:**
```powershell
java -version
```

Si no tienes Java, descárgalo de: https://www.oracle.com/java/technologies/downloads/#java17

2. **Usar el wrapper en lugar de mvn:**
```bash
cd micro
.\mvnw.cmd spring-boot:run
```

O si estás en Git Bash:
```bash
cd micro
./mvnw spring-boot:run
```

---

### Opción 3: Instalar Maven Manualmente

1. **Descarga Maven:**
   - Ve a: https://maven.apache.org/download.cgi
   - Descarga: `apache-maven-3.9.5-bin.zip`

2. **Extrae el archivo:**
   - Extrae a: `C:\Program Files\Apache\maven`

3. **Agrega al PATH:**
   - Busca "Variables de entorno" en Windows
   - Agrega `C:\Program Files\Apache\maven\bin` al PATH del sistema

4. **Verifica:**
```powershell
mvn --version
```

---

## 🚀 Ejecutar el Microservicio

### Con Docker:
```bash
cd micro
docker-compose up
```

### Con Maven Wrapper:
```bash
cd micro
.\mvnw.cmd spring-boot:run
```

### Con Maven (si lo instalaste):
```bash
cd micro
mvn spring-boot:run
```

---

## 🔍 Verificar Java

Si el wrapper no funciona, verifica que tienes Java:

```powershell
java -version
```

Debería mostrar algo como:
```
java version "17.0.x"
```

Si no tienes Java, descárgalo de:
- https://www.oracle.com/java/technologies/downloads/#java17
- O usa: https://adoptium.net/

---

## 📝 Notas

- **Recomendación:** Usa Docker si ya lo tienes instalado
- **Segunda opción:** Usa el wrapper `mvnw.cmd` (más fácil que instalar Maven)
- **Última opción:** Instala Maven manualmente

---

## 🆘 Si nada funciona

1. Verifica que tienes Java instalado: `java -version`
2. Verifica que Docker está instalado (si quieres usar Docker): `docker --version`
3. Usa el wrapper: `.\mvnw.cmd --version`




