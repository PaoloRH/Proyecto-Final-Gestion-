<template>
  <div
    class="relative min-h-screen w-full flex flex-col items-center justify-start transition-all duration-500 overflow-hidden text-white"
    style="background: linear-gradient(-45deg, #1f3e67, #142355, #181b70, #2b43b9ad);
           background-size: 400% 400%;
           animation: gradientShift 12s ease infinite;"
  >

    <!-- Header -->
    <div class="relative w-full max-w-6xl mx-auto flex items-center justify-between px-8 py-6 z-20">
      <Link
        :href="route('notas.index')"
        class="bg-gradient-to-r from-red-600 to-red-500 hover:from-red-700 hover:to-red-600
               text-white py-2 px-4 rounded-lg shadow hover:shadow-red-400/40 transition-all duration-300 flex items-center gap-2"
      >
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
          <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
        </svg>
        Volver
      </Link>

      <h2 class="text-3xl font-bold text-center text-yellow-300 absolute left-1/2 -translate-x-1/2 drop-shadow-lg">
        Simulación de Notas — Estudiante
      </h2>

      <!-- Botón Calcular -->
      <button
        type="submit"
        @click="calcularSimulacion"
        class="bg-gradient-to-r from-yellow-500 to-orange-400 hover:from-orange-500 hover:to-yellow-500
                text-white py-2 px-6 rounded-lg shadow-md hover:shadow-yellow-400/40 focus:outline-none focus:ring-2 focus:ring-yellow-300 transition-all duration-300"
        :disabled="calculando"
      >
        {{ calculando ? "Calculando..." : "Calcular Promedio" }}
      </button>
    </div>

    <!-- Nombre y carrera centrados -->
    <div class="text-center mb-5">
      <p class="text-2xl font-semibold text-yellow-300">{{ estudiante?.nombre }}</p>
      <p class="text-lg text-blue-300">Carrera: {{ estudiante?.carrera }}</p>
    </div>

    <!-- Formulario con diseño del código 1 -->
    <form
      @submit.prevent="calcularSimulacion"
      class="p-8 rounded-xl shadow-lg max-w-6xl w-full grid grid-cols-1 md:grid-cols-2 gap-10 relative z-10 transition-colors duration-300"
      :class="[formBgClase, calculando ? 'pointer-events-none' : '']"
    >

      <!-- Columna izquierda -->
      <div class="space-y-6 rounded-xl p-6 transition-colors duration-300 bg-white/10">
        <h3 class="text-xl font-semibold text-yellow-300 border-b border-yellow-300 pb-3 drop-shadow-lg">
          Calificaciones Generales
        </h3>

        <div v-for="campo in camposNumericos" :key="campo.name">
          <label :for="campo.name" class="block text-sm font-semibold text-white mb-1">
            {{ campo.label }}
          </label>
          <input
            v-model.number="form[campo.name]"
            type="number"
            :id="campo.name"
            required
            min="0"
            max="20"
            step="0.1"
            class="w-full p-3 border border-white/40 rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-300 text-white bg-white/10 placeholder-white/70 transition-all duration-300"
          />
        </div>
      </div>

      <!-- Columna derecha -->
      <div class="space-y-6 rounded-xl p-6 transition-colors duration-300 bg-white/10">
        <h3 class="text-xl font-semibold text-yellow-300 border-b border-yellow-300 pb-3 drop-shadow-lg">
          Evaluaciones Dinámicas
        </h3>

        <!-- Video Test -->
        <div>
          <div class="flex justify-between items-center mb-3">
            <label class="text-sm font-semibold text-white">Video Tests</label>
            <div class="flex gap-2">
              <button type="button" @click="agregarCampo('video_test')" class="bg-green-500 text-white text-sm px-3 py-1 rounded hover:bg-green-600 transition-all duration-300">
                + Agregar
              </button>
              <button type="button" @click="eliminarUltimo('video_test')" class="bg-red-500 text-white text-sm px-3 py-1 rounded hover:bg-red-600 transition-all duration-300">
                Eliminar ×
              </button>
            </div>
          </div>

          <div class="flex flex-wrap gap-3">
            <input
              v-for="(nota, i) in form.video_test"
              :key="'video'+i"
              v-model.number="form.video_test[i]"
              type="number"
              min="0"
              max="20"
              step="0.1"
              required
              class="w-24 text-center border border-white/40 rounded-md p-2 focus:ring-2 focus:ring-yellow-300 text-white bg-white/10 placeholder-white/70 transition-all duration-300"
            />
          </div>
        </div>

        <!-- Evaluación Parcial -->
        <div>
          <div class="flex justify-between items-center mb-3">
            <label class="text-sm font-semibold text-white">Evaluaciones Parciales</label>
            <div class="flex gap-2">
              <button type="button" @click="agregarCampo('evaluacion_parcial')" class="bg-green-500 text-white text-sm px-3 py-1 rounded hover:bg-green-600 transition-all duration-300">
                + Agregar
              </button>
              <button type="button" @click="eliminarUltimo('evaluacion_parcial')" class="bg-red-500 text-white text-sm px-3 py-1 rounded hover:bg-red-600 transition-all duration-300">
                Eliminar ×
              </button>
            </div>
          </div>

          <div class="flex flex-wrap gap-3">
            <input
              v-for="(nota, i) in form.evaluacion_parcial"
              :key="'parcial'+i"
              v-model.number="form.evaluacion_parcial[i]"
              type="number"
              min="0"
              max="20"
              step="0.1"
              required
              class="w-24 text-center border border-white/40 rounded-md p-2 focus:ring-2 focus:ring-yellow-300 text-white bg-white/10 placeholder-white/70 transition-all duration-300"
            />
          </div>
        </div>
      </div>
    </form>

    <!-- Overlay Calculando -->
    <transition name="fade">
      <div
        v-if="calculando"
        class="absolute inset-0 flex flex-col items-center justify-center text-white text-4xl font-bold z-40 bg-black bg-opacity-10 backdrop-blur-sm"
      >
        Calculando tu promedio...
      </div>
    </transition>

    <!-- Overlay Resultado -->
    <transition name="fade">
      <div
        v-if="resultado && mostrarResultado"
        class="absolute inset-0 flex flex-col items-center justify-center backdrop-blur-md text-center p-10 z-40"
        :class="resultado.estado.includes('APROBADO') ? 'bg-green-600 bg-opacity-40' : 'bg-red-600 bg-opacity-40'"
      >
        <h1 class="text-6xl font-bold mb-4 text-white">{{ resultado.estado }}</h1>
        <p class="text-3xl font-semibold text-white">Promedio Final: {{ resultado.promedio_final }} / 20</p>

        <button
          @click="cerrarResultado"
          type="button"
          class="mt-10 bg-gradient-to-r from-yellow-500 to-orange-400 hover:from-orange-500 hover:to-yellow-500
                 text-white py-2 px-6 rounded-lg shadow-md transition-all duration-300"
        >
          Simular de nuevo
        </button>
      </div>
    </transition>
  </div>
</template>

<script setup>
import { ref } from "vue";
import axios from "axios";
import { Link } from "@inertiajs/vue3";

const props = defineProps({
  estudiante: Object,
});

const form = ref({
  participacion: 0,
  habilidades: 0,
  asistencia: 0,
  video_test: [0],
  evaluacion_parcial: [0],
  entregable: 0,
  examen_final: 0,
});

const resultado = ref(null);
const calculando = ref(false);
const mostrarResultado = ref(false);

const camposNumericos = [
  { name: "participacion", label: "Participación" },
  { name: "habilidades", label: "Habilidades" },
  { name: "asistencia", label: "Asistencia" },
  { name: "entregable", label: "Entregable" },
  { name: "examen_final", label: "Examen Final" },
];

const formBgClase = ref("bg-transparent");

const agregarCampo = (campo) => {
  form.value[campo].push(0);
};

const eliminarUltimo = (campo) => {
  if (form.value[campo].length > 1) form.value[campo].pop();
};

const cerrarResultado = () => {
  mostrarResultado.value = false;
  resultado.value = null;
};

const calcularSimulacion = async () => {
  calculando.value = true;
  resultado.value = null;

  try {
    const response = await axios.post(
      route("notas.simulacion.calcular.individual", props.estudiante.id),
      form.value
    );
    resultado.value = response.data.resultado;
    mostrarResultado.value = true;
  } catch (error) {
    console.error("Error al calcular la simulación:", error);
  } finally {
    calculando.value = false;
  }
};
</script>

<style scoped>
@keyframes gradientShift {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.6s;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
