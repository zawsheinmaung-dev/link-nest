<script setup>
import Basicinput from "../../Components/Inputs/Basicinput.vue";
import BasicDropdown from "../../Components/Inputs/BasicDropdown.vue";
import { useForm } from "@inertiajs/vue3";
import { watch } from "vue";
defineOptions({
    name: "ProjectForm",
});

const props = defineProps({
    selectProject: Object,
    status: Array,
});
const emit = defineEmits(["store", "update", "close"]);

const projectForm = useForm({
    project_name: "",
    start_time: "",
    end_time: "",
    project_url: "",
    github_url: "",
    role: "",
    status: "",
});

function savePorject() {
    if (props.selectProject) {
        emit("update", projectForm);
    } else {
        emit("store", projectForm);
    }
}

watch(
    () => props.selectProject,
    (newSelectproject) => {
        if (!newSelectproject) return;
        projectForm.project_name = newSelectproject.project_name;
        projectForm.start_time = newSelectproject.start_time;
        projectForm.end_time = newSelectproject.end_time;
        projectForm.project_url = newSelectproject.project_url;
        projectForm.github_url = newSelectproject.github_url;
        projectForm.role = newSelectproject.role;
        projectForm.status = newSelectproject.status;
    },
    { immediate: true },
);
</script>
<template>
    <div class="max-w-2xl mx-auto space-y-4">
        <h3 class="text-xl font-bold mb-4">Project</h3>
        <Basicinput label="Project Name" v-model="projectForm.project_name" />
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <Basicinput
                label="Start Date"
                type="date"
                v-model="projectForm.start_time"
            />
            <Basicinput
                label="End Date"
                type="date"
                v-model="projectForm.end_time"
            />
        </div>
        <Basicinput label="Project Url" v-model="projectForm.project_url" />
        <Basicinput label="Github Url" v-model="projectForm.github_url" />
        <Basicinput label="Role" v-model="projectForm.role" />
        <BasicDropdown
            label="Status"
            :options="status"
            v-model="projectForm.status"
        />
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
