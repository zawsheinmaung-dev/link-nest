<script setup>
import { ArrowDownToDot, Edit } from "lucide-vue-next";
import Mainlayout from "../Layouts/Mainlayout.vue";
import Index from "./Index.vue";
import Homeform from "./Components/Homeform.vue";
import { computed, ref } from "vue";
import axios from "axios";
import Modal from "../Components/Modal/Modal.vue";

defineOptions({
    name: "ProfileHome",
    layout: [Mainlayout, Index],
});

const props = defineProps({
    user: Object,
    isOwner:Boolean
});
const profile = computed(() => props.user.profile);
const showHomeForm = ref(false);

async function saveHomeForm(value) {
console.log(value.pic);
const formData=new FormData()
Object.entries(value.data()).forEach(([key,value])=>{
    formData.append(key,value)
    
})
    await axios
        .put("profiles", formData,{
            headers:{
                'Content-Type':'multipart/form-data'
            }
        })
        .then((res) => {
            if (res.data.success) {
                value.reset();
                showHomeForm.value = false;
            }
        })
        .catch((res) => {
            console.log(res);
        });
}
</script>
<template>
    <div class="px-10 py-5">
        <div class="flex justify-between items-center relative">
            <div class="min-w-0">
                <h3 class="text-xl font-bold">About</h3>
                <p class="text-xs">
                    {{ profile?.bio || "Not showing about u?" }}
                </p>
            </div>
            <button class="cursor-pointer rounded-xl px-2 py-1.5 hover:bg-[#EDE9FE]" @click="showHomeForm = true" v-if="isOwner">
                <Edit :size="20" :scale="2" class="shrink-0 inline me-1" />
                <span class="hidden md:inline">Edit</span>
            </button>
        </div>
        <Modal :show="showHomeForm" @close="showHomeForm =false">
            <Homeform @save="saveHomeForm" @close="showHomeForm =false" :profile="profile"/>
        </Modal>
    </div>
</template>

<style scoped>
.modal-enter-active,
.modal-leave-active {
    transition: opacity 0.2s ease;
}

.modal-enter-from,
.modal-leave-to {
    opacity: 0;
}
</style>
