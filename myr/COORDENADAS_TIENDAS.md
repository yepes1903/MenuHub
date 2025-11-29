# 📍 Configuración de Coordenadas de Tiendas

## 🎯 **Problema Solucionado**
Las direcciones automáticas no funcionaban correctamente, ahora tienes un sistema manual simple para configurar las coordenadas exactas de cada tienda.

## 🛠️ **Cómo Modificar Coordenadas**

### **1. Archivo de Configuración**
Edita el archivo: `app/Config/CoordenadasTiendas.php`

### **2. Estructura del Array**
```php
public static $coordenadas = [
    // ID de la tienda => coordenadas
    1 => [
        'lat' => 6.2442,           // Latitud
        'lng' => -75.5812,         // Longitud  
        'descripcion' => 'Centro de Medellín'  // Descripción opcional
    ],
];
```

### **3. Obtener Coordenadas Reales**

#### **Opción A: Google Maps**
1. Ve a [Google Maps](https://maps.google.com)
2. Busca la dirección exacta de la tienda
3. Haz clic derecho en el punto exacto
4. Copia las coordenadas que aparecen

#### **Opción B: Coordenadas de Medellín**
- **Centro**: `6.2442, -75.5812`
- **El Poblado**: `6.2088, -75.5671`
- **Laureles**: `6.2420, -75.5880`
- **Bello**: `6.3386, -75.5581`
- **Envigado**: `6.1719, -75.5800`

### **4. Ejemplo de Modificación**

Si quieres cambiar la ubicación de "Animal Cocina" (ID: 1):

```php
// Antes
1 => [
    'lat' => 6.2442, 
    'lng' => -75.5812,
    'descripcion' => 'Centro de Medellín'
],

// Después (ejemplo: mover a El Poblado)
1 => [
    'lat' => 6.2088, 
    'lng' => -75.5671,
    'descripcion' => 'El Poblado'
],
```

### **5. Agregar Nueva Tienda**

```php
// Agregar al final del array
5 => [
    'lat' => 6.2500, 
    'lng' => -75.5700,
    'descripcion' => 'Nueva tienda en centro-norte'
],
```

## 🔍 **Verificar Cambios**

1. **Guarda el archivo** `CoordenadasTiendas.php`
2. **Prueba la API**: `http://localhost:8080/api/locales`
3. **Ve al mapa**: `http://localhost:8080/locales`

## 📋 **Tiendas Actuales**

| ID | Nombre | Dirección | Coordenadas |
|----|--------|-----------|-------------|
| 1 | Animal Cocina | Calle 44 # 31-33 | 6.2442, -75.5812 |
| 2 | Hector Sex Shop | Calle 44 # 31-35 | 6.2450, -75.5800 |
| 3 | Brosty Pollo | Calle 45 # 30-31 | 6.2460, -75.5790 |
| 4 | Brosty Hermano | Calle 45 # 30-30 | 6.2470, -75.5780 |

## ⚠️ **Notas Importantes**

- **Coordenadas en Medellín**: Latitud entre 6.0-6.4, Longitud entre -75.4 a -75.7
- **Formato decimal**: Usa punto (.) no coma (,)
- **Precisión**: 4-6 decimales son suficientes
- **Backup**: Guarda una copia antes de hacer cambios masivos

## 🚀 **Resultado**

Ahora cada tienda tendrá su ubicación exacta en el mapa de Medellín, sin superposiciones y con coordenadas reales.




