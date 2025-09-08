<template>
    <div class="p-6">
        <!-- Header con botón de salir -->
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold">💰 Control de Ingresos y Gastos</h2>
            <el-button type="danger" @click="logout">Salir</el-button>
        </div>

        <!-- Card principal -->
        <el-card class="mb-6">
            <!-- Formulario -->
            <el-form :inline="true" class="mb-4" @submit.prevent="guardarMovimiento">
                <el-form-item label="Tipo">
                    <el-select v-model="tipo" placeholder="Seleccionar">
                        <el-option label="Ingreso" value="Ingreso" />
                        <el-option label="Gasto" value="Gasto" />
                    </el-select>
                </el-form-item>

                <el-form-item label="Descripción">
                    <el-input v-model="descripcion" placeholder="Descripción" />
                </el-form-item>

                <el-form-item label="Monto">
                    <el-input-number v-model="monto" :min="0.01" :step="0.5" />
                </el-form-item>

                <el-form-item>
                    <el-button type="primary" @click="guardarMovimiento">Guardar</el-button>
                </el-form-item>
            </el-form>

            <!-- Balance -->
            <el-alert :title="`Balance actual: ${balance}`" type="success" show-icon class="mb-4" />

            <!-- Tabla -->
            <el-table :data="movimientos" border style="width: 100%">
                <el-table-column prop="tipo" label="Tipo" width="120" />
                <el-table-column prop="descripcion" label="Descripción" />
                <el-table-column prop="monto" label="Monto" width="120">
                    <template #default="scope">
                        <span :style="{ color: scope.row.tipo === 'Ingreso' ? 'green' : 'red' }">
                            {{ scope.row.monto }}
                        </span>
                    </template>
                </el-table-column>
                <el-table-column prop="created_at" label="Fecha" width="180" />
            </el-table>
        </el-card>

        <!-- Card con gráfico -->
        <el-card>
            <h3 class="text-lg font-semibold mb-4">📊 Resumen mensual</h3>
            <div ref="chartRef" style="height: 400px; width: 100%;"></div>
        </el-card>
    </div>
</template>

<script setup>
import { ref, onMounted, watch } from "vue"
import axios from "axios"
import * as echarts from "echarts"
import { router } from "@inertiajs/vue3"

const tipo = ref("Ingreso")
const descripcion = ref("")
const monto = ref(0)
const movimientos = ref([])
const balance = ref(0)

const chartRef = ref(null)
let chartInstance = null

// 🔴 Cerrar sesión
const logout = () => {
    router.post(route("logout"))
}

// 📥 Cargar movimientos
const cargarMovimientos = async () => {
    try {
        const { data } = await axios.get("/api/movimientos")
        movimientos.value = data.movimientos
        balance.value = data.balance
        renderChart()
    } catch (error) {
        console.error("Error cargando movimientos:", error)
    }
}

// 💾 Guardar movimiento
const guardarMovimiento = async () => {
    try {
        await axios.post("/api/movimientos", {
            tipo: tipo.value,
            descripcion: descripcion.value,
            monto: monto.value,
        })
        descripcion.value = ""
        monto.value = 0
        await cargarMovimientos()
    } catch (error) {
        console.error("Error guardando movimiento:", error)
    }
}

// 📊 Renderizar gráfico
const renderChart = () => {
    if (!chartRef.value) return
    if (!chartInstance) chartInstance = echarts.init(chartRef.value)

    const ingresosPorMes = {}
    const gastosPorMes = {}

    movimientos.value.forEach((m) => {
        const mes = new Date(m.created_at).toLocaleString("default", { month: "short" })
        if (m.tipo === "Ingreso") {
            ingresosPorMes[mes] = (ingresosPorMes[mes] || 0) + parseFloat(m.monto)
        } else {
            gastosPorMes[mes] = (gastosPorMes[mes] || 0) + parseFloat(m.monto)
        }
    })

    const meses = Array.from(new Set([...Object.keys(ingresosPorMes), ...Object.keys(gastosPorMes)]))

    const option = {
        tooltip: { trigger: "axis" },
        legend: { data: ["Ingresos", "Gastos"] },
        xAxis: { type: "category", data: meses },
        yAxis: { type: "value" },
        series: [
            {
                name: "Ingresos",
                type: "bar",
                data: meses.map((m) => ingresosPorMes[m] || 0),
                itemStyle: { color: "green" },
            },
            {
                name: "Gastos",
                type: "bar",
                data: meses.map((m) => gastosPorMes[m] || 0),
                itemStyle: { color: "red" },
            },
        ],
    }

    chartInstance.setOption(option)
}

// ⏳ Montaje
onMounted(async () => {
    await cargarMovimientos()
    window.addEventListener("resize", () => {
        if (chartInstance) chartInstance.resize()
    })
})

watch(movimientos, renderChart)
</script>
