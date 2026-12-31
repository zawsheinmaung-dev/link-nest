<script setup>
import Mainlayout from "../Layouts/Mainlayout.vue";
import Postscard from "./Components/Postscard.vue";
import { onMounted, onUnmounted, ref } from "vue";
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
const nextPageUrl = ref(props.posts.next_page_url);
const loading = ref(false);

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
    await postState.likePost(postId);
}

async function unlikePost(postId) {
    await postState.unlikePost(postId);
}

async function loadMorePosts() {
    console.log('next page url',nextPageUrl.value);
    
    if (!nextPageUrl.value || loading.value) return;
    loading.value = true;
    try {
        const res = await postState.loadMore(nextPageUrl.value);
        nextPageUrl.value = res.data.next_page_url;
    } catch (error) {
        console.log(error);
    } finally {
        loading.value = false;
    }
}

function handleScole() {
    const scolePosition = window.innerHeight + window.scrollY;
    const pageHight = document.documentElement.scrollHeight;
    if (scolePosition >= pageHight - 200) {
        loadMorePosts();
    }
}

onMounted(() => {
    window.addEventListener("scroll", handleScole);
});

onUnmounted(() => {
    window.removeEventListener("scroll", handleScole);
});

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
        <div v-if="loading" class="text-center py-4">
            loading more posts
        </div>
        <div v-if="!nextPageUrl && postsList.length" class="text-center py-4 text-gray-500">
            no more posts
        </div>
    </div>
</template>
