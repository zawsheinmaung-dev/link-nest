import axios from "axios"

const CommentService={
    store(post,comment)
    {
        return axios.post(`post/${post}/comment`,{comment:comment})
    },
    update(commentId,comment)
    {
        return axios.post(`post/${commentId}/update`,{comment:comment})
    },
    delete(commentId)
    {
        return axios.delete(`comment/${commentId}/delete`)    
    },
    likeComment(commentId)
    {
        return axios.post(`comment/${commentId}/like`)
    },
    unlikeComment(commentId)
    {
        return axios.delete(`comment/${commentId}/unlike`)
    }
}

export default CommentService