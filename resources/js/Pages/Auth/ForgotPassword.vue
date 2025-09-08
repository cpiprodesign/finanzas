<template>
    <div class="flex justify-center items-center h-screen bg-gray-100">
        <el-card class="w-[400px]">
            <h2 class="text-2xl font-bold mb-6 text-center">🔑 Recuperar contraseña</h2>

            <el-alert v-if="status" :title="status" type="success" show-icon class="mb-4" />

            <el-alert v-if="errors.email" :title="errors.email" type="error" show-icon class="mb-4" />

            <el-form :model="form" @submit.prevent="submit">
                <el-form-item label="Correo electrónico" :error="errors.email">
                    <el-input v-model="form.email" placeholder="Ingresa tu correo" />
                </el-form-item>

                <div class="flex justify-between items-center">
                    <el-button type="primary" @click="submit" :loading="processing">
                        Enviar link
                    </el-button>
                    <el-link href="/login" type="info">Volver al login</el-link>
                </div>
            </el-form>
        </el-card>
    </div>
</template>

<script setup>
import { useForm } from "@inertiajs/vue3"

const form = useForm({
    email: "",
})

const { errors, processing } = form
const status = $page.props.flash?.status || null

const submit = () => {
    form.post("/forgot-password")
}
</script>
