<template>
  <div
    class="min-h-screen flex flex-col items-center px-6 py-10 text-white"
    style="background: linear-gradient(-45deg, #1f3e67, #142355, #181b70, #2b43b9ad);
           background-size: 400% 400%;
           animation: gradientShift 12s ease infinite;"
  >
    <!-- Botón Volver -->
    <div class="w-full max-w-7xl mb-6 flex justify-start">
      <Link
        :href="route('estudiantes.index')"
        class="bg-gradient-to-r from-red-600 to-red-500 hover:from-red-700 hover:to-red-600
               text-white py-2 px-4 rounded-lg shadow hover:shadow-red-400/40 transition"
      >
        ← Volver
      </Link>
    </div>

    <h1 class="text-3xl font-bold mb-8 text-yellow-300 text-center drop-shadow-lg">
      📋 Listado de Notas Simuladas
    </h1>

    <!-- Tabla de notas -->
    <div v-if="notas.length > 0" class="overflow-x-auto w-full max-w-7xl">
      <table class="min-w-full border border-white/20 rounded-lg bg-white/10 backdrop-blur-lg">
        <thead class="bg-gradient-to-r from-indigo-600 to-blue-600 text-white">
          <tr>
            <th class="py-3 px-4 text-left">#</th>
            <th class="py-3 px-4 text-left">Estudiante</th>
            <th class="py-3 px-4 text-center">Participación</th>
            <th class="py-3 px-4 text-center">Habilidades</th>
            <th class="py-3 px-4 text-center">Asistencia</th>
            <th class="py-3 px-4 text-center">Entregable</th>
            <th class="py-3 px-4 text-center">Examen Final</th>
            <th class="py-3 px-4 text-center">Video Test</th>
            <th class="py-3 px-4 text-center">Evaluación Parcial</th>
            <th class="py-3 px-4 text-center">Promedio</th>
            <th class="py-3 px-4 text-center">Estado</th>
          </tr>
        </thead>
        <tbody>
          <tr
            v-for="(nota, index) in notas"
            :key="index"
            class="border-b border-white/20 hover:bg-white/10 transition-colors"
          >
            <td class="py-2 px-4">{{ index + 1 }}</td>
            <td class="py-2 px-4">{{ nota.estudiante ?? '—' }}</td>
            <td class="py-2 px-4 text-center">{{ nota.participacion }}</td>
            <td class="py-2 px-4 text-center">{{ nota.habilidades }}</td>
            <td class="py-2 px-4 text-center">{{ nota.asistencia }}</td>
            <td class="py-2 px-4 text-center">{{ nota.entregable }}</td>
            <td class="py-2 px-4 text-center">{{ nota.examen_final }}</td>
            <td class="py-2 px-4 text-center">{{ nota.video_test }}</td>
            <td class="py-2 px-4 text-center">{{ nota.evaluacion_parcial }}</td>
            <td class="py-2 px-4 text-center font-semibold text-yellow-300">
              {{ nota.promedio_final }}
            </td>
            <td
              class="py-2 px-4 text-center font-semibold"
              :class="nota.estado.includes('APROBADO') ? 'text-green-400' : 'text-red-400'"
            >
              {{ nota.estado }}
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div v-else class="text-center py-6 text-white/70 text-lg">
      No se encontraron notas simuladas 😔
    </div>

    <div class="mt-8">
      <Link
        href="/notas/simulacion"
        class="bg-gradient-to-r from-yellow-500 to-orange-400 hover:from-orange-500 hover:to-yellow-500
               text-white py-2 px-4 rounded-lg shadow hover:shadow-yellow-400/40 transition"
      >
        Ir a Simulación
      </Link>
    </div>
  </div>
</template>

<script setup>
import { Link } from "@inertiajs/vue3";

defineProps({
  notas: {
    type: Array,
    default: () => [],
  },
});
</script>

<style scoped>
@keyframes gradientShift {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}
</style>
