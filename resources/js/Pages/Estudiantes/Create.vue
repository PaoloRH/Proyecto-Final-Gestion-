<script setup>
import { Link, useForm } from '@inertiajs/vue3'

const form = useForm({
  codigo: '',
  nombres: '',
  pri_ape: '',
  seg_ape: '',
  dni: '',
  carrera: ''
})

const submit = () => {
  form.post('/estudiantes')
}
</script>

<template>
  <div class="min-h-screen relative overflow-hidden">

    <!-- Fondo animado -->
    <div
      class="absolute inset-0"
      style="background: linear-gradient(-45deg, var(--primary), var(--secondary), var(--tertiary), var(--accent));
             background-size: 400% 400%;
             animation: gradientShift 12s ease infinite;">
    </div>

    <!-- Overlay semi-transparente -->
    <div class="absolute inset-0 bg-black/50"></div>

    <!-- Contenido -->
    <div class="relative z-10 flex flex-col items-center justify-center px-4 py-10 text-white">

      <!-- Encabezado -->
      <header
        class="flex items-center justify-between w-full max-w-4xl px-6 py-4 bg-white/20 backdrop-blur-lg border-b border-white/20 shadow-md rounded-t-2xl"
      >
        <h1 class="text-2xl font-extrabold tracking-wide text-yellow-300 drop-shadow-lg">
          🎓 Registrar Estudiante
        </h1>

        <Link
          href="/estudiantes"
          class="bg-gradient-to-r from-violet-600 to-indigo-500 hover:from-indigo-500 hover:to-violet-600 text-white font-semibold px-5 py-2 rounded-xl shadow-md hover:shadow-violet-400/40 transition-all duration-200 flex items-center gap-2"
        >
          ⬅ Volver
        </Link>
      </header>

      <!-- Formulario -->
      <main
        class="bg-white/20 backdrop-blur-xl p-10 rounded-3xl shadow-2xl border border-white/20 w-[90%] md:w-[500px] mt-10 animate-fadeIn"
      >
        <h2 class="text-3xl font-bold text-center mb-8 text-yellow-300 drop-shadow-md">
          🧾 Formulario Estudiante
        </h2>

        <form @submit.prevent="submit" class="space-y-6">
          <div>
            <label class="block text-white/90 text-sm font-semibold mb-2">Código</label>
            <input
              v-model="form.codigo"
              type="text"
              autocomplete="off"
              class="w-full px-3 py-2 rounded-lg bg-white/10 border border-white/30 text-white placeholder-white/70 focus:outline-none focus:ring-2 focus:ring-violet-500"
            />
          </div>

          <div>
            <label class="block text-white/90 text-sm font-semibold mb-2">Nombres</label>
            <input
              v-model="form.nombres"
              type="text"
              autocomplete="off"
              class="w-full px-3 py-2 rounded-lg bg-white/10 border border-white/30 text-white placeholder-white/70 focus:outline-none focus:ring-2 focus:ring-violet-500"
            />
          </div>

          <div>
            <label class="block text-white/90 text-sm font-semibold mb-2">Primer Apellido</label>
            <input
              v-model="form.pri_ape"
              type="text"
              autocomplete="off"
              class="w-full px-3 py-2 rounded-lg bg-white/10 border border-white/30 text-white placeholder-white/70 focus:outline-none focus:ring-2 focus:ring-violet-500"
            />
          </div>

          <div>
            <label class="block text-white/90 text-sm font-semibold mb-2">Segundo Apellido</label>
            <input
              v-model="form.seg_ape"
              type="text"
              autocomplete="off"
              class="w-full px-3 py-2 rounded-lg bg-white/10 border border-white/30 text-white placeholder-white/70 focus:outline-none focus:ring-2 focus:ring-violet-500"
            />
          </div>

          <div>
            <label class="block text-white/90 text-sm font-semibold mb-2">DNI</label>
            <input
              v-model="form.dni"
              type="text"
              autocomplete="off"
              class="w-full px-3 py-2 rounded-lg bg-white/10 border border-white/30 text-white placeholder-white/70 focus:outline-none focus:ring-2 focus:ring-violet-500"
            />
          </div>

          <div>
            <label class="block text-white/90 text-sm font-semibold mb-2">Carrera</label>
            <input
              v-model="form.carrera"
              type="text"
              autocomplete="off"
              class="w-full px-3 py-2 rounded-lg bg-white/10 border border-white/30 text-white placeholder-white/70 focus:outline-none focus:ring-2 focus:ring-violet-500"
            />
          </div>

          <div class="flex justify-center mt-8">
            <button
              type="submit"
              class="bg-gradient-to-r from-violet-600 to-indigo-500 hover:from-indigo-500 hover:to-violet-600 text-white font-bold py-3 px-8 rounded-xl shadow-md hover:shadow-violet-400/40 transition-all duration-200 transform hover:-translate-y-1"
            >
              💾 Guardar
            </button>
          </div>
        </form>
      </main>
    </div>
  </div>
</template>

<style scoped>
@keyframes gradientShift {
  0%   { background-position: 0% 50%; }
  50%  { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to   { opacity: 1; transform: translateY(0); }
}

.animate-fadeIn {
  animation: fadeIn 0.8s ease-out;
}
</style>
