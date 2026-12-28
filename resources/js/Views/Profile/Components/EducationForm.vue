<script setup>
import { useForm } from "@inertiajs/vue3";
import BasicDropdown from "../../Components/Inputs/BasicDropdown.vue";
import Basicinput from "../../Components/Inputs/Basicinput.vue";
import { watch } from "vue";
defineOptions({
    name: "EducationForm",
});

const props = defineProps({
    level: Object,
    education: Object,
});
const emit = defineEmits(["store", "update", "close"]);
const educationForm = useForm({
    name: "",
    level: "",
    start_date: "",
    end_date: "",
    description: "",
});
function saveEdu() {
    if (props.education) {
        emit("update", educationForm);
    } else {
        emit("store", educationForm);
    }
}

watch(
    () => props.education,
    (newEducation) => {
        if (!newEducation) return;
        educationForm.name = newEducation.name;
        educationForm.level = newEducation.level;
        educationForm.start_date = newEducation.start_date;
        educationForm.end_date = newEducation.end_date;
        educationForm.description = newEducation.description;
    },
    { immediate: true },
);
</script>
<template>
    <div class="max-w-2xl mx-auto space-y-4">
        <h3 class="text-xl font-bold">Education</h3>
        <Basicinput label="School Name" v-model="educationForm.name" />
        <BasicDropdown :options="level" v-model="educationForm.level" />
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <Basicinput
                label="From"
                :type="'date'"
                v-model="educationForm.start_date"
            />
            <Basicinput
                label="To"
                :type="'date'"
                v-model="educationForm.end_date"
            />
        </div>
        <div class="">
            <label class="block text-gray-800 font-semibold text-sm"
                >description</label
            >
            <textarea
                v-model="educationForm.description"
                rows="3"
                class="w-full p-2 text-sm border"
            ></textarea>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <button
                @click="saveEdu"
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
