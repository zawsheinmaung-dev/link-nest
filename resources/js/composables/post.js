import { ref } from "vue";
import PostService from "../Services/PostService";

export default function usePosts(posts) {
    const postList = ref([...posts]);

    async function storePost(post) {
        const formData = new FormData();
        Object.entries(post.data()).forEach(([key, value]) => {
            formData.append(key, value);
        });
        const res = await PostService.store(formData);
        if (res.data.success) {
            postList.value.unshift(res.data.post);
        }
    }

    async function updatePost(id,post) {
        const formData = new FormData();
        Object.entries(post.data()).forEach(([key, value]) => {
            formData.append(key, value);
        });
        
        const res=await PostService.update(id,formData)
        if(res.data.success)
        {
            const postIndex=postList.value.findIndex(pos=>pos.id ===id)
            if(postIndex !== -1)
            {
                postList.value[postIndex]=res.data.post
            }
        }
    }

    async function deletePost(id) {
        const res=await PostService.delete(id)
        if(res.data.success)
        {
            postList.value=postList.value.filter(pos=>pos.id !== id)
        }
    }

    async function likePost(postId) {
        const res=await PostService.likePost(postId)
        if(res.data.success)
        {
            const post=postList.value.find(pos=>pos.id ===postId)
            if (post) {
                post.is_Like = true;
                post.likes_count ++;
            }
        }
    }

    async function unlikePost(postId) {
        const res=await PostService.unlikePost(postId)
        if(res.data.success)
        {
            const post=postList.value.find(pos=>pos.id ===postId)
            if (post) {
                post.is_Like = false;
                post.likes_count --;
            }
        }
    }
    
    async function loadMore(url) {
        const res=await PostService.loadMore(url)
        if(res.data.data.length >0)
        {
            postList.value.push(...res.data.data)            
        }
        return res
    }

    return {
        postList,
        storePost,
        updatePost,
        deletePost,
        likePost,
        unlikePost,
        loadMore
    };
}
