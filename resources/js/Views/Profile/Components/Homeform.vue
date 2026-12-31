<script setup>
import { useForm } from "@inertiajs/vue3";
import Basicinput from "../../Components/Inputs/Basicinput.vue";
import { watch } from "vue";

defineOptions({
    name: "HomeForm",
});
const props = defineProps({
    profile: Object,
});

const emit = defineEmits(["save", "close"]);
const homeForm = useForm({
    name: "",
    location: "",
    website: "",
    bio: "",
    pic:""
});
watch(
    () => props.profile,
    (newProfile) => {
        if (!newProfile) return;
        homeForm.name = newProfile.name ?? "";
        homeForm.location = newProfile.location ?? "";
        homeForm.website = newProfile.website ?? "";
        homeForm.bio = newProfile.bio ?? "";
    },
    { immediate: true, deep: true },
);

function saveForm() {
    emit("save", homeForm);
}
</script>
<template>
    <div class="w-full space-y-4">
        <h3 class="text-xl font-bold ">Edit</h3> {{ profile.bio }}
        <label class="flex flex-col items-center cursor-pointer gap-2">
            <div class="m-auto w-20 h-20 rounded-full border overflow-hidden">
                <img class="inline h-full w-full" :src="profile?.pic"/>
            </div>
            <span class="">change profile</span>
            <input type="file" @change="(e)=>homeForm.pic =e.target.files[0]" class="hidden" />
        </label>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <Basicinput
                label="Name"
                description="Enter Your Display Name"
                v-model="homeForm.name"
            />
            <Basicinput
                label="Location"
                description="Add Your Current Location"
                v-model="homeForm.location"
            />
            <Basicinput
                label="Website"
                description="Add Your Profo"
                v-model="homeForm.website"
            />
        </div>
        <div class="">
            <label class="block text-gray-800 font-semibold text-sm">Bio</label>
            <textarea
                v-model="homeForm.bio"
                rows="3"
                class="w-full p-2 text-sm border border-gray-300 rounded-2xl focus:outline-none"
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
