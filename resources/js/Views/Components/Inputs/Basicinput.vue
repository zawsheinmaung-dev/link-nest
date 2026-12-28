<script setup>
defineOptions({
    name:'BasicInput'
})

defineProps({
    label:String,
    modelValue:String,
    description:String,
    type:{
        type:String,
        default:'text'
    }
})
const emit=defineEmits(['update:modelValue'])
</script>
<template>
    <div>
        <!-- From Uiverse.io by EcheverriaJesus -->
        <div>
            <label
                for="inputname"
                class="block text-gray-800 font-semibold text-sm"
                >{{ label }}</label
            >
            <div class="mt-2">
                <input
                    :type="type"
                    :value="modelValue"
                    @input="emit('update:modelValue',$event.target.value)"
                    class="block rounded-md py-1.5 px-2 ring-1 ring-inset ring-gray-400 focus:text-gray-800 w-full"
                />
            </div>
            <label class="pt-1 block text-gray-500 text-sm"
                >{{ description }}</label
            >
        </div>
    </div>
</template>
