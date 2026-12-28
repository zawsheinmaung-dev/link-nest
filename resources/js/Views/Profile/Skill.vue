<script setup>
import Index from "./Index.vue";
import Mainlayout from "../Layouts/Mainlayout.vue";
import { ArrowDownToDot, Edit, PlusIcon } from "lucide-vue-next";
import { computed, ref } from "vue";
import Skillform from "./Components/Skillform.vue";
import axios from "axios";
import Modal from "../Components/Modal/Modal.vue";


defineOptions({
    name: "ProfileSkill",
    layout: [Mainlayout, Index],
});

const props = defineProps({
    user: Object,
});
const skills = ref([...props.user.profile.skills]);
const showSkillForm = ref(false);

async function addSkill(value) {
    await axios.post("skills", value);
    skills.value.push(value);
}

async function removeSkill(value) {
    await axios.delete(`skills/${value.id}`);
    skills.value=skills.value.filter((skill) => skill.id !== value.id);
}
</script>
<template>
    <div class="px-10 py-5">
        <div class="flex justify-between relative">
            <div>
                <h3 class="text-xl font-bold">Skills</h3>
                <div class="flex flex-wrap gap-1 cursor-pointer ">
                    <p
                        v-for="skill in skills"
                        :key="skill.id"
                        class="border text-center rounded-2xl px-2 hover:border-gray-300"
                    >
                        {{ skill.skill }}
                    </p>
                    <p class="text-xs" v-if="!skills.length">Not Adding Skill?</p>
                </div>
            </div>
            <button class="cursor-pointer" @click="showSkillForm = true">
                <div v-if="!skills">
                    <PlusIcon
                        :size="20"
                        :scale="2"
                        class="shrink-0 inline me-1"
                    />
                    <span class="hidden md:inline">Add</span>
                </div>
                <div v-else>
                    <Edit :size="20" :scale="2" class="shrink-0 inline me-1" />
                    <span class="hidden md:inline">Edit</span>
                </div>
            </button>
        </div>
        <Modal :show="showSkillForm" @close="showSkillForm=false">
            <Skillform
                    @add="addSkill"
                    @remove="removeSkill"
                    @close="showSkillForm = false"
                    :skills="skills"
                />
        </Modal>
    </div>
</template>
