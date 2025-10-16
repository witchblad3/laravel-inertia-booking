<script setup>
import { reactive, computed } from 'vue'
import { router, usePage } from '@inertiajs/vue3'

const props = defineProps({ service: Object, slots: Object })
const page = usePage()
const flashSuccess = computed(() => page.props.flash?.booking_success)

const form = reactive({
    service_variant_id: null,
    date: '',
    time: '',
    customer_name: '',
    customer_phone: '',
})

function submit() { router.post(route('bookings.store'), form) }
function selectSlot(variantId, slot) {
    form.service_variant_id = variantId
    form.date = slot.date
    form.time = slot.time
}

function formatDayLabel(dateStr) {
    const d = new Date(`${dateStr}T00:00:00`)
    const ru = ['Вс','Пн','Вт','Ср','Чт','Пт','Сб']
    const dd = String(d.getDate()).padStart(2, '0')
    const mm = String(d.getMonth() + 1).padStart(2, '0')
    return `${ru[d.getDay()]}, ${dd}.${mm}`
}
</script>

<template>
    <div class="relative min-h-screen overflow-hidden animated-bg">
        <header class="relative">
            <div class="max-w-5xl mx-auto px-6 py-12">
                <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-gray-900 drop-shadow-sm">{{ service.name }}</h1>
                <p class="mt-3 text-gray-700/90 max-w-2xl">Выбери удобный день и время. По воскресеньям запись закрыта.</p>
            </div>
        </header>

        <main class="max-w-5xl mx-auto px-6 pb-16 grid md:grid-cols-2 gap-6">
            <div>
                <h2 class="font-semibold mb-3 text-gray-900">Календарь недели</h2>

                <div v-for="v in service.variants" :key="v.id" class="mb-6 rounded-2xl border border-white/60 bg-white/60 backdrop-blur-xl shadow-[0_10px_30px_rgba(0,0,0,0.06)] overflow-hidden">
                    <div class="px-4 py-3 border-b border-white/70 bg-gradient-to-r from-white/80 to-white/40">
                        <div class="font-medium text-gray-900">Вариант: {{ v.name }} ({{ v.duration_minutes }} мин + 30 мин)</div>
                    </div>
                    <div class="px-3 py-4 overflow-x-auto">
                        <div class="flex gap-4 min-w-max">
                            <div
                                v-for="(daySlots, date) in slots[v.id]"
                                :key="date"
                                class="w-56 shrink-0 rounded-xl border border-gray-200/60 bg-white/70 backdrop-blur p-3 shadow-sm"
                            >
                                <div class="mb-3 text-sm font-semibold text-gray-800">
                                    {{ formatDayLabel(date) }}
                                </div>

                                <div class="flex flex-wrap gap-2">
                                    <button
                                        v-for="s in daySlots"
                                        :key="s.time"
                                        :disabled="!s.available"
                                        @click="selectSlot(v.id, s)"
                                        class="px-3 py-1.5 rounded-full border text-sm transition"
                                        :class="s.available
                      ? 'bg-white hover:bg-gray-50 border-gray-200 text-gray-900'
                      : 'bg-gray-200/70 text-gray-400 border-transparent cursor-not-allowed'"
                                        :title="s.available ? 'Доступно' : 'Занято'"
                                    >
                                        {{ s.time }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <h2 class="font-semibold mb-3 text-gray-900">Бронирование</h2>
                <div class="rounded-2xl border border-white/60 bg-white/70 backdrop-blur-xl shadow-[0_10px_30px_rgba(0,0,0,0.06)] p-5">
                    <form @submit.prevent="submit" class="space-y-3">
                        <div>
                            <label class="block text-sm mb-1 text-gray-700">Имя</label>
                            <input v-model="form.customer_name" class="w-full border border-gray-200 rounded-xl px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-indigo-300" required />
                        </div>
                        <div>
                            <label class="block text-sm mb-1 text-gray-700">Телефон</label>
                            <input v-model="form.customer_phone" class="w-full border border-gray-200 rounded-xl px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-indigo-300" required />
                        </div>
                        <div class="grid grid-cols-3 gap-3">
                            <div>
                                <label class="block text-sm mb-1 text-gray-700">Вариант</label>
                                <select v-model.number="form.service_variant_id" class="w-full border border-gray-200 rounded-xl px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-indigo-300" required>
                                    <option :value="null" disabled>Выбери вариант</option>
                                    <option v-for="v in service.variants" :key="v.id" :value="v.id">{{ v.name }}</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm mb-1 text-gray-700">Дата</label>
                                <input v-model="form.date" type="date" class="w-full border border-gray-200 rounded-xl px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-indigo-300" required />
                            </div>
                            <div>
                                <label class="block text-sm mb-1 text-gray-700">Время</label>
                                <input v-model="form.time" type="time" class="w-full border border-gray-200 rounded-xl px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-indigo-300" step="1800" required />
                            </div>
                        </div>
                        <button type="submit" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-indigo-600 to-fuchsia-600 text-white shadow hover:opacity-95 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                            Забронировать
                        </button>
                    </form>

                    <div v-if="flashSuccess" class="mt-4 p-3 bg-green-100 border border-green-300 rounded-xl text-green-800">
                        Бронирование успешно!
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>

<style scoped>
.animated-bg {
    background: radial-gradient(1200px 600px at 10% 10%, rgba(99,102,241,.18), transparent 60%),
    radial-gradient(1000px 700px at 90% 20%, rgba(236,72,153,.16), transparent 60%),
    radial-gradient(900px 700px at 30% 90%, rgba(59,130,246,.14), transparent 60%),
    linear-gradient(180deg, #f5f7ff 0%, #ffffff 100%);
    background-size: 140% 140%;
    animation: hueShift 10s ease-in-out infinite alternate, floatGrad 22s ease-in-out infinite;
}
@keyframes hueShift { from { filter: hue-rotate(0deg); } to { filter: hue-rotate(12deg); } }
@keyframes floatGrad { 0% { background-position: 0% 0%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 100%; } }
</style>
