<template>
    <div class="flex justify-center items-center h-screen bg-gray-100">
        <el-card class="w-[400px]">
            <h2 class="text-2xl font-bold mb-6 text-center">🔐 Restablecer contraseña</h2>

            <el-alert v-if="Object.keys(errors).length" title="Error al restablecer contraseña" type="error" show-icon
                class="mb-4">
                <ul class="list-disc pl-6">
                    <li v-for="(msg, key) in errors" :key="key">{{ msg }}</li>
                </ul>
            </el-alert>

            <el-form :model="form" @submit.prevent="submit">
                <el-form-item label="Email" :error="errors.email">
                    <el-input v-model="form.email" placeholder="Correo electrónico" />
                </el-form-item>

                <el-form-item label="Nueva contraseña" :error="errors.password">
                    <el-input v-model="form.password" type="password" placeholder="********" />
                </el-form-item>

                <el-form-item label="Confirmar contraseña" :error="errors.password_confirmation">
                    <el-input v-model="form.password_confirmation" type="password" placeholder="********" />
                </el-form-item>

                <div class="flex justify-between items-center">
                    <el-button type="success" @click="submit" :loading="processing">
                        Guardar nueva contraseña
                    </el-button>
                    <el-link href="/login" type="info">Volver al login</el-link>
                </div>
            </el-form>
        </el-card>
    </div>
</template>

<script setup>
import { useForm } from "@inertiajs/vue3"

defineProps({
    email: String,
    token: String,
})

const props = defineProps(["email", "token"])

const form = useForm({
    token: props.token,
    email: props.email,
    password: "",
    password_confirmation: "",
})

const { errors, processing } = form

const submit = () => {
    form.post("/reset-password")
}
</script>
