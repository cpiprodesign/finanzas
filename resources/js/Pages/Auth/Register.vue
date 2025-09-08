<template>
    <AuthLayout>
        <h2 class="text-xl font-bold mb-6 text-center">📝 Registro</h2>

        <el-alert v-if="Object.keys(errors).length" title="Error al registrar" type="error" show-icon class="mb-4">
            <ul class="list-disc pl-6">
                <li v-for="(msg, key) in errors" :key="key">{{ msg }}</li>
            </ul>
        </el-alert>

        <el-form :model="form" @submit.prevent="submit">
            <el-form-item label="Nombre" :error="errors.name">
                <el-input v-model="form.name" placeholder="Tu nombre" />
            </el-form-item>

            <el-form-item label="Email" :error="errors.email">
                <el-input v-model="form.email" placeholder="Correo electrónico" />
            </el-form-item>

            <el-form-item label="Contraseña" :error="errors.password">
                <el-input v-model="form.password" type="password" placeholder="********" />
            </el-form-item>

            <el-form-item label="Confirmar contraseña" :error="errors.password_confirmation">
                <el-input v-model="form.password_confirmation" type="password" placeholder="********" />
            </el-form-item>

            <div class="flex justify-between items-center">
                <el-button type="success" @click="submit" :loading="processing">Registrar</el-button>
                <el-link href="/login" type="info">¿Ya tienes cuenta?</el-link>
            </div>
        </el-form>
    </AuthLayout>
</template>

<script setup>
import AuthLayout from "@/Layouts/AuthLayout.vue"
import { useForm } from "@inertiajs/vue3"

const form = useForm({
    name: "",
    email: "",
    password: "",
    password_confirmation: "",
})

const { errors, processing } = form

const submit = () => {
    form.post("/register")
}
</script>
