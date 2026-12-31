<script setup>
import { Edit, Pen, Trash2 } from "lucide-vue-next";
import Mainlayout from "../Layouts/Mainlayout.vue";
import Index from "./Index.vue";
import { ref } from "vue";
import Projectform from "./Components/Projectform.vue";
import axios from "axios";
import Modal from "../Components/Modal/Modal.vue";

defineOptions({
    name: "Project",
    layout: [Mainlayout, Index],
});

const props = defineProps({
    user: Object,
    status: Array,
    isOwner:Boolean
});

const showProjectForm = ref(false);
const projects = ref([...props.user.profile.projects]);
const selectProject = ref(null);

function addProject() {
    showProjectForm.value = true;
    selectProject.value = null;
}

function editProject(project) {
    selectProject.value = project;
    showProjectForm.value = true;
}

async function storePorject(value) {
    await axios
        .post("projects", value)
        .then((res) => {
            if (res.data.success) {
                projects.value.push(res.data.project);
                value.reset()
            }
        })
        .catch((res) => {
            console.log(res);
        });
}

async function updateProject(value) {
    await axios
        .put(`projects/${selectProject.value.id}`, value)
        .then((res) => {
            if (res.data.success) {
                const fineIndex = projects.value.findIndex(
                    (pj) => pj.id === selectProject.value.id,
                );
                projects.value[fineIndex] = res.data.project;
                showProjectForm.value=false
            }
        })
        .catch((res) => {
            console.log(res);
        });
}

async function deleteProject(id) {
    if (!confirm("Are u sure to delete?")) return;
    await axios
        .delete(`projects/${id}`)
        .then((res) => {
            if (res.data.success) {
                projects.value = projects.value.filter((pj) => pj.id !== id);
            }
        })
        .catch((res) => {
            console.log(res);
        });
}
</script>
<template>
    <div class="px-10 py-5">
        <div>
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-bold">Project</h3>
                <button class="cursor-pointer" @click.prevent="addProject"  v-if="isOwner">
                    <div>
                        <Pen :size="20" class="shrink-0 inline me-1" />
                        <span class="hidden md:inline">Add</span>
                    </div>
                </button>
            </div>
            <div>
                <div
                    class="flex justify-between items-center space-x-3 space-y-3 border-gray-100 hover:shadow-md transition-shadow-xl shadow p-2 rounded-2xl m-2"
                    v-for="project in projects"
                    :key="project.id"
                >
                    <div class="space-y-3">
                        <p class="font-bold">
                            {{ project?.project_name }}
                        </p>
                        <p class="space-x-3">
                            <span class="font-bold">Start Date</span
                            ><span>{{ project?.start_time }}</span>
                        </p>
                        <p class="space-x-3">
                            <span class="font-bold">End Date</span
                            ><span>{{ project?.end_time ?? "current" }}</span>
                        </p>
                        <!-- <p class="space-x-3">
                            <span class="block font-bold">Desc</span
                            ><span class="text-md">{{
                                education?.description
                            }}</span>
                        </p> -->
                    </div>
                    <div class="space-x-2">
                        <button
                            @click="editProject(project)"
                            class="cursor-pointer"
                        >
                            <div>
                                <Edit :size="20" class="shrink-0 inline me-1" />
                                <span class="hidden md:inline">Edit</span>
                            </div>
                        </button>
                        <button
                            @click="deleteProject(project.id)"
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
            </div>
            <p class="text-xs" v-if="!projects.length">Not having project?</p>
        </div>
            <Modal
                :show="showProjectForm" @close="showProjectForm=false"
            >
                <Projectform
                    @store="storePorject"
                    @update="updateProject"
                    @close="showProjectForm = false"
                    :status="status"
                    :select-project="selectProject"
                />
            </Modal>
    </div>
</template>
