<div align="center">

# Tienda AmR

### Una tienda online full-stack construida con Laravel y Livewire

Prototipo de e-commerce que reúne catálogo, carrito, pagos con Stripe, control de stock y gestión de pedidos en una aplicación Laravel.

<p>
  <img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white" alt="PHP 8.2 o superior">
  <img src="https://img.shields.io/badge/Laravel-11-FF2D20?logo=laravel&logoColor=white" alt="Laravel 11">
  <img src="https://img.shields.io/badge/Livewire-3-FB70A9?logo=livewire&logoColor=white" alt="Livewire 3">
  <img src="https://img.shields.io/badge/Stripe-Cashier-635BFF?logo=stripe&logoColor=white" alt="Stripe mediante Cashier">
  <img src="https://img.shields.io/badge/Estado-Prototipo%20en%20desarrollo-orange" alt="Prototipo en desarrollo">
</p>

[Características](#-funcionalidades) · [Arquitectura](#-recorrido-de-una-compra) · [Instalación](#-puesta-en-marcha) · [Pruebas](#-calidad-y-pruebas)

</div>

> **Proyecto de portfolio.** Una aplicación en evolución para explorar patrones de Laravel, interfaces reactivas con Livewire e integración de servicios externos en un flujo de compra.

## ✨ Funcionalidades

| Experiencia de cliente | Operaciones de tienda |
| --- | --- |
| Catálogo con búsqueda por categorías y fichas de producto | Gestión de productos, categorías y clientes |
| Carrito persistente y checkout autenticado | Panel de administración protegido por rol |
| Pagos con Stripe Checkout a través de Laravel Cashier | Reserva y actualización de stock al confirmar pedidos |
| Pedidos, confirmación por correo y factura PDF | Webhooks de Stripe para confirmar o cancelar el checkout |
| Favoritos y selección de idioma (español / inglés) | Conversión de precios a EUR, USD, GBP y JPY |

### Tecnologías

- **Backend:** PHP 8.2+, Laravel 11, Eloquent y Laravel Cashier.
- **Interfaz:** Livewire 3, Volt, Blade, Tailwind CSS y Vite.
- **Servicios externos:** Stripe Checkout y tipos de cambio de [Frankfurter](https://www.frankfurter.dev/).
- **Pedidos:** Dompdf para facturas PDF y trabajos en cola para factura y correo de confirmación.
- **Persistencia:** base de datos configurada mediante Laravel (por ejemplo, MySQL).
- **Calidad:** PHPUnit y Laravel Pint.

## 🧭 Recorrido de una compra

```mermaid
flowchart LR
    A[Catálogo] --> B[Carrito]
    B --> C[Checkout]
    C --> D[CheckoutService]
    D --> E[Stripe Checkout<br/>importe en EUR]
    E -->|Pago confirmado| F[Webhook de Stripe]
    F --> G[Pedido confirmado<br/>y stock actualizado]
    G --> H[Factura PDF<br/>y correo en cola]
    E -->|Pago cancelado o caducado| I[Carrito disponible de nuevo]

    classDef store fill:#fff1e8,stroke:#e87532,color:#38251b,stroke-width:2px
    classDef payment fill:#eeeaff,stroke:#635bff,color:#201b52,stroke-width:2px
    classDef async fill:#e7f7ee,stroke:#359765,color:#173c29,stroke-width:2px
    class A,B,C,D,I store
    class E,F payment
    class G,H async
```

El checkout prepara el carrito pendiente, guarda la dirección y crea una sesión de Stripe. La confirmación definitiva del pedido la procesa el webhook; los flujos de pago cancelados o caducados devuelven el carrito al estado pendiente. Los precios pueden mostrarse en otras monedas, pero el cobro de Stripe se realiza en **EUR**.

### Arquitectura, de un vistazo

```mermaid
flowchart TB
    subgraph UI["Interfaz"]
        Livewire["Componentes Livewire"]
        Blade["Vistas Blade"]
    end
    subgraph Domain["Aplicación"]
        Services["Servicios de dominio"]
        Models["Modelos Eloquent"]
        Jobs["Jobs: factura y correo"]
    end
    subgraph External["Integraciones"]
        Stripe["Stripe / Cashier"]
        Rates["Frankfurter"]
        PDF["Dompdf"]
    end
    DB[(Base de datos)]

    Livewire --> Services
    Livewire --> Blade
    Services --> Models
    Models --> DB
    Services --> Stripe
    Stripe -->|Webhook| Services
    Services --> Jobs
    Jobs --> PDF
    Services --> Rates
```

## 💱 Monedas y tipos de cambio

`CurrencyService` consulta Frankfurter para obtener cotizaciones con base EUR para USD, GBP y JPY. La aplicación valida cada cotización y la conserva en caché durante siete días; Laravel ejecuta `app:get-currencies` diariamente. La conversión de precios se usa para la presentación y no modifica la moneda de cobro.

Si la API no está disponible o no hay una cotización válida en caché, la conversión no debe tratarse como si hubiera tenido éxito. Para actualizar las tasas manualmente:

```bash
php artisan app:get-currencies
```

## 🚀 Puesta en marcha

### Requisitos

- PHP **8.2 o superior** y Composer.
- Node.js y npm.
- Una base de datos compatible con la configuración de Laravel (por ejemplo, MySQL).
- Credenciales de Stripe para probar el flujo de pago.

### Instalación local

1. Clona el repositorio y accede al directorio del proyecto.
2. Instala las dependencias de PHP y JavaScript:

   ```bash
   composer install
   npm install
   ```

3. Crea y configura el archivo `.env` con los datos de la aplicación y la base de datos. Este repositorio no incluye un `.env.example`. Después, genera la clave de Laravel:

   ```bash
   php artisan key:generate
   ```

4. Configura las credenciales de Stripe en `.env` (`STRIPE_KEY`, `STRIPE_SECRET` y, para webhooks, `STRIPE_WEBHOOK_SECRET`). Usa las claves de prueba de Stripe en desarrollo.
5. Ejecuta las migraciones y, si corresponde, los seeders:

   ```bash
   php artisan migrate --seed
   ```

6. Compila los recursos frontend:

   ```bash
   npm run build
   ```

7. Inicia la aplicación:

   ```bash
   php artisan serve
   ```

Para desarrollar con Vite en modo observación, usa `npm run dev` en otra terminal. El comando `composer run dev` también inicia el servidor, el worker de cola y Vite.

> **Stripe local:** configura el endpoint de webhooks de Stripe para que apunte a la aplicación local. La confirmación del pedido y los procesos posteriores dependen de recibir los eventos de Stripe.

## 🧪 Calidad y pruebas

Ejecuta la suite de pruebas automatizadas:

```bash
php artisan test
```

Aplica el formateador del proyecto:

```bash
./vendor/bin/pint
```

## 🗂️ Mapa del código

| Ruta | Responsabilidad |
| --- | --- |
| `app/Livewire/` | Componentes interactivos de catálogo, carrito, checkout y administración |
| `app/Services/` | Flujos de negocio, pagos, pedidos y monedas |
| `app/Models/` | Entidades y relaciones Eloquent |
| `app/Repositories/` | Acceso a datos encapsulado |
| `app/Jobs/` | Generación de facturas y envío de confirmaciones |
| `app/Listeners/` | Procesamiento de eventos recibidos desde Stripe |
| `resources/views/` | Vistas Blade, correos y plantilla de factura |
| `routes/web.php` | Rutas de la tienda y del panel protegido por roles |
| `routes/console.php` | Tareas programadas para reservas y tipos de cambio |
| `tests/` | Pruebas de funcionalidades, servicios e integraciones |

## 🔍 Análisis estático con SonarQube Cloud

El análisis se ejecuta en GitHub Actions mediante `sonar-project.properties`. Para habilitarlo, configura `SONAR_TOKEN` como secreto del repositorio y asegúrate de que el proyecto `alexmruiz_Shop_Online` exista en la organización `alexmruiz` con el análisis delegado a GitHub Actions.

Los pull requests de forks no ejecutan este análisis porque GitHub no expone secretos a esos workflows. La configuración compartida de SonarQube for VS Code está en `.sonarlint/connectedMode.json`; cada persona debe autenticarse desde su propia extensión.

## 📄 Licencia

Este proyecto declara la licencia **MIT** en `composer.json`.
