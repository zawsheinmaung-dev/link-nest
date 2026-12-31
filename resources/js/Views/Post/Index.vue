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

const postState = usePosts(props.posts.data);
const postsList = postState.postList;
const showPostForm = ref(false);
const editPost = ref(null);

async function savePost(value) {
    await postState.storePost(value);
    value.reset();
    showPostForm.value = false;
}

function postEdit(value) {
    editPost.value = value;
    showPostForm.value = true;
}

async function updatePost(value) {
    await postState.updatePost(editPost.value.id, value);
    showPostForm.value = false;
}

async function deletePost(postId) {
    await postState.deletePost(postId);
}

async function likePost(postId) {
    await postState.likePost(postId)
}

async function unlikePost(postId) {
    await postState.unlikePost(postId)
}



function increaseCommentCount(postId) {
    const post = postsList.value.find((pos) => pos.id === postId);
    if (post) {
        post.comments_count++;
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
                <PostForm
                    @store="savePost"
                    @update="updatePost"
                    :post="editPost"
                />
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
                @comment-created="increaseCommentCount"
                @delete-post="deletePost"
            />
        </div>
    </div>
</template>
