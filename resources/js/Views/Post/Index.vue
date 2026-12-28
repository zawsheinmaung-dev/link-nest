<script setup>
import { router } from "@inertiajs/vue3";
import Mainlayout from "../Layouts/Mainlayout.vue";
import Postscard from "./Components/Postscard.vue";
import { ref } from "vue";
import axios from "axios";
import Modal from "../Components/Modal/Modal.vue";
import PostForm from "./Components/PostForm.vue";
import usePosts from "../../composables/post.js";

defineOptions({
    name: "PostIndex",
    layout: Mainlayout,
});

const props = defineProps({
    user: Object,
    posts: Object,
});

const postState=usePosts(props.posts.data)
const postsList = postState.postList;
const showPostForm = ref(false);
const editPost=ref(null)

async function savePost(value) {
    
    await postState.storePost(value)
    value.reset()
    showPostForm.value=false
}

function postEdit(value) {
editPost.value=value
showPostForm.value=true
    
}

async function updatePost(value) {
    
    await postState.updatePost(editPost.value.id,value)
    showPostForm.value=false
}

async function deletePost(postId) {
    console.log(postId);
    await postState.deletePost(postId)
    
}

async function likePost(value) {
    try {
        const res = await axios.post(`post/${value}/like`);
        if (res.data.success) {
            const post = postsList.value.find((post) => post.id === value);
            if (post) {
                post.is_Like = true;
                post.likes_count++;
            }
        }
    } catch (error) {}
}

async function unlikePost(value) {
    try {
        const res = await axios.delete(`post/${value}/unlike`);

        if (res.data.success) {
            const post = postsList.value.find((post) => post.id === value);
            if (post) {
                post.is_Like = false;
                post.likes_count--;
            }
        }
    } catch (error) {}
}

async function storeComment(value) {
    const res = await axios.post(`post/${value.postId}/comment`, {
        comment: value.comment,
    });
    if (res.data.success) {
        const post = postsList.value.find((post) => post.id === value.postId);
        if (post) {
            post.comments.unshift(res.data.comment);
            post.comments_count++;
        }
    }
}

async function updateComment(value) {
    const res = await axios.post(`post/${value.commentId}/update`, {
        comment: value.comment,
    });
    if (res.data.success) {
        const post = postsList.value.find((post) => post.id === value.postId);
        const comment =
            post.comments.find((com) => com.id === value.commentId) ??
            post.comments
                .flatMap((com) => com.replies)
                .find((rp) => rp.id === value.commentId);
        if (comment) {
            Object.assign(comment, res.data.comment);
        }
    }
}

async function deleteComment(value) {
    const res = await axios.delete(`comment/${value.commentId}/delete`);
    if (res.data.success) {
        const post = postsList.value.find((post) => post.id === value.postId);
        if (post) {
            const commentIndex = post.comments.findIndex(
                (com) => com.id == value.commentId,
            );
            if (commentIndex !== -1) {
                post.comments.splice(commentIndex, 1);
                post.comments.comments_count--;
            } else {
                const replyIndex = post.comments
                    .flatMap((com) => com.replies)
                    .findIndex((rp) => rp.id === value.commentId);
                if (replyIndex !== -1) {
                    
                }
            }
        }
    }
}

async function replyComment(value) {
    const res = await axios.post(`post/${value.commentId}/comment-reply`, {
        comment: value.comment,
    });
    if (res.data.success) {
        const post = postsList.value.find(
            (post) => post.id === value.postId,
        );
        if (post) {
            const comment = post.comments.find(
                (com) =>com.id === value.commentId,
            );
            if (comment) {
                comment.replies.unshift(res.data.reply);
            }
        }
    }
}

async function likeComment(value) {
    const res = await axios.post(`comment/${value.commentId}/like`);
    if (res.data.success) {
        const post = postsList.value.find((post) => post.id === value.postId);
        if (post) {
            const comment = post.comments.find(
                (com) => com.id === value.commentId,
            );
            if (comment) {
                comment.is_like = true;
            }
        }
    }
}

async function unLikeComment(value) {
    const res = await axios.delete(`comment/${value.commentId}/unlike`);
    if (res.data.success) {
        const post = postsList.value.find((post) => post.id === value.postId);
        if (post) {
            const comment = post.comments.find(
                (com) => com.id === value.commentId,
            );
            if (comment) {
                comment.is_like = false;
            }
        }
    }
}

</script>
<template>
    <div class="space-y-4">
        <div class="border border-gray-200 p-3 rounded-2xl shadow-sm">
            <div class="flex items-center gap-3">
                <img
                    :src="user?.profile?.pic"
                    alt=""
                    class="inline-block w-10 h-10 rounded-full border"
                />
                <input
                readonly
                    type="text"
                    placeholder="What's on your mind?"
                    class="flex-1 bg-gray-100 rounded-4xl text-sm px-4 py-3 outline-none shadow-sm"
                    @click="showPostForm = true"
                />
            </div>
            <Modal :show="showPostForm" @close="showPostForm = false">
                <PostForm @store="savePost" @update="updatePost" :post="editPost"/>
            </Modal>
        </div>
        <div class="flex flex-col gap-4">
            <Postscard
                v-for="post in postsList"
                :key="post.id"
                :post="post"
                @like="likePost"
                @edit-post="postEdit"
                @unlike="unlikePost"
                @store-comment="storeComment"
                @update-comment="updateComment"
                @delete-comment="deleteComment"
                @reply-comment="replyComment"
                @like-comment="likeComment"
                @un-like-comment="unLikeComment"
                @delete-post="deletePost"
            />
        </div>
    </div>
</template>
