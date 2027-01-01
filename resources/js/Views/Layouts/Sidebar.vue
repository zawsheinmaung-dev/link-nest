<script setup>
import { Link, router, usePage } from "@inertiajs/vue3";
import {
    History,
    Home,
    LogOut,
    Menu,
    Plus,
    Presentation,
    Search,
    Settings,
    SquarePen,
    User,
    X,
} from "lucide-vue-next";

defineOptions({
    name: "Sidebar",
});

defineProps({
    showSideBar: { type: Boolean, default: false },
});
const emit = defineEmits(["sideBar"]);
function logout() {
    router.post("/logout");
}
</script>

<template>
    <div
        class="fixed inset-y-0 left-0 z-50 bg-white h-screen shadow-md transition-all duration-300 md:sticky"
        :class="
            showSideBar
                ? 'w-40 translate-x-0'
                : 'w-20 -translate-x-full md:translate-x-0'
        "
    >
        <div
            class="flex justify-center p-3 cursor-pointer"
            @click="emit('sideBar')"
        >
            <span v-if="showSideBar" class="mr-2 font-semibold text-xl"
                >LinkNest</span
            >
            <Menu :scale="2" :size="26" v-if="!showSideBar" />
            <X :scale="2" :size="26" v-else />
        </div>
        <div
            class="flex flex-col p-3 gap-5 [&_span]:transition-opacity [&_span]:duration-300 [&_a]:flex [&_a]:items-center [&_a]:w-full [&_button]:flex [&_button]:items-center [&_button]:w-full"
            :class="{
                ' items-center [&_span]:opacity-0 [&_span]:max-w-0 [&_a]:justify-center [&_button]:justify-center ':
                    !showSideBar,
                '[&_a]:gap-2 [&_button]:gap-2 ': showSideBar,
            }"
        >
            <Link href="/posts">
                <SquarePen class="inline shrink-0" :size="20" />
                <span>Posts</span>
            </Link>
           
            <Link href="/profiles">
                <User class="inline shrink-0" :size="20" />
                <span>Profile</span>
            </Link>
            <button @click="logout" class="cursor-pointer">
                <LogOut :size="20" />
                <span>Logout</span>
            </button>
        </div>
    </div>
</template>