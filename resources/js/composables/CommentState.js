import { ref } from "vue";
import CommentService from "../Services/CommentService";

export default function CommentState(comments) {
    const commentList = ref([...comments]);

    async function storeComment(post, comment) {
        const res = await CommentService.store(post, comment);
        if (res.data.success) {
            commentList.value.unshift(res.data.comment);
        }
        return res;
    }

    async function updateComment(commentId, comment) {
        const res = await CommentService.update(commentId, comment);
        if (res.data.success) {
            const comment = commentList.value.find(
                (com) => com.id === commentId,
            );
            if (comment) {
                Object.assign(comment, res.data.comment);
            }
        }
        return res;
    }

    async function deleteComment(commentId) {
        const res = await CommentService.delete(commentId);
        if (res.data.success) {
            commentList.value = commentList.value.filter(
                (com) => com.id !== commentId,
            );
        }
    }

async function likeComment(commentId) {
    const res =await CommentService.likeComment(commentId)
    if(res.data.success)
    {
        const comment=commentList.value.find(com=>com.id ===commentId)
        if(comment)
        {
            comment.is_like=true
        }
    }
}

async function unLikeComment(commentId) {
    const res =await CommentService.unlikeComment(commentId)
    if(res.data.success)
    {
        const comment=commentList.value.find(com=>com.id ===commentId)
        if(comment)
        {
            comment.is_like=false
        }
    }
}

    return {
        commentList,
        storeComment,
        updateComment,
        deleteComment,
        likeComment,
        unLikeComment
    };
}
