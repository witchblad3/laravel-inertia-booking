<script setup>
const props = defineProps({
    show: {type: Boolean, default: false},
    title: {type: String, default: ''},
})
const emit = defineEmits(['close'])

function close() {
    emit('close')
}
</script>

<template>
    <transition name="modal" appear>
        <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="close"></div>
            <div class="relative bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 animate-in fade-in zoom-in">
                <div class="flex items-start gap-3">
                    <div
                        class="shrink-0 w-12 h-12 rounded-full bg-green-100 flex items-center justify-center text-green-600 text-2xl">
                        ✓
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold mb-1">{{ title }}</h3>
                        <p class="text-gray-600">Ваша бронь успешно создана. Мы уже зарезервировали время.</p>
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-2">
                    <button @click="close" class="px-4 py-2 rounded-lg bg-gray-100 hover:bg-gray-200">Ок</button>
                </div>
            </div>
        </div>
    </transition>
</template>

<style scoped>
.modal-enter-active, .modal-leave-active {
    transition: opacity .2s ease;
}

.modal-enter-from, .modal-leave-to {
    opacity: 0;
}
</style>
