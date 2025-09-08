<template>
    <AuthLayout>
        <h2 class="text-xl font-bold mb-6 text-center">🔐 Iniciar Sesión</h2>

        <!-- Errores -->
        <el-alert v-if="Object.keys(errors).length" title="Error al iniciar sesión" type="error" show-icon class="mb-4">
            <ul class="list-disc pl-6">
                <li v-for="(msg, key) in errors" :key="key">{{ msg }}</li>
            </ul>
        </el-alert>

        <!-- Formulario -->
        <el-form :model="form" @submit.prevent="submit">
            <el-form-item label="Email" :error="errors.email">
                <el-input v-model="form.email" placeholder="Correo electrónico" />
            </el-form-item>

            <el-form-item label="Contraseña" :error="errors.password">
                <el-input v-model="form.password" type="password" placeholder="********" />
            </el-form-item>

            <el-form-item>
                <el-checkbox v-model="form.remember">Recuérdame</el-checkbox>
            </el-form-item>

            <div class="flex justify-between items-center">
                <el-button type="primary" @click="submit" :loading="processing">Ingresar</el-button>
                <el-link href="/register" type="info">¿No tienes cuenta?</el-link>
            </div>
        </el-form>
    </AuthLayout>
</template>

<script setup>
import AuthLayout from "@/Layouts/AuthLayout.vue"
import { useForm } from "@inertiajs/vue3"

const form = useForm({
    email: "",
    password: "",
    remember: false,
})

const { errors, processing } = form

const submit = () => {
    form.post("/login")
}
</script>
