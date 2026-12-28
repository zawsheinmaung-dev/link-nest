<script setup>
import { computed, ref } from "vue";
import Basicinput from "../../Components/Inputs/Basicinput.vue";
import { useForm } from "@inertiajs/vue3";
defineOptions({
    name: "SkillForm",
});

const props = defineProps({
    skills: Object,
});
const emit = defineEmits(["add", "remove", "close"]);
const addSkill = useForm({
    skill: "",
});
function addSkills() {
    emit("add", addSkill);
}

function removeSkill(skill) {
    emit("remove", skill);
}
</script>
<template>
    <div class="max-w-2xl mx-auto space-y-4">
        <h3 class="text-xl font-bold">Edit Skill</h3>
        <button
            v-for="skill in skills"
            :key="skill.id"
            class="px-2 border rounded-2xl me-1 relative group cursor-pointer hover:bg-red-600 hover:text-white"
            @click="removeSkill(skill)"
        >
            <span
                class="absolute hidden group-hover:block text-sm left-0 top-full group-hover:text-red-800"
            >
                Remove
            </span>
            <p>{{ skill.skill }}</p>
        </button>
        <div class="grid grid-cols-1">
            <Basicinput
                label="Skill"
                description="Add new skills"
                v-model="addSkill.skill"
            />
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
