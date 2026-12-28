<script setup lang="ts">
import { useForm } from "@inertiajs/vue3";
import { ImagePlus } from "lucide-vue-next";
import { computed, watch } from "vue";

defineOptions({
    name: "PostForm",
});

const props = defineProps({
    user: Object,
    post:Object
});
const user = computed(() => props.user);

const postForm = useForm({
    title: "",
    description: "",
    image:""
});

const emit = defineEmits(["store",'update']);
function save() {
    if(props.post)
{
    emit('update',postForm)
}else{
    emit("store", postForm);
}
    
}

watch(()=>props.post,(newPost)=>{
    if(!newPost) return
    postForm.title=newPost.title
    postForm.description=newPost.description
},{immediate:true})
</script>

<template>
    <div class="space-y-3 border border-gray-200 p-2 rounded-2xl shadow-sm">
        <input
            type="text"
            v-model="postForm.title"
            placeholder="title"
            class="block border-0 focus:outline-none text-sm w-full"
        />
        <textarea
            v-model="postForm.description"
            class="block w-full border-0 focus:outline-none text-sm resize-none field-sizing-content"
            placeholder="Description"
        ></textarea>
        <img :src="post?.image" alt="">
        <label
            class="cursor-pointer inline-flex items-center gap-2 text-sm hover:bg-purple-100 p-2 rounded-2xl"
        >
            <input type="file" class="hidden" @change="(e)=>postForm.image =e.target.files[0]"/>
            <ImagePlus :size="18" />
            <span>Image or Video</span>
        </label>
        <button
        @click="save"
            class="block w-full bg-[#7C3AED] text-white rounded-xl py-2 hover:bg-[#6D28D9] cursor-pointer"
        >
            Post
        </button>
    </div>
</template>
