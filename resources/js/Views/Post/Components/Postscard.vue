<script setup>
import { Link, router } from "@inertiajs/vue3";
import axios from "axios";
import {
    Edit2,
    Heart,
    LucideCommand,
    MessageCircle,
    Send,
    Trash2,
    X,
} from "lucide-vue-next";
import { ref, watch } from "vue";
import { isOwner } from "../../../composables/ownerCheck";
import CommentCard from "./Comment/CommentCard.vue";

defineOptions({
    name: "PostsCard",
});

const props = defineProps({
    post: Object,
    isShow: {
        type:Boolean,
        default:false
    },
});

const emit = defineEmits(["like", "unlike", "editPost", "deletePost"]);
const showComment = ref(false);

const { owner } = isOwner();

function likePost(post) {
    if (post.is_Like) {
        emit("unlike", post.id);
    } else {
        emit("like", post.id);
    }
}

function editPost(post) {
    emit("editPost", post);
}

function deletePost(post) {
    emit("deletePost", post.id);
}
</script>

<template>
    <div
        class="rounded-2xl shadow border border-gray-100 hover:shadow-md transition-shadow p-4 space-y-3"
    >
        <!-- Post Header -->
        <div class="flex gap-3 items-center justify-between">
            <Link class="flex gap-3" :href="`/profiles/${post.user_id}`">
                <img
                    :src="post?.user?.profile?.pic"
                    alt=""
                    class="w-10 h-10 rounded-full border"
                />
                <div>
                    <span class="block text-sm font-bold text-gray-500">{{
                        post.user.name
                    }}</span>
                    <span class="block text-sm text-gray-500">{{
                        new Date(post.updated_at).toDateString()
                    }}</span>
                </div>
            </Link>
            <div v-if="owner(post?.user)" class="flex gap-2 shrink-0">
                <button class="hover:text-green-300" @click="editPost(post)">
                    <Edit2 :size="16" />
                </button>
                <button @click="deletePost(post)" class="hover:text-red-600">
                    <Trash2 :size="16" />
                </button>
            </div>
        </div>

        <!-- post body -->
        <div class="space-y-2 pt-3 border-t border-gray-300">
            <img
                v-if="post?.image"
                :src="post.image"
                alt="Post image"
                class="w-full aspect-video object-cover rounded-xl"
            />
            <Link v-if="!isShow" :href="`posts/${post.id}`">
                <h5 class="font-bold text-lg text-gray-800">
                    {{ post.title }}
                </h5>
            </Link>
            <Link v-else>
                <h5 class="font-bold text-lg text-gray-800">
                    {{ post.title }}
                </h5>
            </Link>

            <p class="text-sm text-gray-600 whitespace-pre-line">
                {{ post.description }}
            </p>
        </div>

        <!-- Like and Comment -->
        <div class="flex gap-3 border-t border-gray-300 py-3">
            <!-- like ,comment -->
            <button
                class="cursor-pointer group text-center hover:text-red-600 transition-colors"
                @click="likePost(post)"
            >
                <Heart
                    :size="18"
                    class="inline me-1 group-hover:fill-red-600"
                    :class="{ 'fill-red-600': post?.is_Like }"
                /><span>{{ post?.likes_count ?? "0" }}</span>
            </button>
            <button class="cursor-pointer" @click="showComment = !showComment">
                <MessageCircle :size="18" class="inline me-1" />
                <span>{{ post?.comments_count ?? "0" }}</span>
            </button>
        </div>

        <!-- <div v-if="showComment">
            <div v-if="post?.comments?.length" class="space-y-2">
                <div
                    v-for="comment in post?.comments"
                    :key="comment.id"
                    class="border flex justify-between items-start border-gray-200 shadow rounded-2xl px-3 py-2"
                >
                    <div>
                        <div class="flex gap-2 items-center">
                            <img
                                :src="comment?.user?.profile?.pic"
                                alt=""
                                class="w-6 h-6 rounded-full border"
                            />
                            <span>{{ comment?.user?.name }}</span>
                        </div>

                        <p>{{ comment?.comment }}</p>
                        <div
                            v-if="comment?.replies?.length"
                            class="ml-5 my-2 space-y-3 border-l-2 pl-2 py-2 border-gray-200"
                        >
                            <div>
                                <div
                                    v-for="reply in comment.replies"
                                    :key="reply.id"
                                    class="flex justify-between items-start gap-3 mb-3 rounded-2xl"
                                >
                                    <div>
                                        <div class="flex gap-2 items-center">
                                            <img
                                                :src="reply?.user?.profile?.pic"
                                                alt=""
                                                class="w-6 h-6 rounded-full border"
                                            />
                                            <span>{{ reply?.user?.name }}</span>
                                        </div>

                                        <p>{{ reply.comment }}</p>
                                    </div>
                                    <div
                                        v-if="owner(reply?.user)"
                                        class="flex gap-2 shrink-0"
                                    >
                                        <button
                                            class="hover:text-green-300"
                                            @click="commentEdit(reply)"
                                        >
                                            <Edit2 :size="16" />
                                        </button>
                                        <button
                                            @click="commentDelete(reply)"
                                            class="hover:text-red-600"
                                        >
                                            <Trash2 :size="16" />
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex gap-4 text-xs text-gray-500 mt-2">
                            <button
                                @click="commentLike(comment)"
                                class="cursor-pointer hover:text-red-500"
                                :class="{ 'text-red-500': comment?.is_like }"
                            >
                                Like
                            </button>

                            <button
                                class="cursor-pointer hover:text-blue-500"
                                @click="commentReply(comment)"
                            >
                                Reply
                            </button>
                        </div>
                    </div>
                    <div v-if="owner(comment.user)" class="flex gap-2">
                        <button
                            class="hover:text-green-300"
                            @click="commentEdit(comment)"
                        >
                            <Edit2 :size="16" />
                        </button>
                        <button
                            class="hover:text-red-600"
                            @click="commentDelete(comment)"
                        >
                            <Trash2 :size="16" />
                        </button>
                    </div>
                </div>
            </div>
            
            
        </div> -->
        <CommentCard
            v-show="showComment"
            :comments="post?.comments"
            :post-id="post.id"
            @comment-created="emit('commentCreated', post?.id)"
        />
    </div>
</template>
