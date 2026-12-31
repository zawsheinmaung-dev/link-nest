<script setup>
import { ref } from "vue";
import CommentForm from "./CommentForm.vue";
import { Edit2, Trash2 } from "lucide-vue-next";
import CommentState from "../../../../composables/CommentState";
import ReplyComment from "../Comment/CommentReply.vue";
import { isOwner } from "../../../../composables/ownerCheck";
defineOptions({
    name: "CommentCard",
});

const props = defineProps({
    comments: Object,
    postId: Number,
    comment_count: Number,
});
const commentState = CommentState(props.comments);
const commentsList = commentState.commentList;
const emit = defineEmits(["commentCreated"]);
const selectedComment = ref(null);
const selectEditComment = ref(null);
const showReplyComment = ref(false);
const { owner } = isOwner();

async function sumbitComment(value) {
    selectEditComment.value = null;
    const res = await commentState.storeComment(props.postId, value);
    if (res.data.success) {
        emit("commentCreated");
    }
}

function editComment(comment) {
    selectEditComment.value = comment;
}

async function updateComment(comment) {
    const res = await commentState.updateComment(
        selectEditComment.value.id,
        comment,
    );
    if (res.data.success) {
        selectEditComment.value = null;
    }
}

async function commentDelete(comment) {
    await commentState.deleteComment(comment.id);
}

function commentReply(comment) {
    selectedComment.value = comment;
}

async function commentLike(comment) {
    if (comment.is_like) {
        await commentState.unLikeComment(comment.id);
    } else {
        await commentState.likeComment(comment.id);
    }
}
</script>
<template>
    <div>
        <div v-if="commentsList?.length" class="space-y-2">
            <div
                v-for="comment in commentsList"
                :key="comment.id"
                class="border flex justify-between items-start border-gray-200 shadow rounded-2xl px-3 py-2"
            >
                <div class="flex-1">
                    <div class="flex gap-2 items-center">
                        <img
                            :src="comment?.user?.profile?.pic"
                            alt=""
                            class="w-6 h-6 rounded-full border"
                        />
                        <span>{{ comment?.user?.name }}</span>
                    </div>

                    <p>{{ comment?.comment }}</p>
                    <span class="text-xs font-thin">{{
                        new Date(comment?.created_at).toLocaleTimeString()
                    }}</span>

                    <div>
                        <ReplyComment
                            :replies="comment?.replies ?? []"
                            :select-comment="comment"
                            @close="selectedComment = null;showReplyComment=false"
                            :is-reply="selectedComment?.id === comment?.id"
                        />
                    </div>
                    <div class="flex gap-4 text-xs text-gray-500 mt-2">
                        <button
                            @click="commentLike(comment)"
                            class="cursor-pointer hover:text-red-500"
                            :class="{ 'text-red-500': comment?.is_like }"
                        >
                            Like
                        </button>

                        <button
                            class="cursor-pointer hover:text-blue-500"
                            @click="commentReply(comment)"
                        >
                            Reply
                        </button>
                    </div>
                </div>
                <div v-if="owner(comment.user)" class="flex gap-2">
                    <button
                        class="hover:text-green-300"
                        @click="editComment(comment)"
                    >
                        <Edit2 :size="16" />
                    </button>
                    <button
                        class="hover:text-red-600"
                        @click="commentDelete(comment)"
                    >
                        <Trash2 :size="16" />
                    </button>
                </div>
            </div>
        </div>

        <CommentForm
            :comment="selectEditComment?.comment"
            @store="sumbitComment"
            @update="updateComment"
        />
    </div>
</template>
