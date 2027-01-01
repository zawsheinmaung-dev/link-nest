import axios from "axios"

const PostService={
    store(post){
        return axios.post('posts',post)
    },

    update(id,post){
        return axios.put(`posts/${id}`,post)
    },
    delete(id)
    {
        return axios.delete(`posts/${id}`)
    },
    likePost(postId)
    {
        return axios.post(`post/${postId}/like`)
    },
    unlikePost(postId)
    {
        return axios.delete(`post/${postId}/unlike`)
    },
    loadMore(url)
    {
        return axios.get(url,{
            headers:{
                 "X-Requested-With": "XMLHttpRequest",
                  "X-Load-More": "true",
                Accept:"application/json"
            }
        })
    }
}

export default PostService