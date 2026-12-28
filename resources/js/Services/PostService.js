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
        console.log(id);
        
        return axios.delete(`posts/${id}`)
    }
}

export default PostService