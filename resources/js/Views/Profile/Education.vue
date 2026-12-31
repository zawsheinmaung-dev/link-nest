<script setup>
import { computed, ref } from "vue";
import Mainlayout from "../Layouts/Mainlayout.vue";
import Index from "./Index.vue";
import { Edit, Pen, Trash2 } from "lucide-vue-next";
import EducationForm from "./Components/EducationForm.vue";
import axios from "axios";
import Modal from "../Components/Modal/Modal.vue";

defineOptions({
    name: "Education",
    layout: [Mainlayout, Index],
});

const props = defineProps({
    user: Object,
    level: Object,
    isOwner:Boolean
});

const educations = ref([...props.user.profile.educations]);
const showEducationForm = ref(false);
const selectEducation = ref(null);

async function storeEducation(value) {
    console.log(value);
    
    await axios
        .post("educations", value)
        .then((res) => {
            if (res.data.success) {
                educations.value.push(res.data.education);
                value.reset();
            }
        })
        .catch((res) => {
            console.log(res);
        });
}

async function updateEducation(value) {
    await axios
        .put(`/educations/${selectEducation.value.id}`, value)
        .then((res) => {
            if (res.data.success) {
                const findIndex = educations.value.findIndex(
                    (ind) => ind.id === selectEducation.value.id,
                );
                educations.value[findIndex] = res.data.education;
            }
        })
        .catch((res) => {
            console.log(res);
        });
}

async function deleteEducation(id) {
    if (!confirm("Are u sure delete?")) return;
    await axios
        .delete(`/educations/${id}`)
        .then((res) => {
            if (res.data.success) {
                educations.value = educations.value.filter(
                    (edu) => edu.id !== id,
                );
            }
        })
        .catch((res) => {
            console.log(res);
        });
}

function addEducation() {
    showEducationForm.value = true;
    selectEducation.value = null;
}

function editEducation(education) {
    selectEducation.value = education;
    showEducationForm.value = true;
}
</script>
<template>
    <div class="px-10 py-5">
        <div>
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-bold">Education</h3>
                <button class="cursor-pointer" @click="addEducation" v-if="isOwner">
                    <div>
                        <Pen :size="20" class="shrink-0 inline me-1" />
                        <span class="hidden md:inline">Add</span>
                    </div>
                </button>
            </div>
            <div>
                <div
                    class="flex flex-col sm:flex-row justify-between items-start border-gray-100 hover:shadow-md transition-shadow rounded-2xl p-4"
                    v-for="education in educations"
                    :key="education.id"
                >
                    <div class="space-y-3">
                        <p class="font-bold">
                            {{ education?.name }}
                        </p>
                        <p class="space-x-3">
                            <span class="font-bold">Start Date</span
                            ><span>{{ education.start_date }}</span>
                        </p>
                        <p class="space-x-3">
                            <span class="font-bold">End Date</span
                            ><span>{{ education?.end_date ?? "current" }}</span>
                        </p>
                        <p class="space-x-3">
                            <span class="block font-bold">Desc</span
                            ><span class="text-md">{{
                                education?.description
                            }}</span>
                        </p>
                    </div>
                    <div class="space-x-2">
                        <button
                            @click="editEducation(education)"
                            class="cursor-pointer"
                        >
                            <div>
                                <Edit :size="20" class="shrink-0 inline me-1" />
                                <span class="hidden md:inline">Edit</span>
                            </div>
                        </button>
                        <button
                            @click="deleteEducation(education.id)"
                            class="cursor-pointer hover:bg-red-500 p-2 rounded-2xl"
                        >
                            <div>
                                <Trash2
                                    :size="20"
                                    class="shrink-0 inline me-1"
                                />
                                <span class="hidden md:inline">Delete</span>
                            </div>
                        </button>
                    </div>
                </div>
                <p class="text-xs" v-if="!educations.length">
                    Not Adding educations?
                </p>
            </div>
        </div>
        <Modal :show="showEducationForm" @close="showEducationForm = false">
            <EducationForm
                @store="storeEducation"
                @update="updateEducation"
                @close="showEducationForm = false"
                :level="level"
                :education="selectEducation"
            />
        </Modal>
    </div>
</template>
