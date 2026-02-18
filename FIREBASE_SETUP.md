# 🔥 Guía Firebase - Almacén Mica & Luna

## 📋 Paso 1: Crear Cuenta en Firebase

1. Abre: https://firebase.google.com
2. Click en **"Ir a la consola"** (arriba a la derecha)
3. Click en **"Crear un proyecto"**
4. Nombre: `Almacen-LunayMica` (o lo que quieras)
5. Desusabilita **"Google Analytics"** (no lo necesitas)
6. Click en **"Crear proyecto"**

---

## 🗄️ Paso 2: Crear Base de Datos Firestore

1. En el panel izquierdo, busca **"Firestore Database"**
2. Click en **"Crear base de datos"**
3. Ubicación: **"us-central1"** (cualquiera sirve)
4. Modo: **"Iniciar en modo prueba"** (para desarrollo)
5. Click en **"Crear"**

---

## 🔑 Paso 3: Obtener Credenciales

1. Click en el **ícono de engranaje** (Configuración) arriba a la izquierda
2. Click en **"Configuración del proyecto"**
3. Ve a la pestaña **"General"**
4. Desplázate hasta encontrar **"Tu aplicación de Web"**
5. Click en **"SDK de Firebase"**
6. Copia el código dentro de `firebaseConfig`:

```javascript
const firebaseConfig = {
  apiKey: "TU_API_KEY_AQUI",
  authDomain: "tu-proyecto.firebaseapp.com",
  projectId: "tu-proyecto",
  storageBucket: "tu-proyecto.appspot.com",
  messagingSenderId: "1234567890",
  appId: "1:1234567890:web:abc123def456"
};
```

---

## 🔐 Paso 4: Configurar Seguridad

1. En el panel izquierdo, ve a **"Firestore Database"**
2. Click en la pestaña **"Reglas"**
3. Reemplaza TODO el contenido con esto:

```javascript
rules_version = '2';
service cloud.firestore {
  match /databases/{database}/documents {
    match /pedidos/{document=**} {
      allow read, write: if true;
    }
  }
}
```

4. Click en **"Publicar"**

⚠️ **NOTA:** Esto es para desarrollo. Cuando publiques, deberías usar autenticación.

---

## 📝 Paso 5: Actualizar el Código

Una vez que hayas completado los pasos anteriores, avísame y pegaré aquí tu `firebaseConfig` exacto para actualizarlo en los archivos.

### Datos que necesitarás tener a mano:
- `apiKey`
- `authDomain`
- `projectId`
- `storageBucket`
- `messagingSenderId`
- `appId`

---

## ✅ Listo!

Una vez configured, tu app:
- ✅ Guardará pedidos en la nube
- ✅ Los verás desde cualquier dispositivo
- ✅ Se sincronizará en tiempo real
- ✅ Compartible con tu equipo

**¿Completaste los pasos? Avísame y te ayudo a integrar tu `firebaseConfig`**
