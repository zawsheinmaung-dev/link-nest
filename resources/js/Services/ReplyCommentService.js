import axios from "axios";

const ReplyCommentService = {
    store(commentId, reply) {
        return axios.post(`comment/${commentId}/comment-reply`, {
            comment: reply,
        });
    },
    update(commentId, reply) {
        return axios.post(`post/${commentId}/update`, { comment: reply });
    },
    delete(commentId)
    {
        return axios.delete(`comment/${commentId}/delete`)
    }
};

export default ReplyCommentService;
