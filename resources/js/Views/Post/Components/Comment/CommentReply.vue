<script setup>
import { Edit2, Trash2, X } from "lucide-vue-next";
import CommentForm from "./CommentForm.vue";
import ReplyCommentState from "../../../../composables/ReplyCommentState";
import { ref } from "vue";
import { isOwner } from "../../../../composables/ownerCheck";

defineOptions({
    name: "CommentReply",
});

const props = defineProps({
    selectComment: Object,
    replies: Object,
    isReply:Boolean
});
const emit = defineEmits(["close"]);
const { owner } = isOwner();
const replyCommentState = ReplyCommentState(props.replies);
const commentReply = replyCommentState.replyList;
const commentReplyEdit = ref(null);

async function storeReply(comment) {
    await replyCommentState.storeReply(props.selectComment.id, comment);
}

function editReply(replyComment)
{
    commentReplyEdit.value=replyComment
}
async function updateReply(replyComment) {
    await replyCommentState.updateReply(commentReplyEdit.value.id,replyComment)
}

async function deleteReply(reply) {
    await replyCommentState.deleteReply(reply.id)
}
</script>
<template>
    <div
        v-show="commentReply.length"
        class="border-l-2 border-gray-300 ms-6 ps-6 py-2"
    >
        <div
            v-for="reply in commentReply"
            :key="reply.id"
            class="flex justify-between items-start gap-3 mb-3 py-2 rounded-2xl"
        >
            <div>
                <div class="flex gap-2 items-center">
                    <img
                        :src="reply?.user?.profile?.pic"
                        alt=""
                        class="w-6 h-6 rounded-full border"
                    />
                    <span>{{ reply?.user?.name }}</span>
                </div>

                <p>{{ reply.comment }}</p>
            </div>
            <div v-if="owner(reply?.user)" class="flex gap-2 shrink-0">
                <button class="hover:text-green-300" @click="editReply(reply)">
                    <Edit2 :size="16" />
                </button>
                <button class="hover:text-red-600" @click="deleteReply(reply)">
                    <Trash2 :size="16" />
                </button>
            </div>
        </div>
        
    </div>
    <div v-if="isReply" class="bg-purple-50 rounded-2xl p-3 mt-3 shadow-sm">
            <div class="text-sm text-gray-600">
                <div class="flex justify-between">
                    <p>
                        Reply to:
                        <span class="font-bold">{{
                            selectComment?.user?.name
                        }}</span>
                    </p>
                    <button @click="emit('close')">
                        <X :size="16" />
                    </button>
                </div>
                <CommentForm :comment="commentReplyEdit?.comment" @store="storeReply" @update="updateReply" />
            </div>
        </div>
</template>
