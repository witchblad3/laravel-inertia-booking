<script setup>
defineProps({services: Array})
import {Link, usePage, router} from '@inertiajs/vue3'
import {ref, computed, onMounted, onBeforeUnmount} from 'vue'

const page = usePage()
const status = computed(() => page.props.flash?.status || page.props.flash?.booking_success)
const showModal = ref(false)

const canvasRef = ref(null)
let raf = 0, particles = [], ctx, W = 0, H = 0

function rand(min, max) {
    return Math.random() * (max - min) + min
}

function createBurst(x, y) {
    const count = 70
    for (let i = 0; i < count; i++) {
        const angle = (Math.PI * 2 * i) / count
        const speed = rand(1.2, 4.8)
        particles.push({
            x,
            y,
            vx: Math.cos(angle) * speed,
            vy: Math.sin(angle) * speed,
            life: rand(60, 110),
            age: 0,
            size: rand(1, 2.8),
            hue: rand(0, 360)
        })
    }
}

function resize() {
    const c = canvasRef.value
    if (!c) return
    W = c.width = window.innerWidth
    H = c.height = window.innerHeight
    ctx = c.getContext('2d')
}

function loop() {
    if (!showModal.value) {
        cancelAnimationFrame(raf);
        return
    }
    raf = requestAnimationFrame(loop)
    if (!ctx) return
    ctx.fillStyle = 'rgba(0,0,0,0.12)'
    ctx.fillRect(0, 0, W, H)
    if (Math.random() < 0.075) createBurst(rand(W * 0.2, W * 0.8), rand(H * 0.2, H * 0.6))
    if (Math.random() < 0.015) createBurst(rand(W * 0.3, W * 0.7), rand(H * 0.15, H * 0.45))
    particles.forEach(p => {
        p.age++;
        p.vy += 0.012;
        p.x += p.vx;
        p.y += p.vy
        const a = Math.max(0, 1 - p.age / p.life)
        ctx.beginPath()
        ctx.fillStyle = `hsla(${p.hue},100%,60%,${a})`
        ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2)
        ctx.fill()
    })
    particles = particles.filter(p => p.age < p.life)
}

function startFireworks() {
    const c = canvasRef.value;
    if (!c) return;
    resize();
    particles = [];
    cancelAnimationFrame(raf);
    loop()
}

onMounted(() => {
    window.addEventListener('resize', resize)
    if (status.value) {
        showModal.value = true;
        startFireworks()
    }
})
onBeforeUnmount(() => {
    window.removeEventListener('resize', resize);
    cancelAnimationFrame(raf)
})

function closeModal() {
    showModal.value = false;
    router.visit(route('services.index'), {replace: true})
}
</script>

<template>
    <div class="relative min-h-screen overflow-hidden animated-bg">
        <header class="relative">
            <div class="max-w-5xl mx-auto px-6 py-12">
                <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-gray-900 drop-shadow-sm">Забронируй
                    впечатление</h1>
                <p class="mt-3 text-gray-700/90 max-w-2xl">Выбери услугу и удобное время — никаких звонков и
                    ожидания.</p>
            </div>
        </header>

        <main class="max-w-5xl mx-auto px-6 pb-16">
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div v-for="s in services" :key="s.id"
                     class="group relative rounded-2xl border border-white/60 bg-white/60 backdrop-blur-xl shadow-[0_10px_30px_rgba(0,0,0,0.06)] hover:shadow-[0_16px_40px_rgba(0,0,0,0.10)] transition overflow-hidden">
                    <div
                        class="absolute inset-0 opacity-0 group-hover:opacity-100 transition duration-300 bg-gradient-to-br from-indigo-500/10 to-fuchsia-500/10"></div>
                    <div class="p-5 relative">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center group-hover:scale-105 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                     fill="currentColor">
                                    <path
                                        d="M4 6a2 2 0 0 1 2-2h4v2H6v12h4v2H6a2 2 0 0 1-2-2V6zM18 4a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-4v-2h4V6h-4V4h4z"/>
                                </svg>
                            </div>
                            <h2 class="text-lg font-semibold text-gray-900">{{ s.name }}</h2>
                        </div>
                        <p class="mt-3 text-sm text-gray-600">Варианты: <span
                            class="font-medium text-gray-800">{{ s.variants.map(v => v.name).join(', ') }}</span></p>
                        <div class="mt-5">
                            <Link :href="route('services.show', { service_id: s.id })"
                                  class="inline-flex items-center gap-2 rounded-xl px-4 py-2.5 bg-indigo-600 text-white hover:bg-indigo-700 transition focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                Открыть календарь
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M9 5l7 7-7 7"/>
                                </svg>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <canvas v-show="showModal" ref="canvasRef" class="fixed inset-0 z-[60] pointer-events-none"></canvas>

        <transition name="modal" appear>
            <div v-if="showModal" class="fixed inset-0 z-[70] flex items-center justify-center p-6" aria-modal="true"
                 role="dialog" aria-labelledby="modal-title">
                <div class="absolute inset-0 bg-black/50 backdrop-blur-sm"></div>
                <div
                    class="relative max-w-md w-full rounded-2xl bg-white/70 backdrop-blur-xl shadow-2xl border border-white/40 p-6">
                    <div class="flex items-start gap-4">
                        <div
                            class="shrink-0 w-14 h-14 rounded-2xl bg-green-100 flex items-center justify-center text-green-600 text-3xl shadow-inner">
                            ✓
                        </div>
                        <div>
                            <h3 id="modal-title" class="text-xl font-semibold text-gray-900">Бронирование создано!</h3>
                            <p class="mt-1 text-gray-600">Мы зарезервировали выбранное время. Хорошей поездки!</p>
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end">
                        <button @click="closeModal"
                                class="inline-flex items-center gap-2 rounded-xl px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-fuchsia-600 text-white shadow hover:opacity-95 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                            Ок
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </div>
                    <div
                        class="pointer-events-none absolute -top-8 -right-10 w-40 h-40 bg-gradient-to-br from-indigo-400/30 to-fuchsia-400/30 rounded-full blur-2xl"></div>
                </div>
            </div>
        </transition>
    </div>
</template>

<style scoped>
.animated-bg {
    background: radial-gradient(1200px 600px at 10% 10%, rgba(99, 102, 241, .18), transparent 60%),
    radial-gradient(1000px 700px at 90% 20%, rgba(236, 72, 153, .16), transparent 60%),
    radial-gradient(900px 700px at 30% 90%, rgba(59, 130, 246, .14), transparent 60%),
    linear-gradient(180deg, #f5f7ff 0%, #ffffff 100%);
    background-size: 140% 140%;
    animation: hueShift 10s ease-in-out infinite alternate, floatGrad 22s ease-in-out infinite;
}

@keyframes hueShift {
    from {
        filter: hue-rotate(0deg);
    }
    to {
        filter: hue-rotate(12deg);
    }
}

@keyframes floatGrad {
    0% {
        background-position: 0% 0%;
    }
    50% {
        background-position: 100% 50%;
    }
    100% {
        background-position: 0% 100%;
    }
}

.modal-enter-active, .modal-leave-active {
    transition: opacity .2s ease;
}

.modal-enter-from, .modal-leave-to {
    opacity: 0;
}
</style>
