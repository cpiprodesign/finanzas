<template>
    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="w-full max-w-md">
            <!-- Logo o encabezado -->
            <div class="text-center mb-6">
                <img src="/logo.png" alt="Logo" class="mx-auto w-16 h-16 mb-2" />
                <h1 class="text-2xl font-bold">Mi Aplicación</h1>
                <p class="text-gray-500">Gestión de ingresos y gastos</p>
            </div>

            <!-- Contenedor del formulario -->
            <el-card class="shadow-md">
                <slot />
            </el-card>

            <!-- Footer -->
            <div class="text-center mt-4 text-sm text-gray-500">
                © {{ new Date().getFullYear() }} - Todos los derechos reservados
            </div>
        </div>
    </div>
</template>

<script setup>
// Layout simple para reutilizar en páginas de autenticación
</script>
