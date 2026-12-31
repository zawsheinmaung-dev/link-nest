<script setup>
import {  Edit, Pen, Trash, Trash2 } from "lucide-vue-next";
import Mainlayout from "../Layouts/Mainlayout.vue";
import Index from "./Index.vue";
import { ref } from "vue";
import Experienceform from "./Components/Experienceform.vue";
import axios from "axios";
import Modal from "../Components/Modal/Modal.vue";

defineOptions({
    name: "Experience",
    layout: [Mainlayout, Index],
});

const props = defineProps({
    user: Object,
    isOwner:Boolean
});

const expleriences = ref([...props.user.profile.experiences] ??[]);
const showExperienceForm = ref(false);
const selectedExp = ref(null);

async function saveExp(value) {
    console.log(value);
    await axios
        .post("experiences", value)
        .then((res) => {
            expleriences.value.push(res.data.experience);
        })
        .catch((res) => {
            console.log(res);
        });
}

async function updateExp(value) {
    await axios
        .put(`/experiences/${selectedExp.value.id}`, value)
        .then((res) => {
            const findIndex = expleriences.value.findIndex(
                (exp) => exp.id === selectedExp.value.id,
            );
            expleriences.value[findIndex] = res.data.experience;
        })
        .catch((res) => {
            console.log(res);
        });
}

async function deleteExp(id) {
    if (!confirm("Sucre to delete this?")) return;
    await axios
        .delete(`/experiences/${id}`)
        .then((res) => {
            expleriences.value = expleriences.value.filter(
                (exp) => exp.id !== id,
            );
        })
        .catch((res) => {
            console.log(res);
        });
}

function addExp() {
    showExperienceForm.value = true;
    selectedExp.value = null;
}

function editExp(exp) {
    selectedExp.value = exp;
    showExperienceForm.value = true;
}
</script>
<template>
    <div class="px-10 py-5">
        <div class="flex justify-between items-center">
            <h3 class="text-xl font-bold">Experiences</h3>
            <button class="cursor-pointer" @click="addExp" v-if="isOwner">
                <div>
                    <Pen :size="20" class="shrink-0 inline me-1" />
                    <span class="hidden md:inline">Add</span>
                </div>
            </button>
        </div>

        <div class="space-y-3">
            <div
                class="flex flex-col sm:flex-row justify-between items-start sm:items-start hover:shadow-md shadow p-4 rounded-2xl transition-shadow"
                v-for="experience in expleriences"
                :key="experience.id"
            >
                <div class="space-y-3">
                    <p class="font-bold">
                        <span class="font-bold">Company Name: </span
                        >
                        <span>{{ experience?.company_name }}</span>
                    </p>
                    <p>
                        <span class="font-bold">Start Date: </span
                        ><span> {{ new Date(experience?.start_date).toDateString() }}</span>
                    </p>
                    <p >
                        <span class="font-bold">End Date: </span
                        ><span>{{ new Date(experience?.end_date).toDateString()}}</span>
                    </p>
                    <p>
                        <span class="block font-bold">Desc</span
                        ><span class="text-sm">{{
                            experience?.description
                        }}</span>
                    </p>
                </div>
                <div class="space-x-2">
                    <button class="cursor-pointer" @click="editExp(experience)">
                        <div>
                            <Edit :size="20" class="shrink-0 inline me-1" />
                            <span class="hidden md:inline">Edit</span>
                        </div>
                    </button>
                    <button
                        class="cursor-pointer hover:bg-red-500 p-2 rounded-2xl"
                        @click="deleteExp(experience.id)"
                    >
                        <div>
                            <Trash2 :size="20" class="shrink-0 inline me-1" />
                            <span class="hidden md:inline">Delete</span>
                        </div>
                    </button>
                </div>
            </div>
            <p class="text-xs" v-if="!expleriences.length">
                Not Adding Experiences?
            </p>
        </div>
        <Modal :show="showExperienceForm" @close="showExperienceForm = false">
            <Experienceform
                @save="saveExp"
                @update="updateExp"
                @close="showExperienceForm = false"
                :experience="selectedExp"
            />
        </Modal>
    </div>
</template>
