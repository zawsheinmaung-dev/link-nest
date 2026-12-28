<script setup>
import { useForm } from "@inertiajs/vue3";
import Basicinput from "../../Components/Inputs/Basicinput.vue";
import { watch } from "vue";

defineOptions({
    name: "ExperienceForm",
});
const props = defineProps({
    experience: Object,
});
const experienceForm = useForm({
    company_name: "",
    start_date: "",
    end_date: "",
    description: "",
});

const emit = defineEmits(["save", "update", "close"]);
function saveExp() {
    if (props?.experience) {
        emit("update", experienceForm);
    } else {
        emit("save", experienceForm);
    }
}

watch(
    () => props.experience,
    (newExp) => {
        if (!newExp) return;
        experienceForm.company_name = newExp.company_name;
        experienceForm.start_date = newExp.start_date;
        experienceForm.end_date = newExp.end_date;
        experienceForm.description = newExp.description;
    },
    { immediate: true },
);
</script>
<template>
    <div class="max-w-2xl mx-auto space-y-4">
        <h3 class="text-xl font-bold">Experiences</h3>
        <Basicinput
            label="Company Name"
            v-model="experienceForm.company_name"
        />
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <Basicinput
                label="Start Date"
                v-model="experienceForm.start_date"
                type="date"
            />
            <Basicinput
                label="End Date"
                v-model="experienceForm.end_date"
                type="date"
            />
        </div>
        <div class="">
            <label class="block text-gray-800 font-semibold text-sm"
                >Description</label
            >
            <textarea
                v-model="experienceForm.description"
                rows="3"
                class="w-full p-2 text-sm border"
            ></textarea>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <button
                @click="saveForm"
                class="bg-[#7C3AED] text-white rounded-xl py-2 hover:bg-[#6D28D9] cursor-pointer"
            >
                Save
            </button>
            <button
                @click="emit('close')"
                class="border border-gray-300 text-gray-700 rounded-xl py-2 hover:bg-gray-100 cursor-pointer"
            >
                Close
            </button>
        </div>
    </div>
</template>
