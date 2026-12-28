<script setup>
defineOptions({
    name:'Modal'
})

defineProps({
    show:Boolean
})
const emit=defineEmits(['close'])
</script>
<template>
    <div
        v-if="show"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50"
        @click.self="emit('close')"
    >
        <div class="w-full max-w-lg bg-white rounded-2xl p-5 shadow">
            <slot />
        </div>
    </div>
</template>