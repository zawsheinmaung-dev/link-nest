import { ref } from "vue";
import ReplyCommentService from "../Services/ReplyCommentService";

export default function ReplyCommentState(replyComment) {
    const replyList = ref([...replyComment]);
    async function storeReply(commentId, replyComment) {
        const res = await ReplyCommentService.store(commentId, replyComment);
        if (res.data.success) {
            replyList.value.unshift(res.data.reply);
        }
    }

    async function updateReply(commentId, replyComment) {
        const res = await ReplyCommentService.update(commentId, replyComment);
        if(res.data.success)
        {
            const reply=replyList.value.find(rp=>rp.id ===commentId)
            if(reply)
            {
                Object.assign(reply,res.data.comment)
            }
        }
    }

    async function deleteReply(commentId) {
        const res=await ReplyCommentService.delete(commentId)
        if(res.data.success)
        {
            replyList.value=replyList.value.filter(rp=>rp.id !==commentId)
        }
    }

    return {
        replyList,
        storeReply,
        updateReply,
        deleteReply
    };
}
