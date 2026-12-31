<script setup>
import { Send } from "lucide-vue-next";
import { ref, watch } from "vue";

defineOptions({
    name: "CommentForm",
});
const props = defineProps({
    comment: String,
});
const commentText = ref(props?.comment ?? "");
const emit = defineEmits(["store", "update"]);

function submitComment() {
    if (props.comment) {
        emit("update", commentText.value);
    } else {
        emit("store", commentText.value);
    }
}

watch(()=>props.comment,(newComment)=>{
    if(!newComment) return
    commentText.value=newComment
})
</script>
<template>
    <div class="w-full flex items-center gap-2 mt-3">
        <input
            type="text"
            v-model="commentText"
            placeholder="Write a comment?"
            class="w-full border border-gray-100 shadow px-3 py-2 rounded-4xl focus:outline-none text-sm text-gray-500"
            @keyup.enter="submitComment"
        />

        <Send :size="16" class="cursor-pointer" @click="submitComment" />
    </div>
</template>
